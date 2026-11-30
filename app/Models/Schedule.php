<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        'user_id', 'name', 'slug', 'description', 'image', 'goal', 'is_public',
        'is_spotlight', 'spotlight_category', 'is_custom', 'is_user_created',
        'is_trial', 'archived', 'target_calories',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'is_spotlight' => 'boolean',
            'is_custom' => 'boolean',
            'is_user_created' => 'boolean',
            'is_trial' => 'boolean',
            'archived' => 'boolean',
            'target_calories' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function days(): HasMany
    {
        return $this->hasMany(ScheduleDay::class)->orderBy('sort');
    }

    public function duplicateFor(?User $user, bool $userCreated = true): self
    {
        $this->loadMissing('days.items');
        $copy = $this->replicate(['slug']);
        $copy->user_id = $user?->id;
        $copy->slug = null;
        $copy->is_public = false;
        $copy->is_spotlight = false;
        $copy->is_user_created = $userCreated;
        $copy->is_custom = true;
        $copy->save();

        foreach ($this->days as $day) {
            $newDay = $copy->days()->create(['day' => $day->day, 'sort' => $day->sort]);
            foreach ($day->items as $item) {
                $newDay->items()->create([
                    'meal_id' => $item->meal_id,
                    'meal_type' => $item->meal_type,
                    'is_custom' => $item->is_custom,
                    'sort' => $item->sort,
                ]);
            }
        }

        return $copy;
    }
}
