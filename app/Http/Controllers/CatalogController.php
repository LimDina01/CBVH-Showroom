<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use App\Services\BusinessCentralService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class CatalogController extends Controller
{
    public function __construct(protected BusinessCentralService $bc)
    {
    }

    public function index(Request $request): View
    {
        $type = $request->query('type', 'all');
        $search = trim((string) $request->query('q', ''));
        $inStock = $request->boolean('in_stock', false);
        $priceRange = $request->query('price_range', 'all');
        $sort = $request->query('sort', 'default');
        $kiosk = $request->boolean('kiosk', false);

        // Auto-seed initial catalog on first visit if empty
        if (CatalogItem::count() === 0) {
            try {
                $this->bc->syncCatalogItems(120);
            } catch (Throwable $e) {
                // Render gracefully even if BC is temporarily unreachable
            }
        }

        $query = CatalogItem::query()->where('unit_price', '>', 0);

        if ($type !== 'all') {
            $query->where('jewelry_type', $type);
        }

        if ($inStock) {
            $query->where('inventory', '>', 0);
        }

        match ($priceRange) {
            'under_1000' => $query->where('unit_price', '<', 1000),
            '1000_3000' => $query->whereBetween('unit_price', [1000, 3000]),
            '3000_8000' => $query->whereBetween('unit_price', [3000, 8000]),
            'over_8000' => $query->where('unit_price', '>', 8000),
            default => null,
        };

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('item_no', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($sort === 'price_asc') {
            $query->orderBy('unit_price')->orderBy('item_no');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('unit_price')->orderBy('item_no');
        } else {
            $query->orderByDesc('inventory')
                ->orderByDesc('has_assembly_bom')
                ->orderBy('item_no');
        }

        $items = $query->paginate(24)->withQueryString();

        $typeCounts = CatalogItem::where('unit_price', '>', 0)
            ->selectRaw('jewelry_type, COUNT(*) as total')
            ->groupBy('jewelry_type')
            ->pluck('total', 'jewelry_type')
            ->all();

        $totalPriced = array_sum($typeCounts);
        $lastSynced = CatalogItem::max('synced_at');

        return view('catalog.index', compact(
            'items',
            'type',
            'search',
            'inStock',
            'priceRange',
            'sort',
            'kiosk',
            'typeCounts',
            'totalPriced',
            'lastSynced'
        ));
    }

    public function sync(Request $request): JsonResponse
    {
        $skip = max(0, (int) $request->input('skip', 0));
        $chunkSize = min(150, max(20, (int) $request->input('chunk_size', 100)));
        $inStock = $request->boolean('in_stock', false);
        $since = $request->input('since') ? trim((string) $request->input('since')) : null;

        try {
            $chunk = $this->bc->syncCatalogChunk($skip, $chunkSize, $inStock, $since);
            return response()->json([
                'count' => $chunk['count'],
                'has_more' => $chunk['has_more'],
                'invalidated_photos' => $chunk['invalidated_photos'],
                'duration' => $chunk['duration'],
                'total_in_db' => CatalogItem::where('unit_price', '>', 0)->count(),
            ]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 502);
        }
    }

    /**
     * Serve cached jewelry photo from BC (lazy-fetched on first request, skipping item lookup via bc_id).
     */
    public function photo(string $itemNo)
    {
        $bcId = CatalogItem::where('item_no', $itemNo)->value('bc_id');
        $path = $this->bc->getItemPicturePath($itemNo, $bcId);
        if (!$path || !file_exists($path)) {
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="320" height="320" viewBox="0 0 320 320">'
                . '<rect width="320" height="320" fill="#f5f5f4"/>'
                . '<circle cx="160" cy="140" r="36" fill="none" stroke="#d6d3d1" stroke-width="4"/>'
                . '<polygon points="160,86 176,104 144,104" fill="#d6d3d1"/>'
                . '<text x="160" y="210" text-anchor="middle" fill="#a8a29e" font-family="sans-serif" font-size="13">No Photo</text>'
                . '</svg>';

            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }

        return response()->file($path, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
