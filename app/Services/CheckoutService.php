<?php

namespace App\Services;

use App\Models\Discount;
use App\Models\Location;
use App\Models\Meal;
use App\Models\Order;
use App\Models\PartnerEarning;
use App\Models\Plan;
use App\Models\Schedule;
use App\Models\User;
use App\Support\Catalog;
use App\Support\Tray;
use App\Support\WeekPlan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(private InventoryService $inventory) {}

    public function quote(array $draft, ?string $code = null, ?int $locationId = null, string $fulfillment = 'delivery'): array
    {
        $lines = $this->lines($draft);
        $subtotal = round(collect($lines)->sum(fn ($line) => $line['unit_price'] * $line['qty']), 2);
        $location = $locationId ? Location::query()->find($locationId) : null;
        $delivery = $fulfillment === 'delivery' ? (float) ($location->delivery_price ?? 0) : 0;
        $discountModel = null;
        $discount = 0;
        if ($code) {
            $discountModel = Discount::query()->whereRaw('lower(code) = ?', [strtolower($code)])->first();
            if (! $discountModel || ! $discountModel->usable()) {
                throw ValidationException::withMessages(['discount_code' => 'That code is not active.']);
            }
            $discount = $discountModel->amountOff($subtotal);
        }
        $sameDay = collect($lines)->contains(fn ($line) => $line['same_day']);

        return [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'delivery_fee' => $delivery,
            'discount' => $discount,
            'discount_model' => $discountModel,
            'total' => max(0, round($subtotal + $delivery - $discount, 2)),
            'same_day' => $sameDay,
            'delivery_date' => $this->deliveryDate($sameDay),
            'location' => $location,
        ];
    }

    public function place(User $user, array $draft, array $input): Order
    {
        $quote = $this->quote(
            $draft,
            $input['discount_code'] ?? null,
            $input['fulfillment'] === 'delivery' ? (int) $input['location_id'] : null,
            $input['fulfillment'],
        );

        if ($quote['lines'] === [] && ($draft['source'] ?? '') !== 'plan') {
            throw ValidationException::withMessages(['order' => 'There is nothing to check out yet.']);
        }

        if ($input['fulfillment'] === 'delivery' && empty($input['address'])) {
            throw ValidationException::withMessages(['address' => 'Add a delivery address.']);
        }

        $cover = [];
        foreach ($quote['lines'] as $line) {
            if (! $line['meal']) {
                continue;
            }
            $cover[] = [
                'meal' => $line['meal'],
                'goal' => $line['goal'],
                'qty' => $line['qty'],
                'same_day' => $line['same_day'],
            ];
        }
        if ($cover !== []) {
            $this->inventory->assertCanCover($cover);
        }

        return DB::transaction(function () use ($user, $draft, $input, $quote) {
            $scheduleId = $draft['schedule_id'] ?? null;
            if (($draft['source'] ?? '') === 'pack' && $scheduleId) {
                $public = Schedule::query()->find($scheduleId);
                if ($public) {
                    $scheduleId = $public->duplicateFor($user)->id;
                }
            }
            if (($draft['source'] ?? '') === 'week') {
                $scheduleId = $this->scheduleFromWeek($user, $draft['goal'] ?? 'cut')->id;
            }

            $order = Order::query()->create([
                'number' => Order::nextNumber(),
                'user_id' => $user->id,
                'source' => $draft['source'],
                'status' => $input['payment_method'] === 'card' ? 'paid' : 'pending',
                'goal' => $draft['goal'] ?? 'maintain',
                'plan_id' => $draft['plan_id'] ?? null,
                'schedule_id' => $scheduleId,
                'duration' => $draft['duration'] ?? null,
                'fulfillment' => $input['fulfillment'],
                'location_id' => $input['fulfillment'] === 'delivery' ? $input['location_id'] : null,
                'address' => $input['address'] ?? null,
                'delivery_notes' => $input['delivery_notes'] ?? null,
                'same_day' => $quote['same_day'],
                'delivery_date' => $quote['delivery_date'],
                'subtotal' => $quote['subtotal'],
                'delivery_fee' => $quote['delivery_fee'],
                'discount_amount' => $quote['discount'],
                'discount_code' => $quote['discount_model']?->code,
                'total' => $quote['total'],
                'payment_method' => $input['payment_method'],
                'payment_reference' => $input['payment_method'] === 'card' ? 'DEMO-'.strtoupper(bin2hex(random_bytes(4))) : null,
                'paid_at' => $input['payment_method'] === 'card' ? now() : null,
            ]);

            foreach ($quote['lines'] as $line) {
                $order->items()->create([
                    'meal_id' => $line['meal']?->id,
                    'name' => $line['name'],
                    'meal_type' => $line['meal_type'],
                    'day' => $line['day'],
                    'goal' => $line['goal'],
                    'quantity' => $line['qty'],
                    'unit_price' => $line['unit_price'],
                    'kcal' => $line['kcal'],
                    'protein' => $line['protein'],
                    'same_day' => $line['same_day'],
                ]);
            }

            if ($quote['discount_model']) {
                $quote['discount_model']->increment('used_count');
                $partner = $quote['discount_model']->partner;
                if ($partner && $partner->isApprovedPartner()) {
                    $paidMeals = max(0, $quote['subtotal'] - $quote['discount']);
                    PartnerEarning::query()->create([
                        'partner_id' => $partner->id,
                        'order_id' => $order->id,
                        'amount' => round($paidMeals * 0.10, 2),
                        'status' => 'pending',
                        'available_on' => now()->addDays(7)->toDateString(),
                    ]);
                }
            }

            if (in_array($draft['source'], ['plan', 'pack', 'week'], true)) {
                $days = ($draft['duration'] ?? 'week') === 'month' ? 28 : 7;
                if ($draft['source'] === 'plan' && isset($draft['plan_id'])) {
                    $plan = Plan::query()->find($draft['plan_id']);
                    $days = ($draft['duration'] ?? 'week') === 'month'
                        ? ($plan->days_monthly ?? 20)
                        : 7;
                }
                $user->subscriptions()->create([
                    'plan_id' => $draft['plan_id'] ?? null,
                    'schedule_id' => $scheduleId,
                    'order_id' => $order->id,
                    'goal' => $draft['goal'] ?? 'maintain',
                    'duration' => $draft['duration'] ?? 'week',
                    'status' => 'active',
                    'starts_on' => $quote['delivery_date'],
                    'ends_on' => Carbon::parse($quote['delivery_date'])->addDays($days),
                    'delivery_notes' => $input['delivery_notes'] ?? null,
                    'include_snacks' => (bool) ($input['include_snacks'] ?? false),
                ]);
            }

            if ($cover = $order->items()->whereNotNull('meal_id')->exists()) {
                $this->inventory->commit($order->fresh('items.meal.ingredients'), $user->id);
            }
            unset($cover);

            if ($draft['source'] === 'cart') {
                Tray::clear();
            }
            if ($draft['source'] === 'week') {
                session()->forget('week');
            }

            if ($input['fulfillment'] === 'delivery') {
                $user->forceFill([
                    'address' => $input['address'],
                    'location_id' => $input['location_id'],
                ])->save();
            }

            return $order;
        });
    }

    public function deliveryDate(bool $sameDay): Carbon
    {
        if ($sameDay) {
            return now()->startOfDay();
        }
        $date = now()->addDay()->startOfDay();
        if (now()->hour >= 19) {
            $date->addDay();
        }
        while ($date->isWeekend()) {
            $date->addDay();
        }

        return $date;
    }

    private function lines(array $draft): array
    {
        $goal = $draft['goal'] ?? 'maintain';

        return match ($draft['source'] ?? '') {
            'cart' => $this->cartLines($goal),
            'week' => $this->weekLines($goal),
            'pack' => $this->packLines((int) ($draft['schedule_id'] ?? 0), $goal),
            'plan' => $this->planLines((int) ($draft['plan_id'] ?? 0), $goal, $draft['duration'] ?? 'week'),
            default => [],
        };
    }

    private function cartLines(string $goal): array
    {
        return collect(Tray::lines())->map(function ($line) use ($goal) {
            $nutrition = $line['meal']->nutritionFor($goal);

            return [
                'meal' => $line['meal'],
                'name' => $line['meal']->name,
                'meal_type' => $line['meal']->meal_type,
                'day' => null,
                'goal' => $goal,
                'qty' => $line['qty'],
                'unit_price' => $line['meal']->priceFor($goal),
                'kcal' => $nutrition['kcal'],
                'protein' => $nutrition['protein'],
                'same_day' => $line['same_day'],
            ];
        })->all();
    }

    private function weekLines(string $goal): array
    {
        $state = WeekPlan::state();
        $ids = WeekPlan::selectedMealIds();
        $meals = Meal::query()->whereIn('id', $ids)->get()->keyBy('id');
        $lines = [];
        foreach (Catalog::DAYS as $day) {
            if (! ($state['days'][$day] ?? false)) {
                continue;
            }
            foreach ($state['slots'][$day] ?? [] as $type => $mealId) {
                if (! isset(Catalog::MEAL_TYPES[$type])) {
                    continue;
                }
                $meal = $meals->get($mealId);
                if (! $meal) {
                    continue;
                }
                $nutrition = $meal->nutritionFor($goal);
                $lines[] = [
                    'meal' => $meal,
                    'name' => $meal->name,
                    'meal_type' => $type,
                    'day' => $day,
                    'goal' => $goal,
                    'qty' => 1,
                    'unit_price' => $meal->priceFor($goal),
                    'kcal' => $nutrition['kcal'],
                    'protein' => $nutrition['protein'],
                    'same_day' => false,
                ];
            }
        }

        return $lines;
    }

    private function packLines(int $scheduleId, string $goal): array
    {
        $schedule = Schedule::query()->with('days.items.meal')->find($scheduleId);
        if (! $schedule) {
            return [];
        }
        $lines = [];
        foreach ($schedule->days as $day) {
            foreach ($day->items as $item) {
                if (! $item->meal || ! isset(Catalog::MEAL_TYPES[$item->meal_type])) {
                    continue;
                }
                $nutrition = $item->meal->nutritionFor($goal);
                $lines[] = [
                    'meal' => $item->meal,
                    'name' => $item->meal->name,
                    'meal_type' => $item->meal_type,
                    'day' => $day->day,
                    'goal' => $goal,
                    'qty' => 1,
                    'unit_price' => $item->meal->priceFor($goal),
                    'kcal' => $nutrition['kcal'],
                    'protein' => $nutrition['protein'],
                    'same_day' => false,
                ];
            }
        }

        return $lines;
    }

    private function planLines(int $planId, string $goal, string $duration): array
    {
        $plan = Plan::query()->find($planId);
        if (! $plan) {
            return [];
        }

        return [[
            'meal' => null,
            'name' => $plan->name.' · '.$plan->scopeLabel().' · '.(Catalog::GOALS[$goal] ?? $goal),
            'meal_type' => null,
            'day' => null,
            'goal' => $goal,
            'qty' => 1,
            'unit_price' => $plan->priceFor($goal, $duration),
            'kcal' => 0,
            'protein' => 0,
            'same_day' => false,
        ]];
    }

    private function scheduleFromWeek(User $user, string $goal): Schedule
    {
        $state = WeekPlan::state();
        $schedule = Schedule::query()->create([
            'user_id' => $user->id,
            'name' => $user->name."'s week",
            'goal' => $goal,
            'is_custom' => true,
            'is_user_created' => true,
        ]);
        foreach (Catalog::DAYS as $index => $day) {
            $slots = $state['slots'][$day] ?? [];
            if (! ($state['days'][$day] ?? false) || $slots === []) {
                continue;
            }
            $dayModel = $schedule->days()->create(['day' => $day, 'sort' => $index]);
            $sort = 0;
            foreach ($slots as $type => $mealId) {
                if (! $mealId || ! isset(Catalog::MEAL_TYPES[$type])) {
                    continue;
                }
                $dayModel->items()->create([
                    'meal_id' => $mealId,
                    'meal_type' => $type,
                    'sort' => $sort++,
                ]);
            }
        }

        return $schedule;
    }
}
