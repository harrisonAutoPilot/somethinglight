<?php

namespace App\Services;

use App\Models\Plan;
use App\Support\Catalog;
use Carbon\Carbon;

class CalorieCalculator
{
    public function estimate(array $input): array
    {
        $heightCm = ((int) $input['height_ft'] * 12 + (int) ($input['height_in'] ?? 0)) * 2.54;
        $age = Carbon::parse($input['date_of_birth'])->age;
        $weight = (float) $input['weight_kg'];
        $bmr = (10 * $weight) + (6.25 * $heightCm) - (5 * $age);
        $bmr += $input['gender'] === 'male' ? 5 : -161;
        $bmr = (int) round($bmr);

        $factor = Catalog::ACTIVITIES[$input['activity_level']]['factor'] ?? 1.2;
        $tdee = (int) round($bmr * $factor);

        $goals = $input['goals'] ?? [];
        $goal = $this->primaryGoal($goals);
        $target = match ($goal) {
            'cut' => max(1200, $tdee - 450),
            'bulk' => $tdee + ($this->wantsMuscle($goals) ? 350 : 250),
            default => $tdee,
        };

        $plan = $this->matchPlan($target, $goal);

        return [
            'bmr' => $bmr,
            'tdee' => $tdee,
            'calorie_target' => $target,
            'recommended_goal' => $goal,
            'recommended_plan_id' => $plan?->id,
            'plan' => $plan,
            'height_cm' => (int) round($heightCm),
        ];
    }

    private function primaryGoal(array $goals): string
    {
        if (in_array('lose', $goals, true) && ! in_array('gain', $goals, true) && ! in_array('muscle', $goals, true)) {
            return 'cut';
        }
        if (in_array('muscle', $goals, true) || in_array('gain', $goals, true)) {
            return 'bulk';
        }

        return 'maintain';
    }

    private function wantsMuscle(array $goals): bool
    {
        return in_array('muscle', $goals, true);
    }

    private function matchPlan(int $target, string $goal): ?Plan
    {
        $plans = Plan::query()->where('active', true)->where('schedule_scope', 'weekday')->get();
        $best = null;
        $bestDistance = PHP_INT_MAX;
        foreach ($plans as $plan) {
            $range = $plan->calorie_ranges[$goal] ?? null;
            if (! $range) {
                continue;
            }
            $mid = ((int) $range['min'] + (int) $range['max']) / 2;
            $distance = abs($target - $mid);
            if ($target >= $range['min'] && $target <= $range['max']) {
                $distance -= 10000;
            }
            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $best = $plan;
            }
        }

        return $best;
    }
}
