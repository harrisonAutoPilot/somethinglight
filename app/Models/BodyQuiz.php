<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BodyQuiz extends Model
{
    protected $fillable = [
        'user_id', 'email', 'goals', 'weight_kg', 'height_ft', 'height_in',
        'date_of_birth', 'gender', 'activity_level', 'bmr', 'tdee', 'calorie_target',
        'recommended_goal', 'recommended_plan_id',
    ];

    protected function casts(): array
    {
        return [
            'goals' => 'array',
            'date_of_birth' => 'date',
            'weight_kg' => 'decimal:2',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'recommended_plan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
