<?php

namespace App\Services;

use App\Models\CatalogItem;
use App\Models\DraftQuote;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class BusinessCentralService
{
    protected string $baseUrl;
    protected string $username;
    protected string $password;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.bc.base_url'), '/');
        $this->username = (string) config('services.bc.username');
        $this->password = (string) config('services.bc.password');
        $this->timeout = (int) config('services.bc.timeout', 15);
    }

    protected function client()
    {
        return Http::withBasicAuth($this->username, $this->password)
            ->acceptJson()
            ->timeout($this->timeout);
    }

    protected function escapeOData(string $value): string
    {
        return str_replace("'", "''", trim($value));
    }

    /**
     * Normalize a raw BC workflowItems record into a clean showroom structure.
     */
    protected function mapItem(array $raw): array
    {
        $unitPrice = (float) ($raw['unitPrice'] ?? 0);
        $unitCost = (float) ($raw['unitCost'] ?? 0);
        $lastDirectCost = (float) ($raw['lastDirectCost'] ?? 0);
        $effectiveCost = $unitCost > 0 ? $unitCost : $lastDirectCost;
        $marginPct = ($unitPrice > 0 && $effectiveCost > 0)
            ? round((($unitPrice - $effectiveCost) / $unitPrice) * 100, 2)
            : (float) ($raw['profitPercent'] ?? 0);

        $desc2 = trim((string) ($raw['description2'] ?? ''));
        $category = trim((string) ($raw['itemCategoryCode'] ?? ''));
        $replenishment = trim((string) ($raw['replenishmentSystem'] ?? ''));

        $materialParts = array_filter([
            $desc2 !== '' ? $desc2 : null,
            $category !== '' ? "Category: {$category}" : null,
            $replenishment !== '' ? "Type: {$replenishment}" : null,
        ]);

        return [
            'id' => (string) ($raw['id'] ?? ''),
            'item_no' => trim((string) ($raw['number'] ?? '')),
            'description' => trim((string) ($raw['description'] ?? '')),
            'description_2' => $desc2,
            'material_specs' => implode(' | ', $materialParts),
            'item_category' => $category,
            'unit_of_measure' => trim((string) ($raw['baseUnitOfMeasure'] ?? 'PCS')) ?: 'PCS',
            'unit_price' => $unitPrice,
            'unit_cost' => $unitCost,
            'last_direct_cost' => $lastDirectCost,
            'margin_percent' => $marginPct,
            'inventory' => (float) ($raw['inventory'] ?? 0),
            'replenishment_system' => $replenishment,
            'has_assembly_bom' => (bool) ($raw['assemblyBom'] ?? false),
            'blocked' => (bool) ($raw['blocked'] ?? false),
            'bom_components' => [],
        ];
    }

    /**
     * Fetch Assembly BOM components from BC (requires Page 36 "Assembly BOM" published as "assemblyBom").
     */
    public function getAssemblyBom(string $itemNo): array
    {
        $clean = $this->escapeOData($itemNo);
        if ($clean === '') {
            return [];
        }

        $serviceName = config('services.bc.bom_endpoint', 'assemblyBom');
        $url = "{$this->baseUrl}/{$serviceName}?\$filter=" . rawurlencode("Parent_Item_No eq '{$clean}'");

        try {
            $response = $this->client()->get($url);
            if (!$response->successful()) {
                return [];
            }

            $rows = $response->json('value', []);
            if (empty($rows)) {
                return [];
            }

            // Collect Item component numbers for a single batch price lookup in workflowItems
            $itemNos = [];
            foreach ($rows as $row) {
                $type = trim((string) ($row['Type'] ?? $row['type'] ?? 'Item'));
                $no = trim((string) ($row['No'] ?? $row['number'] ?? ''));
                if ($type === 'Item' && $no !== '') {
                    $itemNos[$no] = true;
                }
            }

            $priceMap = $this->fetchItemPricesBatch(array_keys($itemNos));

            return array_map(function (array $row) use ($priceMap) {
                $no = trim((string) ($row['No'] ?? $row['number'] ?? ''));
                $qtyPer = (float) ($row['Quantity_per'] ?? $row['quantityPer'] ?? 0);
                $priceInfo = $priceMap[$no] ?? ['unit_price' => 0.0, 'unit_cost' => 0.0];

                return [
                    'type' => trim((string) ($row['Type'] ?? $row['type'] ?? 'Item')),
                    'no' => $no,
                    'description' => trim((string) ($row['Description'] ?? $row['description'] ?? '')),
                    'quantity_per' => $qtyPer,
                    'uom' => trim((string) ($row['Unit_of_Measure_Code'] ?? $row['unitOfMeasureCode'] ?? '')),
                    'unit_price' => $priceInfo['unit_price'],
                    'unit_cost' => $priceInfo['unit_cost'],
                ];
            }, $rows);
        } catch (\Throwable $e) {
            Log::info('[BC getAssemblyBom] Skipped/unavailable', ['item' => $itemNo, 'error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Batch-fetch unitPrice and unitCost for a list of Item Nos. in workflowItems.
     */
    protected function fetchItemPricesBatch(array $itemNos): array
    {
        if (empty($itemNos)) {
            return [];
        }

        $map = [];
        foreach (array_chunk($itemNos, 20) as $chunk) {
            $clauses = array_map(fn (string $no) => "number eq '" . $this->escapeOData($no) . "'", $chunk);
            $filter = implode(' or ', $clauses);
            $url = "{$this->baseUrl}/workflowItems?\$filter=" . rawurlencode($filter) . '&$select=number,unitPrice,unitCost';

            try {
                $res = $this->client()->get($url);
                if ($res->successful()) {
                    foreach ($res->json('value', []) as $row) {
                        $no = trim((string) ($row['number'] ?? ''));
                        if ($no !== '') {
                            $map[$no] = [
                                'unit_price' => (float) ($row['unitPrice'] ?? 0),
                                'unit_cost' => (float) ($row['unitCost'] ?? 0),
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::info('[BC fetchItemPricesBatch] Partial failure', ['error' => $e->getMessage()]);
            }
        }

        return $map;
    }

    /**
     * Fetch and locally cache an item's jewelry photo from BC workflowItems(...)/picture.
     * Saved in public/item-pictures/ so cached images serve as instant static files without booting Laravel.
     */
    public function getItemPicturePath(string $itemNo, ?string $bcId = null): ?string
    {
        $safe = preg_replace('/[^A-Za-z0-9_\-]/', '_', trim($itemNo));
        if ($safe === '') {
            return null;
        }

        $dir = public_path('item-pictures');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $cachePath = "{$dir}/{$safe}.jpg";
        $missingMarker = "{$dir}/{$safe}.missing";
        if (file_exists($cachePath) && filesize($cachePath) > 0) {
            return $cachePath;
        }
        if (file_exists($missingMarker) && (time() - filemtime($missingMarker)) < 86400) {
            return null;
        }

        try {
            $itemId = $bcId;
            if (empty($itemId)) {
                $clean = $this->escapeOData($itemNo);
                $itemRes = $this->client()->get("{$this->baseUrl}/workflowItems?\$filter=number eq '{$clean}'&\$select=id&\$top=1");
                if (!$itemRes->successful()) {
                    return null;
                }
                $itemId = $itemRes->json('value.0.id');
            }
            if (empty($itemId)) {
                @touch($missingMarker);
                return null;
            }

            $picRes = $this->client()->get("{$this->baseUrl}/workflowItems({$itemId})/picture");
            if (!$picRes->successful()) {
                return null;
            }
            $picId = $picRes->json('value.0.ID');
            if (empty($picId)) {
                @touch($missingMarker);
                return null;
            }

            $binRes = Http::withBasicAuth($this->username, $this->password)
                ->timeout($this->timeout)
                ->get("{$this->baseUrl}/workflowItems({$itemId})/picture({$picId})/Content");
            if (!$binRes->successful() || empty($binRes->body())) {
                @touch($missingMarker);
                return null;
            }

            // Resize large images (e.g. 2480x2480) to max 500px for crisp, lightweight cards & PDFs
            $rawBytes = $binRes->body();
            if (function_exists('imagecreatefromstring')) {
                $src = @imagecreatefromstring($rawBytes);
                if ($src !== false) {
                    $w = imagesx($src);
                    $h = imagesy($src);
                    $max = 500;
                    if ($w > $max || $h > $max) {
                        $ratio = min($max / $w, $max / $h);
                        $nw = max(1, (int) round($w * $ratio));
                        $nh = max(1, (int) round($h * $ratio));
                        $dst = imagecreatetruecolor($nw, $nh);
                        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
                        imagejpeg($dst, $cachePath, 85);
                        imagedestroy($dst);
                        imagedestroy($src);
                        return $cachePath;
                    }
                    imagedestroy($src);
                }
            }

            file_put_contents($cachePath, $rawBytes);
            return $cachePath;
        } catch (\Throwable $e) {
            Log::info('[BC getItemPicturePath] Skipped', ['item' => $itemNo, 'error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Pre-download and resize photos for cached catalog items so showroom browsing is instant.
     * Pass $limit = 0 to sync ALL items currently in catalog_items.
     */
    public function syncCatalogPhotos(int $limit = 200, ?callable $onProgress = null, ?int &$totalOut = null): array
    {
        $query = CatalogItem::where('unit_price', '>', 0)
            ->orderByDesc('inventory')
            ->orderByDesc('has_assembly_bom')
            ->orderBy('item_no');

        if ($limit > 0) {
            $query->limit($limit);
        }

        $items = $query->get(['item_no', 'bc_id']);
        $totalOut = $items->count();

        $downloaded = 0;
        $cached = 0;
        $missing = 0;

        foreach ($items as $item) {
            $safe = preg_replace('/[^A-Za-z0-9_\-]/', '_', trim($item->item_no));
            $cachePath = public_path("item-pictures/{$safe}.jpg");
            $alreadyExists = file_exists($cachePath) && filesize($cachePath) > 0;

            if ($alreadyExists) {
                $cached++;
            } else {
                $res = $this->getItemPicturePath($item->item_no, $item->bc_id);
                if ($res) {
                    $downloaded++;
                } else {
                    $missing++;
                }
            }

            if ($onProgress) {
                $onProgress($item->item_no, $items->count());
            }
        }

        return [
            'total' => $items->count(),
            'downloaded' => $downloaded,
            'cached' => $cached,
            'missing' => $missing,
        ];
    }

    /**
     * Sync priced FIN jewelry items from BC workflowItems into local catalog_items table.
     */
    /**
     * Sync a single chunk of priced FIN jewelry items from BC workflowItems (used by live progress modal).
     */
    public function syncCatalogChunk(int $skip = 0, int $chunkSize = 100, bool $inStockOnly = false, ?string $since = null): array
    {
        $start = microtime(true);
        $select = 'id,number,description,baseUnitOfMeasure,unitPrice,itemCategoryCode,inventory,assemblyBom,lastDatetimeModified,blocked';

        $clauses = [
            "itemCategoryCode eq 'FIN'",
            'unitPrice gt 0',
            'blocked eq false',
        ];
        if ($inStockOnly) {
            $clauses[] = 'inventory gt 0';
        }
        if ($since !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($since))) {
            $clauses[] = 'lastDateModified ge ' . trim($since);
        }

        $filter = rawurlencode(implode(' and ', $clauses));
        $orderby = rawurlencode('lastDatetimeModified desc');
        $url = "{$this->baseUrl}/workflowItems?\$filter={$filter}&\$orderby={$orderby}&\$select={$select}&\$top={$chunkSize}&\$skip={$skip}";

        $res = $this->client()->get($url);
        if (!$res->successful()) {
            Log::warning('[BC syncCatalogChunk] Failed', ['status' => $res->status(), 'body' => $res->body()]);
            throw new RuntimeException('Unable to sync catalog from Business Central (HTTP ' . $res->status() . ').');
        }

        $rows = $res->json('value', []);
        if (empty($rows)) {
            return [
                'count' => 0,
                'has_more' => false,
                'invalidated_photos' => 0,
                'duration' => round(microtime(true) - $start, 2),
            ];
        }

        $existingModified = CatalogItem::pluck('bc_modified_at', 'item_no')->all();
        $now = now();
        $upsert = [];
        $invalidated = 0;

        foreach ($rows as $row) {
            $no = trim((string) ($row['number'] ?? ''));
            if ($no === '') {
                continue;
            }
            $desc = trim((string) ($row['description'] ?? ''));
            $bcModified = trim((string) ($row['lastDatetimeModified'] ?? '')) ?: null;

            $prevModified = $existingModified[$no] ?? null;
            if ($prevModified !== null && $bcModified !== null && $bcModified !== $prevModified) {
                $safe = preg_replace('/[^A-Za-z0-9_\-]/', '_', $no);
                @unlink(public_path("item-pictures/{$safe}.jpg"));
                @unlink(public_path("item-pictures/{$safe}.missing"));
                $invalidated++;
            }

            $upsert[] = [
                'item_no' => $no,
                'bc_id' => trim((string) ($row['id'] ?? '')) ?: null,
                'description' => $desc ?: $no,
                'jewelry_type' => CatalogItem::inferJewelryType($no, $desc),
                'item_category' => trim((string) ($row['itemCategoryCode'] ?? 'FIN')) ?: 'FIN',
                'unit_of_measure' => trim((string) ($row['baseUnitOfMeasure'] ?? 'PCS')) ?: 'PCS',
                'unit_price' => (float) ($row['unitPrice'] ?? 0),
                'inventory' => (float) ($row['inventory'] ?? 0),
                'has_assembly_bom' => (bool) ($row['assemblyBom'] ?? false),
                'bc_modified_at' => $bcModified,
                'synced_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($upsert)) {
            CatalogItem::upsert(
                $upsert,
                ['item_no'],
                ['bc_id', 'description', 'jewelry_type', 'item_category', 'unit_of_measure', 'unit_price', 'inventory', 'has_assembly_bom', 'bc_modified_at', 'synced_at', 'updated_at']
            );
        }

        return [
            'count' => count($upsert),
            'has_more' => count($rows) === $chunkSize,
            'invalidated_photos' => $invalidated,
            'duration' => round(microtime(true) - $start, 2),
        ];
    }

    public function syncCatalogItems(int $limit = 300, bool $inStockOnly = false, ?string $since = null): array
    {
        $start = microtime(true);
        $synced = 0;
        $batchSize = min(150, $limit);
        $skip = 0;

        while ($synced < $limit) {
            $take = min($batchSize, $limit - $synced);
            $chunk = $this->syncCatalogChunk($skip, $take, $inStockOnly, $since);
            $synced += $chunk['count'];

            if (!$chunk['has_more'] || $chunk['count'] === 0) {
                break;
            }

            $skip += $take;
        }

        return [
            'count' => $synced,
            'duration' => round(microtime(true) - $start, 2),
        ];
    }

    /**
     * Look up an exact item by Item No. (ideal for QR code scan).
     */
    public function findItem(string $itemNo): ?array
    {
        $clean = $this->escapeOData($itemNo);
        if ($clean === '') {
            return null;
        }

        $select = 'id,number,description,description2,baseUnitOfMeasure,unitPrice,unitCost,lastDirectCost,profitPercent,itemCategoryCode,inventory,replenishmentSystem,assemblyBom,blocked';
        $url = "{$this->baseUrl}/workflowItems?\$filter=number eq '{$clean}'&\$select={$select}&\$top=1";

        $response = $this->client()->get($url);
        if (!$response->successful()) {
            Log::warning('[BC findItem] Failed', ['status' => $response->status(), 'body' => $response->body()]);
            throw new RuntimeException('Unable to reach Business Central (HTTP ' . $response->status() . ').');
        }

        $items = $response->json('value', []);
        if (empty($items)) {
            return null;
        }

        $mapped = $this->mapItem($items[0]);
        if ($mapped['has_assembly_bom']) {
            $mapped['bom_components'] = $this->getAssemblyBom($mapped['item_no']);
        }

        return $mapped;
    }

    /**
     * Search items by Item No. or Description.
     * Note: BC ODataV4 does not support OR across distinct fields, so we run parallel single-field queries.
     */
    public function searchItems(string $query, int $limit = 15): array
    {
        $clean = $this->escapeOData($query);
        if ($clean === '') {
            return [];
        }

        $upper = $this->escapeOData(mb_strtoupper(trim($query)));
        $select = 'id,number,description,description2,baseUnitOfMeasure,unitPrice,unitCost,lastDirectCost,profitPercent,itemCategoryCode,inventory,replenishmentSystem,assemblyBom,blocked';

        $urlByNo = "{$this->baseUrl}/workflowItems?\$filter=" . rawurlencode("contains(number,'{$clean}')") . "&\$select={$select}&\$top={$limit}";
        $urlByDesc = "{$this->baseUrl}/workflowItems?\$filter=" . rawurlencode("contains(searchDescription,'{$upper}')") . "&\$select={$select}&\$top={$limit}";

        $responses = Http::pool(fn ($pool) => [
            $pool->as('byNo')->withBasicAuth($this->username, $this->password)->acceptJson()->timeout($this->timeout)->get($urlByNo),
            $pool->as('byDesc')->withBasicAuth($this->username, $this->password)->acceptJson()->timeout($this->timeout)->get($urlByDesc),
        ]);

        $merged = [];
        foreach (['byNo', 'byDesc'] as $key) {
            $res = $responses[$key] ?? null;
            if ($res && $res->successful()) {
                foreach ($res->json('value', []) as $row) {
                    $mapped = $this->mapItem($row);
                    if ($mapped['item_no'] !== '' && !isset($merged[$mapped['item_no']])) {
                        $merged[$mapped['item_no']] = $mapped;
                    }
                }
            }
        }

        return array_slice(array_values($merged), 0, $limit);
    }

    /**
     * Search customers in BC by No., Name, or Phone Number (parallel single-field queries for BC ODataV4).
     */
    public function searchCustomers(string $query, int $limit = 15): array
    {
        $clean = $this->escapeOData($query);
        if ($clean === '') {
            return [];
        }

        $select = 'number,name,phoneNumber,address,salesLcy,balanceLcy';
        $urlByNo = "{$this->baseUrl}/workflowCustomers?\$filter=" . rawurlencode("contains(number,'{$clean}')") . "&\$select={$select}&\$top={$limit}";
        $urlByName = "{$this->baseUrl}/workflowCustomers?\$filter=" . rawurlencode("contains(name,'{$clean}')") . "&\$select={$select}&\$top={$limit}";
        $urlByPhone = "{$this->baseUrl}/workflowCustomers?\$filter=" . rawurlencode("contains(phoneNumber,'{$clean}')") . "&\$select={$select}&\$top={$limit}";

        $responses = Http::pool(fn ($pool) => [
            $pool->as('byNo')->withBasicAuth($this->username, $this->password)->acceptJson()->timeout($this->timeout)->get($urlByNo),
            $pool->as('byName')->withBasicAuth($this->username, $this->password)->acceptJson()->timeout($this->timeout)->get($urlByName),
            $pool->as('byPhone')->withBasicAuth($this->username, $this->password)->acceptJson()->timeout($this->timeout)->get($urlByPhone),
        ]);

        $merged = [];
        foreach (['byNo', 'byName', 'byPhone'] as $key) {
            $res = $responses[$key] ?? null;
            if ($res && $res->successful()) {
                foreach ($res->json('value', []) as $c) {
                    $custNo = trim((string) ($c['number'] ?? ''));
                    if ($custNo !== '' && !isset($merged[$custNo])) {
                        $merged[$custNo] = [
                            'customer_no' => $custNo,
                            'name' => trim((string) ($c['name'] ?? '')),
                            'phone' => trim((string) ($c['phoneNumber'] ?? '')),
                            'address' => trim((string) ($c['address'] ?? '')),
                            'sales_lcy' => (float) ($c['salesLcy'] ?? 0),
                            'balance_lcy' => (float) ($c['balanceLcy'] ?? 0),
                        ];
                    }
                }
            }
        }

        return array_slice(array_values($merged), 0, $limit);
    }

    /**
     * Create a new Customer in Business Central (for walk-in customers, using CUS-DOM defaults).
     */
    public function createCustomer(string $name, ?string $phone = null): array
    {
        $payload = [
            'name' => trim($name),
            'customerPostingGroup' => 'DOM',
            'genBusPostingGroup' => 'DOM',
            'vatBusPostingGroup' => 'DOM',
            'paymentTermsCode' => 'COD',
        ];

        if ($phone !== null && trim($phone) !== '') {
            $payload['phoneNumber'] = trim($phone);
        }

        $response = $this->client()->post("{$this->baseUrl}/workflowCustomers", $payload);
        if (!$response->successful()) {
            $err = $response->json('error.message') ?? $response->body();
            Log::warning('[BC createCustomer] Failed', ['status' => $response->status(), 'error' => $err]);
            throw new RuntimeException('Could not create customer in BC: ' . $err);
        }

        $c = $response->json();
        return [
            'customer_no' => trim((string) ($c['number'] ?? '')),
            'name' => trim((string) ($c['name'] ?? $c['displayName'] ?? $name)),
            'phone' => trim((string) ($c['phoneNumber'] ?? $phone ?? '')),
        ];
    }

    /**
     * Idempotency check: find if a BC Sales Quote already exists for this Draft No.
     */
    public function findExistingQuoteByDraftNo(string $draftNo): ?array
    {
        $clean = $this->escapeOData($draftNo);
        $filter = "documentType eq 'Quote' and externalDocumentNumber eq '{$clean}'";
        $url = "{$this->baseUrl}/salesDocuments?\$filter=" . rawurlencode($filter) . '&$select=id,number,externalDocumentNumber,sellToCustomerNumber,assignedUserId,salespersonCode,status&$top=1';

        $response = $this->client()->get($url);
        if (!$response->successful()) {
            return null;
        }

        $rows = $response->json('value', []);
        return $rows[0] ?? null;
    }

    /**
     * Push a confirmed DraftQuote to Business Central as an official Sales Quote + Lines.
     */
    public function syncDraftQuoteToBc(DraftQuote $quote): array
    {
        $quote->loadMissing(['items', 'user']);

        if ($quote->status === 'synced' && $quote->bc_quote_no) {
            return [
                'already_synced' => true,
                'bc_quote_no' => $quote->bc_quote_no,
                'bc_quote_id' => $quote->bc_quote_id,
                'lines_created' => $quote->items->count(),
            ];
        }

        if (empty($quote->customer_no)) {
            throw new RuntimeException('Please select a Business Central Customer before syncing to BC.');
        }

        if ($quote->items->isEmpty()) {
            throw new RuntimeException('Add at least one item before syncing to BC.');
        }

        // 1. Idempotency check in BC so retries/double-clicks never create duplicates
        $existing = $this->findExistingQuoteByDraftNo($quote->draft_no);
        if ($existing && !empty($existing['number'])) {
            $quote->update([
                'status' => 'synced',
                'bc_quote_no' => $existing['number'],
                'bc_quote_id' => $existing['id'] ?? null,
                'synced_at' => now(),
            ]);

            return [
                'already_synced' => true,
                'bc_quote_no' => $existing['number'],
                'bc_quote_id' => $existing['id'] ?? null,
                'lines_created' => $quote->items->count(),
            ];
        }

        // 2. Create Sales Quote Header in BC (BC No. Series assigns the official Quote No.)
        $headerPayload = [
            'documentType' => 'Quote',
            'sellToCustomerNumber' => $quote->customer_no,
            'externalDocumentNumber' => $quote->draft_no,
        ];

        if (!empty($quote->user?->bc_user_id)) {
            $headerPayload['assignedUserId'] = $quote->user->bc_user_id;
        }

        if (!empty($quote->user?->bc_salesperson_code)) {
            $headerPayload['salespersonCode'] = $quote->user->bc_salesperson_code;
        }

        $headerRes = $this->client()->post("{$this->baseUrl}/salesDocuments", $headerPayload);

        if (!$headerRes->successful()) {
            $errorMsg = $headerRes->json('error.message') ?? $headerRes->body();
            Log::error('[BC syncDraftQuoteToBc Header Error]', ['status' => $headerRes->status(), 'error' => $errorMsg]);
            throw new RuntimeException('BC rejected Sales Quote header: ' . $errorMsg);
        }

        $createdHeader = $headerRes->json();
        $bcQuoteNo = (string) ($createdHeader['number'] ?? '');
        $bcQuoteId = (string) ($createdHeader['id'] ?? '');

        if ($bcQuoteNo === '') {
            throw new RuntimeException('BC created the quote but did not return a Quote Number.');
        }

        // 3. Create Sales Quote Lines
        $linesCreated = 0;
        $lineErrors = [];
        $nextLineNo = 10000;

        foreach ($quote->items->values() as $item) {
            $linePayload = [
                'documentType' => 'Quote',
                'documentNumber' => $bcQuoteNo,
                'lineNumber' => $nextLineNo,
                'type' => 'Item',
                'number' => $item->item_no,
                'quantity' => (float) $item->quantity,
            ];
            $nextLineNo += 10000;

            $lineRes = $this->client()->post("{$this->baseUrl}/salesDocumentLines", $linePayload);
            if ($lineRes->successful()) {
                $linesCreated++;
            } else {
                $err = $lineRes->json('error.message') ?? $lineRes->body();
                $lineErrors[] = "{$item->item_no}: {$err}";
                Log::error('[BC syncDraftQuoteToBc Line Error]', ['quote' => $bcQuoteNo, 'item' => $item->item_no, 'error' => $err]);
            }
        }

        // 4. Push Custom Order flag & Showroom Notes as BC Comment lines so Production sees them
        $commentLines = [];
        if ($quote->is_custom_order) {
            $commentLines[] = '[Showroom] Custom / Production Order';
        }
        $cleanNotes = trim((string) ($quote->notes ?? ''));
        if ($cleanNotes !== '') {
            foreach (preg_split('/\r\n|\r|\n/', $cleanNotes) as $paragraph) {
                $paragraph = trim($paragraph);
                if ($paragraph === '') {
                    continue;
                }
                // Split at 95 chars to stay safely within BC Sales Line Description(100)
                foreach (mb_str_split($paragraph, 95) as $chunk) {
                    $commentLines[] = $chunk;
                }
            }
        }

        foreach ($commentLines as $commentText) {
            try {
                $this->client()->post("{$this->baseUrl}/salesDocumentLines", [
                    'documentType' => 'Quote',
                    'documentNumber' => $bcQuoteNo,
                    'lineNumber' => $nextLineNo,
                    'type' => ' ',
                    'description' => $commentText,
                ]);
                $nextLineNo += 10000;
            } catch (\Throwable $e) {
                Log::info('[BC syncDraftQuoteToBc Comment skipped]', ['quote' => $bcQuoteNo, 'error' => $e->getMessage()]);
            }
        }

        $quote->update([
            'status' => 'synced',
            'bc_quote_no' => $bcQuoteNo,
            'bc_quote_id' => $bcQuoteId ?: null,
            'synced_at' => now(),
        ]);

        return [
            'already_synced' => false,
            'bc_quote_no' => $bcQuoteNo,
            'bc_quote_id' => $bcQuoteId,
            'lines_created' => $linesCreated,
            'line_errors' => $lineErrors,
        ];
    }
}
