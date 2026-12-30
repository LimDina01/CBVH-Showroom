<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogItem extends Model
{
    protected $fillable = [
        'item_no',
        'bc_id',
        'description',
        'jewelry_type',
        'item_category',
        'unit_of_measure',
        'unit_price',
        'inventory',
        'has_assembly_bom',
        'bc_modified_at',
        'synced_at',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'inventory' => 'decimal:2',
        'has_assembly_bom' => 'boolean',
        'synced_at' => 'datetime',
    ];

    public static function inferJewelryType(string $itemNo, string $description): string
    {
        $no = strtoupper(trim($itemNo));
        $desc = strtolower($description);

        if (str_ends_with($no, 'NL') || str_contains($desc, 'necklace')) {
            return 'Necklace';
        }
        if (str_ends_with($no, 'RI') || str_contains($desc, 'ring')) {
            return 'Ring';
        }
        if (str_ends_with($no, 'ER') || str_contains($desc, 'earring') || str_contains($desc, 'earing')) {
            return 'Earring';
        }
        if (str_ends_with($no, 'PD') || str_contains($desc, 'pendant')) {
            return 'Pendant';
        }
        if (str_ends_with($no, 'BR') || str_ends_with($no, 'BG') || str_contains($desc, 'bracelet') || str_contains($desc, 'bangle')) {
            return 'Bracelet';
        }
        if (str_ends_with($no, 'CH') || str_contains($desc, 'charm') || str_contains($desc, 'cham')) {
            return 'Charm';
        }
        if (str_ends_with($no, 'CN') || str_contains($desc, 'chain')) {
            return 'Chain';
        }

        return 'Other';
    }

    /**
     * Direct static URL if photo is already cached on disk (0ms, no Laravel boot),
     * otherwise lazy-fetch route that downloads & caches it once.
     */
    public function photoUrl(): string
    {
        $safe = preg_replace('/[^A-Za-z0-9_\-]/', '_', trim($this->item_no));
        $staticPath = public_path("item-pictures/{$safe}.jpg");
        if (file_exists($staticPath) && filesize($staticPath) > 0) {
            return asset("item-pictures/{$safe}.jpg") . '?v=' . filemtime($staticPath);
        }

        return route('catalog.photo', $this->item_no);
    }
}
