<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiPrediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'prediction_date',
        'predicted_sales',
        'confidence_score',
        'factors',
        'actual_sales',
        'accuracy_score',
    ];

    protected $casts = [
        'prediction_date' => 'date',
        'confidence_score' => 'decimal:4',
        'factors' => 'array',
        'accuracy_score' => 'decimal:4',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function calculateAccuracy(): void
    {
        if ($this->actual_sales !== null && $this->predicted_sales > 0) {
            $accuracy = 1 - abs($this->actual_sales - $this->predicted_sales) / max($this->actual_sales, $this->predicted_sales);
            $this->update(['accuracy_score' => max(0, $accuracy)]);
        }
    }
}
