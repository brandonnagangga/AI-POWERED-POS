<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'quantity_change',
        'quantity_before',
        'quantity_after',
        'reason',
        'reference_id',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function logInventoryChange(Product $product, string $type, int $quantityChange, ?string $reason = null, ?string $referenceId = null): void
    {
        $quantityBefore = $product->stock_quantity;
        $quantityAfter = $quantityBefore + $quantityChange;

        static::create([
            'product_id' => $product->id,
            'type' => $type,
            'quantity_change' => $quantityChange,
            'quantity_before' => $quantityBefore,
            'quantity_after' => $quantityAfter,
            'reason' => $reason,
            'reference_id' => $referenceId,
        ]);

        $product->update(['stock_quantity' => $quantityAfter]);
    }
}
