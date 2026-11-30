<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['schedule_day_id', 'meal_id', 'meal_type', 'is_custom', 'sort'];

    protected function casts(): array
    {
        return ['is_custom' => 'boolean'];
    }

    public function day(): BelongsTo
    {
        return $this->belongsTo(ScheduleDay::class, 'schedule_day_id');
    }

    public function meal(): BelongsTo
    {
        return $this->belongsTo(Meal::class);
    }
}
