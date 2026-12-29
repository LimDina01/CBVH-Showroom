<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DraftQuote extends Model
{
    protected $fillable = [
        'draft_no',
        'user_id',
        'customer_no',
        'customer_name',
        'customer_phone',
        'is_custom_order',
        'notes',
        'status',
        'bc_quote_no',
        'bc_quote_id',
        'synced_at',
    ];

    protected $casts = [
        'is_custom_order' => 'boolean',
        'synced_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(DraftQuoteItem::class);
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum(fn (DraftQuoteItem $item) => (float) $item->quantity * (float) $item->unit_price);
    }

    public function getTotalCostAttribute(): float
    {
        return (float) $this->items->sum(function (DraftQuoteItem $item) {
            $cost = (float) $item->unit_cost > 0 ? (float) $item->unit_cost : (float) $item->last_direct_cost;
            return (float) $item->quantity * $cost;
        });
    }

    public static function generateDraftNo(): string
    {
        $prefix = 'INQ-' . now()->format('ymd') . '-';
        $latest = static::where('draft_no', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('draft_no');

        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
