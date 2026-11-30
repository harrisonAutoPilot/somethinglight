<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    protected $fillable = ['name', 'sku', 'unit', 'on_hand', 'reorder_point', 'cost_per_unit'];

    protected function casts(): array
    {
        return [
            'on_hand' => 'decimal:3',
            'reorder_point' => 'decimal:3',
            'cost_per_unit' => 'decimal:2',
        ];
    }

    public function meals(): BelongsToMany
    {
        return $this->belongsToMany(Meal::class, 'meal_ingredient')->withPivot('quantity');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function isLow(): bool
    {
        return (float) $this->on_hand <= (float) $this->reorder_point;
    }
}
