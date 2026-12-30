<?php

namespace App\Console\Commands;

use App\Models\CatalogItem;
use App\Services\BusinessCentralService;
use Illuminate\Console\Command;

class SyncBcCatalog extends Command
{
    protected $signature = 'bc:sync-catalog
        {--limit=300 : Maximum priced FIN items to sync (newest first)}
        {--in-stock : Only sync items with inventory > 0}
        {--since= : Only sync items modified on or after YYYY-MM-DD (e.g. 2026-06-01)}
        {--photos : Also pre-download and cache jewelry photos locally}
        {--only-photos : Skip item metadata sync and only pre-cache photos up to --limit}
        {--all-photos : Pre-download photos for ALL items currently in catalog_items}';

    protected $description = 'Sync newest priced finished jewelry items (and optionally pre-cache photos) from Business Central';

    public function handle(BusinessCentralService $bc): int
    {
        $limit = max(10, (int) $this->option('limit'));
        $inStock = (bool) $this->option('in-stock');
        $since = $this->option('since') ? trim((string) $this->option('since')) : null;
        $allPhotos = (bool) $this->option('all-photos');

        if ($since !== null && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $since)) {
            $this->error('Invalid --since format. Use YYYY-MM-DD (e.g. --since=2026-06-01).');
            return self::FAILURE;
        }

        if (!$this->option('only-photos') && !$allPhotos) {
            $flags = array_filter([
                $inStock ? 'in-stock only' : null,
                $since ? "since {$since}" : null,
            ]);
            $label = empty($flags) ? 'newest priced FIN' : implode(', ', $flags);
            $this->info("Syncing up to {$limit} showroom items ({$label}) from Business Central...");
            $result = $bc->syncCatalogItems($limit, $inStock, $since);
            $this->info("Synced {$result['count']} showroom items in {$result['duration']}s.");
        }

        if ($this->option('photos') || $this->option('only-photos') || $allPhotos) {
            $photoLimit = $allPhotos ? 0 : $limit;
            $expected = $allPhotos
                ? CatalogItem::where('unit_price', '>', 0)->count()
                : min($limit, CatalogItem::where('unit_price', '>', 0)->count());

            if ($expected === 0) {
                $this->warn('No catalog items found in database. Run without --only-photos/--all-photos first.');
                return self::SUCCESS;
            }

            $this->info("Pre-caching {$expected} jewelry photos into public/item-pictures/...");
            $bar = $this->output->createProgressBar($expected);
            $bar->start();

            $photoRes = $bc->syncCatalogPhotos($photoLimit, function () use ($bar) {
                $bar->advance();
            });

            $bar->finish();
            $this->newLine();
            $this->info("Photos ready: {$photoRes['downloaded']} newly downloaded, {$photoRes['cached']} already cached, {$photoRes['missing']} without photo in BC.");
        }

        return self::SUCCESS;
    }
}
