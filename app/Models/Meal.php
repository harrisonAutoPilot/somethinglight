<?php

namespace App\Models;

use App\Services\CloudinaryMedia;
use App\Support\Catalog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Meal extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'why_special', 'storage_instructions', 'meal_type',
        'image', 'categories', 'prices', 'nutrition', 'spotlight', 'is_new', 'is_best_seller',
        'is_chef_special', 'is_addon', 'is_substitutable', 'sold_out', 'preorder_enabled',
        'same_day_enabled', 'prepared_qty',
    ];

    protected function casts(): array
    {
        return [
            'categories' => 'array',
            'prices' => 'array',
            'nutrition' => 'array',
            'spotlight' => 'boolean',
            'is_new' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_chef_special' => 'boolean',
            'is_addon' => 'boolean',
            'is_substitutable' => 'boolean',
            'sold_out' => 'boolean',
            'preorder_enabled' => 'boolean',
            'same_day_enabled' => 'boolean',
        ];
    }

    public function allergens(): BelongsToMany
    {
        return $this->belongsToMany(Allergen::class);
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'meal_ingredient')->withPivot('quantity');
    }

    public function priceFor(string $goal): float
    {
        return (float) ($this->prices[$goal] ?? $this->prices['maintain'] ?? 0);
    }

    public function nutritionFor(string $goal): array
    {
        $row = $this->nutrition[$goal] ?? $this->nutrition['maintain'] ?? [];

        return [
            'kcal' => (float) ($row['kcal'] ?? 0),
            'protein' => (float) ($row['protein'] ?? 0),
            'carb' => (float) ($row['carb'] ?? 0),
            'fat' => (float) ($row['fat'] ?? 0),
            'fiber' => (float) ($row['fiber'] ?? 0),
        ];
    }

    public function sameDayAvailable(): bool
    {
        return $this->same_day_enabled
            && ! $this->sold_out
            && $this->prepared_qty > 0
            && SiteSetting::bool('same_day_open');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function tone(): string
    {
        return match ($this->meal_type) {
            'breakfast' => 'gold',
            'lunch' => 'leaf',
            'dinner' => 'ink',
            'snack' => 'clay',
            default => 'sand',
        };
    }

    public function typeLabel(): string
    {
        return Catalog::MEAL_TYPES[$this->meal_type] ?? ucfirst($this->meal_type);
    }

    public function imageUrl(): ?string
    {
        return app(CloudinaryMedia::class)->url($this->image);
    }
}
