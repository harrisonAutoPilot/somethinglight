<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Allergen;
use App\Models\BlogPost;
use App\Models\Discount;
use App\Models\Faq;
use App\Models\Ingredient;
use App\Models\Location;
use App\Models\Meal;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Schedule;
use App\Models\Subscription;
use App\Models\User;
use App\Support\Catalog;
use App\Support\Money;
use App\Support\Search;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SuggestController extends Controller
{
    public function __invoke(Request $request, string $module): JsonResponse
    {
        $term = Search::term($request);
        if ($term === '') {
            return response()->json([]);
        }
        $like = Search::like($term);

        $items = match ($module) {
            'meals' => Meal::query()->whereIn('meal_type', array_keys(Catalog::MEAL_TYPES))->where('name', 'like', $like)->orderBy('name')->limit(8)->get()
                ->map(fn (Meal $meal) => [
                    'name' => $meal->name,
                    'detail' => $meal->typeLabel(),
                    'aside' => Money::naira($meal->priceFor('cut')),
                    'url' => route('admin.meals.edit', $meal),
                ]),
            'orders' => Order::query()->with('user')
                ->where(function ($query) use ($like) {
                    $query->where('number', 'like', $like)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $like)->orWhere('email', 'like', $like));
                })
                ->latest()->limit(8)->get()
                ->map(fn (Order $order) => [
                    'name' => $order->number,
                    'detail' => $order->user->name,
                    'aside' => $order->status,
                    'url' => route('admin.orders.show', $order),
                ]),
            'people' => User::query()
                ->where(fn ($query) => $query->where('name', 'like', $like)->orWhere('email', 'like', $like))
                ->orderBy('name')->limit(8)->get()
                ->map(fn (User $user) => [
                    'name' => $user->name,
                    'detail' => $user->email,
                    'aside' => $user->role,
                    'url' => route('admin.users.show', $user),
                ]),
            'inventory' => Ingredient::query()->where('name', 'like', $like)->orderBy('name')->limit(8)->get()
                ->map(fn (Ingredient $ingredient) => [
                    'name' => $ingredient->name,
                    'detail' => $ingredient->on_hand.' '.$ingredient->unit,
                    'aside' => $ingredient->isLow() ? 'Low' : '',
                    'url' => route('admin.inventory.index', ['q' => $ingredient->name]).'#ingredient-'.$ingredient->id,
                ]),
            'schedules' => Schedule::query()->where('name', 'like', $like)->orderBy('name')->limit(8)->get()
                ->map(fn (Schedule $schedule) => [
                    'name' => $schedule->name,
                    'detail' => $schedule->is_public ? 'Public pack' : 'Private',
                    'aside' => $schedule->goal,
                    'url' => route('admin.schedules.edit', $schedule),
                ]),
            'faqs' => Faq::query()->where(fn ($query) => $query->where('question', 'like', $like)->orWhere('answer', 'like', $like))
                ->orderBy('question')->limit(8)->get()
                ->map(fn (Faq $faq) => [
                    'name' => $faq->question,
                    'detail' => $faq->category,
                    'aside' => '',
                    'url' => route('admin.faqs.index', ['q' => $faq->question]).'#faq-'.$faq->id,
                ]),
            'discounts' => Discount::query()->where('code', 'like', $like)->orderBy('code')->limit(8)->get()
                ->map(fn (Discount $discount) => [
                    'name' => $discount->code,
                    'detail' => $discount->type,
                    'aside' => (string) $discount->value,
                    'url' => route('admin.discounts.index', ['q' => $discount->code]),
                ]),
            'posts' => BlogPost::query()->where(fn ($query) => $query->where('title', 'like', $like)->orWhere('excerpt', 'like', $like))
                ->latest()->limit(8)->get()
                ->map(fn (BlogPost $post) => [
                    'name' => $post->title,
                    'detail' => $post->category,
                    'aside' => $post->published_at ? 'Live' : 'Draft',
                    'url' => route('admin.blog.edit', $post),
                ]),
            'locations' => Location::query()->where('name', 'like', $like)->orderBy('name')->limit(8)->get()
                ->map(fn (Location $location) => [
                    'name' => $location->name,
                    'detail' => $location->active ? 'Active' : 'Paused',
                    'aside' => Money::naira($location->delivery_price),
                    'url' => route('admin.locations.index', ['q' => $location->name]).'#area-'.$location->id,
                ]),
            'partners' => User::query()->where('role', 'partner')
                ->where(fn ($query) => $query->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('referral_code', 'like', $like))
                ->orderBy('name')->limit(8)->get()
                ->map(fn (User $user) => [
                    'name' => $user->name,
                    'detail' => $user->partner_type,
                    'aside' => $user->partner_status,
                    'url' => route('admin.users.show', $user),
                ]),
            'subscriptions' => Subscription::query()->with('user', 'plan')
                ->where(function ($query) use ($like) {
                    $query->whereHas('user', fn ($user) => $user->where('name', 'like', $like)->orWhere('email', 'like', $like))
                        ->orWhereHas('plan', fn ($plan) => $plan->where('name', 'like', $like));
                })
                ->latest()->limit(8)->get()
                ->map(fn (Subscription $subscription) => [
                    'name' => $subscription->user->name,
                    'detail' => $subscription->plan->name ?? 'Custom week',
                    'aside' => $subscription->status,
                    'url' => route('admin.users.show', $subscription->user),
                ]),
            'plans' => Plan::query()->where('name', 'like', $like)->orderBy('name')->limit(8)->get()
                ->map(fn (Plan $plan) => [
                    'name' => $plan->name,
                    'detail' => $plan->scopeLabel(),
                    'aside' => $plan->active ? 'On sale' : 'Hidden',
                    'url' => route('admin.plans.index', ['q' => $plan->name]).'#plan-'.$plan->id,
                ]),
            'allergens' => Allergen::query()->where(fn ($query) => $query->where('name', 'like', $like)->orWhere('description', 'like', $like))
                ->orderBy('name')->limit(8)->get()
                ->map(fn (Allergen $allergen) => [
                    'name' => $allergen->name,
                    'detail' => $allergen->description,
                    'aside' => '',
                    'url' => route('admin.allergens.index', ['q' => $allergen->name]).'#allergen-'.$allergen->id,
                ]),
            default => null,
        };

        abort_if($items === null, 404);

        return response()->json($items->values());
    }
}
