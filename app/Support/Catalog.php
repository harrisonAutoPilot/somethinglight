<?php

namespace App\Support;

class Catalog
{
    public const GOALS = [
        'cut' => '< 500 kcal',
        'maintain' => '550-750 kcal',
        // 'bulk' => 'Bulk',
    ];

    public const GOAL_NOTES = [
        'cut' => 'The smaller plate. Same dish, a little less.',
        'maintain' => 'The steady plate, for an easy week.',
        // 'bulk' => 'The larger plate, when the day asks for more.',
    ];

    public const MEAL_TYPES = [
        'breakfast' => 'Breakfast',
        'lunch' => 'Lunch',
        'dinner' => 'Dinner',
        // 'snack' => 'Snack',
        // 'bread' => 'Breads & bakes',
    ];

    public const DAYS = [
        'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday',
    ];

    public const CATEGORIES = [
        // 'weight_loss' => 'Weight loss',
        // 'gain' => 'Healthy weight gain',
        // 'muscle' => 'Muscle gain',
        'diabetes' => 'Diabetes friendly',
        'heart' => 'Heart friendly',
        'african' => 'African plates',
        'on_the_go' => 'On the go',
        'favourites' => 'House favourites',
    ];

    public const ACTIVITIES = [
        'sedentary' => ['label' => 'Sedentary — desk days, little exercise', 'factor' => 1.2],
        'light' => ['label' => 'Lightly active — training 1–3 days a week', 'factor' => 1.375],
        'moderate' => ['label' => 'Moderately active — training 3–5 days a week', 'factor' => 1.55],
        'very' => ['label' => 'Very active — training most days', 'factor' => 1.725],
        'extra' => ['label' => 'Extra active — physical work or two-a-days', 'factor' => 1.9],
    ];

    public const QUIZ_GOALS = [
        'lose' => 'Lose weight',
        'maintain' => 'Maintain weight',
        'gain' => 'Gain weight',
        'muscle' => 'Build muscle',
    ];

    public const QUIZ_GOALS_SOON = [
        'gain',
        'muscle',
    ];

    /** Portion multiplier against the maintain recipe. */
    public const PORTIONS = [
        'cut' => 0.85,
        'maintain' => 1.0,
        'bulk' => 1.15,
    ];

    public static function portion(string $goal): float
    {
        return self::PORTIONS[$goal] ?? 1.0;
    }
}
