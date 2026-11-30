<?php

namespace App\Support;

use App\Models\Meal;

class Tray
{
    public static function all(): array
    {
        return session('tray', ['goal' => 'maintain', 'items' => []]);
    }

    public static function goal(): string
    {
        return session('tray.goal', 'maintain');
    }

    public static function setGoal(string $goal): void
    {
        session(['tray.goal' => $goal]);
        $items = collect(session('tray.items', []))->map(function ($item) use ($goal) {
            $item['goal'] = $goal;

            return $item;
        })->all();
        session(['tray.items' => $items]);
    }

    public static function add(Meal $meal, string $goal, bool $sameDay = false, int $qty = 1): void
    {
        $items = session('tray.items', []);
        $key = $meal->id.'|'.($sameDay ? '1' : '0');
        if (isset($items[$key])) {
            $items[$key]['qty'] += $qty;
        } else {
            $items[$key] = [
                'meal_id' => $meal->id,
                'qty' => $qty,
                'goal' => $goal,
                'same_day' => $sameDay,
            ];
        }
        session(['tray.goal' => $goal, 'tray.items' => $items]);
    }

    public static function updateQty(string $key, int $qty): void
    {
        $items = session('tray.items', []);
        if (! isset($items[$key])) {
            return;
        }
        if ($qty < 1) {
            unset($items[$key]);
        } else {
            $items[$key]['qty'] = $qty;
        }
        session(['tray.items' => $items]);
    }

    public static function clear(): void
    {
        session()->forget('tray');
    }

    public static function count(): int
    {
        return (int) collect(session('tray.items', []))->sum('qty');
    }

    public static function lines(): array
    {
        $items = session('tray.items', []);
        if ($items === []) {
            return [];
        }
        $meals = Meal::query()->whereIn('id', collect($items)->pluck('meal_id'))->get()->keyBy('id');
        $lines = [];
        foreach ($items as $key => $item) {
            $meal = $meals->get($item['meal_id']);
            if (! $meal) {
                continue;
            }
            $goal = $item['goal'] ?? 'maintain';
            $lines[] = [
                'key' => $key,
                'meal' => $meal,
                'qty' => (int) $item['qty'],
                'goal' => $goal,
                'same_day' => (bool) ($item['same_day'] ?? false),
                'unit_price' => $meal->priceFor($goal),
                'line_total' => $meal->priceFor($goal) * (int) $item['qty'],
            ];
        }

        return $lines;
    }
}
