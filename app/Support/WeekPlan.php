<?php

namespace App\Support;

class WeekPlan
{
    public static function state(): array
    {
        return session('week', [
            'goal' => 'cut',
            'days' => array_fill_keys(Catalog::DAYS, true),
            'slots' => [],
        ]);
    }

    public static function put(array $state): void
    {
        session(['week' => $state]);
    }

    public static function goal(): string
    {
        return self::state()['goal'] ?? 'cut';
    }

    public static function setGoal(string $goal): void
    {
        $state = self::state();
        $state['goal'] = $goal;
        self::put($state);
    }

    public static function setSlot(string $day, string $type, ?int $mealId): void
    {
        $state = self::state();
        $state['slots'][$day][$type] = $mealId;
        $state['days'][$day] = true;
        self::put($state);
    }

    public static function clearDay(string $day): void
    {
        $state = self::state();
        $state['slots'][$day] = [];
        self::put($state);
    }

    public static function toggleDay(string $day): void
    {
        $state = self::state();
        $state['days'][$day] = ! ($state['days'][$day] ?? false);
        self::put($state);
    }

    public static function loadSlots(array $slots, string $goal): void
    {
        self::put([
            'goal' => $goal,
            'days' => array_fill_keys(Catalog::DAYS, true),
            'slots' => $slots,
        ]);
    }

    public static function selectedMealIds(): array
    {
        $ids = [];
        foreach (self::state()['slots'] ?? [] as $slots) {
            foreach ($slots as $id) {
                if ($id) {
                    $ids[] = (int) $id;
                }
            }
        }

        return array_values(array_unique($ids));
    }
}
