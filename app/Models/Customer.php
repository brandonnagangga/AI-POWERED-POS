<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'date_of_birth',
        'gender',
        'total_spent',
        'visit_count',
        'last_visit',
        'preferences',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'total_spent' => 'decimal:2',
        'last_visit' => 'datetime',
        'preferences' => 'array',
    ];

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function getAverageOrderValueAttribute(): float
    {
        if ($this->visit_count === 0) {
            return 0;
        }
        
        return $this->total_spent / $this->visit_count;
    }

    public function updateSpendingStats(float $amount): void
    {
        $this->increment('visit_count');
        $this->increment('total_spent', $amount);
        $this->update(['last_visit' => now()]);
    }
}
