<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Meal;
use App\Models\Order;
use App\Support\Catalog;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function receive(Ingredient $ingredient, float $quantity, ?int $userId, string $note = 'Stock received'): void
    {
        $this->move($ingredient, 'receive', abs($quantity), $userId, $note);
    }

    public function adjust(Ingredient $ingredient, float $newBalance, ?int $userId, string $note = 'Manual count'): void
    {
        $delta = $newBalance - (float) $ingredient->on_hand;
        if (abs($delta) < 0.0001) {
            return;
        }
        $this->move($ingredient, 'adjustment', $delta, $userId, $note);
    }

    public function waste(Ingredient $ingredient, float $quantity, ?int $userId, string $note = 'Waste'): void
    {
        $this->move($ingredient, 'waste', -abs($quantity), $userId, $note);
    }

    /**
     * @param  array<int, array{meal: Meal, goal: string, qty: int, same_day: bool}>  $lines
     */
    public function assertCanCover(array $lines): void
    {
        $needs = $this->requirements($lines);
        $short = [];
        foreach ($needs as $ingredientId => $qty) {
            $ingredient = Ingredient::query()->find($ingredientId);
            if (! $ingredient) {
                continue;
            }
            if ((float) $ingredient->on_hand + 0.0001 < $qty) {
                $short[] = $ingredient->name.' (need '.round($qty, 1).$ingredient->unit.', on hand '.round((float) $ingredient->on_hand, 1).$ingredient->unit.')';
            }
        }
        foreach ($lines as $line) {
            if (! $line['same_day']) {
                continue;
            }
            $meal = $line['meal'];
            if ($meal->prepared_qty < $line['qty']) {
                $short[] = $meal->name.' has '.$meal->prepared_qty.' same-day portion(s) ready';
            }
        }
        if ($short !== []) {
            throw ValidationException::withMessages([
                'stock' => 'Kitchen stock cannot cover this order: '.implode('; ', $short).'.',
            ]);
        }
    }

    public function commit(Order $order, ?int $userId = null): void
    {
        if ($order->stock_committed) {
            return;
        }
        $order->load('items.meal.ingredients');
        DB::transaction(function () use ($order, $userId) {
            $lines = [];
            foreach ($order->items as $item) {
                if (! $item->meal) {
                    continue;
                }
                $lines[] = [
                    'meal' => $item->meal,
                    'goal' => $item->goal,
                    'qty' => $item->quantity,
                    'same_day' => $item->same_day,
                ];
            }
            foreach ($this->requirements($lines) as $ingredientId => $qty) {
                $ingredient = Ingredient::query()->lockForUpdate()->find($ingredientId);
                if (! $ingredient) {
                    continue;
                }
                $this->move($ingredient, 'consumption', -$qty, $userId, 'Order '.$order->number, Order::class, $order->id);
            }
            foreach ($lines as $line) {
                if (! $line['same_day']) {
                    continue;
                }
                $meal = Meal::query()->lockForUpdate()->find($line['meal']->id);
                $meal->prepared_qty = max(0, $meal->prepared_qty - $line['qty']);
                $meal->save();
            }
            $order->stock_committed = true;
            $order->save();
        });
    }

    public function restore(Order $order, ?int $userId = null): void
    {
        if (! $order->stock_committed) {
            return;
        }
        $order->load('items.meal');
        DB::transaction(function () use ($order, $userId) {
            $lines = [];
            foreach ($order->items as $item) {
                if (! $item->meal) {
                    continue;
                }
                $lines[] = [
                    'meal' => $item->meal,
                    'goal' => $item->goal,
                    'qty' => $item->quantity,
                    'same_day' => $item->same_day,
                ];
            }
            foreach ($this->requirements($lines) as $ingredientId => $qty) {
                $ingredient = Ingredient::query()->lockForUpdate()->find($ingredientId);
                if ($ingredient) {
                    $this->move($ingredient, 'return', $qty, $userId, 'Restored from '.$order->number, Order::class, $order->id);
                }
            }
            foreach ($lines as $line) {
                if (! $line['same_day']) {
                    continue;
                }
                $meal = Meal::query()->lockForUpdate()->find($line['meal']->id);
                $meal->prepared_qty += $line['qty'];
                $meal->save();
            }
            $order->stock_committed = false;
            $order->save();
        });
    }

    /**
     * @param  array<int, array{meal: Meal, goal: string, qty: int}>  $lines
     * @return array<int, float>
     */
    public function requirements(array $lines): array
    {
        $needs = [];
        foreach ($lines as $line) {
            $meal = $line['meal'];
            $meal->loadMissing('ingredients');
            $factor = Catalog::portion($line['goal']);
            foreach ($meal->ingredients as $ingredient) {
                $needs[$ingredient->id] = ($needs[$ingredient->id] ?? 0) + ((float) $ingredient->pivot->quantity * $factor * $line['qty']);
            }
        }

        return $needs;
    }

    private function move(
        Ingredient $ingredient,
        string $type,
        float $delta,
        ?int $userId,
        ?string $note = null,
        ?string $referenceType = null,
        ?int $referenceId = null,
    ): void {
        $balance = round((float) $ingredient->on_hand + $delta, 3);
        if ($balance < -0.0001) {
            throw ValidationException::withMessages([
                'stock' => $ingredient->name.' would go below zero.',
            ]);
        }
        $ingredient->on_hand = max(0, $balance);
        $ingredient->save();
        $ingredient->movements()->create([
            'user_id' => $userId,
            'type' => $type,
            'quantity' => $delta,
            'balance_after' => $ingredient->on_hand,
            'note' => $note,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
    }
}
