<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DraftQuoteItem extends Model
{
    protected $fillable = [
        'draft_quote_id',
        'item_no',
        'description',
        'material_specs',
        'remark',
        'item_category',
        'unit_of_measure',
        'quantity',
        'unit_price',
        'unit_cost',
        'last_direct_cost',
        'inventory',
        'bom_components',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'last_direct_cost' => 'decimal:2',
        'inventory' => 'decimal:2',
        'bom_components' => 'array',
    ];

    public function draftQuote(): BelongsTo
    {
        return $this->belongsTo(DraftQuote::class);
    }

    public function getLineTotalAttribute(): float
    {
        return (float) $this->quantity * (float) $this->unit_price;
    }

    public function getEffectiveCostAttribute(): float
    {
        return (float) $this->unit_cost > 0 ? (float) $this->unit_cost : (float) $this->last_direct_cost;
    }

    public function getMarginPercentAttribute(): float
    {
        $price = (float) $this->unit_price;
        $cost = $this->effective_cost;
        if ($price <= 0 || $cost <= 0) {
            return 0.0;
        }
        return round((($price - $cost) / $price) * 100, 1);
    }
}
