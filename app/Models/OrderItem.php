<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_id', 'meal_id', 'name', 'meal_type', 'day', 'goal', 'quantity',
        'unit_price', 'kcal', 'protein', 'same_day',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'kcal' => 'decimal:2',
            'protein' => 'decimal:2',
            'same_day' => 'boolean',
        ];
    }

    public function meal(): BelongsTo
    {
        return $this->belongsTo(Meal::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
