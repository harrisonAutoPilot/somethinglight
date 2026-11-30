<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name', 'slug', 'schedule_scope', 'meals', 'days_weekly', 'days_monthly',
        'calorie_ranges', 'prices', 'description', 'active',
    ];

    protected function casts(): array
    {
        return [
            'meals' => 'array',
            'calorie_ranges' => 'array',
            'prices' => 'array',
            'active' => 'boolean',
        ];
    }

    public function priceFor(string $goal, string $duration): float
    {
        return (float) ($this->prices[$goal][$duration] ?? 0);
    }

    public function scopeLabel(): string
    {
        return $this->schedule_scope === 'everyday' ? 'Every day' : 'Weekdays';
    }
}
