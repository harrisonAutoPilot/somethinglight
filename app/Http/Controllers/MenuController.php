<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Support\Catalog;
use App\Support\Money;
use App\Support\Search;
use App\Support\Tray;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $goal = $request->string('goal')->toString() ?: 'cut';
        if (! isset(Catalog::GOALS[$goal])) {
            $goal = 'cut';
        }
        $type = $request->string('type')->toString();
        $category = $request->string('category')->toString();
        $search = Search::term($request);
        $kcal = $request->integer('kcal');
        if ($kcal < 1) {
            $kcal = null;
        }

        $meals = Meal::query()
            ->whereIn('meal_type', array_keys(Catalog::MEAL_TYPES))
            ->with('allergens')
            ->when($search !== '', function ($query) use ($search) {
                $like = Search::like($search);
                $query->where('name', 'like', $like)->orWhere('description', 'like', $like);
            })
            ->when(isset(Catalog::MEAL_TYPES[$type]), fn ($q) => $q->where('meal_type', $type))
            ->when(isset(Catalog::CATEGORIES[$category]), fn ($q) => $q->whereJsonContains('categories', $category))
            ->orderBy('meal_type')
            ->orderBy('name')
            ->get();

        $calorieOptions = $meals
            ->map(fn (Meal $meal) => (int) round($meal->nutritionFor($goal)['kcal']))
            ->unique();
        if ($kcal !== null) {
            $calorieOptions->push($kcal);
        }
        $calorieOptions = $calorieOptions->unique()->sort()->values();

        if ($kcal !== null) {
            $meals = $meals
                ->filter(fn (Meal $meal) => $meal->nutritionFor($goal)['kcal'] <= $kcal)
                ->sortBy(fn (Meal $meal) => sprintf('%s-%08.1f-%s', $meal->meal_type, $meal->nutritionFor($goal)['kcal'], $meal->name));
        }

        $meals = $meals->groupBy('meal_type');

        return view('menu.index', compact('meals', 'goal', 'type', 'category', 'search', 'kcal', 'calorieOptions'));
    }

    public function suggest(Request $request): JsonResponse
    {
        $goal = $request->string('goal')->toString() ?: 'cut';
        if (! isset(Catalog::GOALS[$goal])) {
            $goal = 'cut';
        }
        $search = Search::term($request);
        if ($search === '') {
            return response()->json([]);
        }
        $like = Search::like($search);

        $meals = Meal::query()
            ->whereIn('meal_type', array_keys(Catalog::MEAL_TYPES))
            ->where(fn ($query) => $query->where('name', 'like', $like)->orWhere('description', 'like', $like))
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(fn (Meal $meal) => [
                'name' => $meal->name,
                'detail' => $meal->typeLabel(),
                'aside' => Money::naira($meal->priceFor($goal)),
                'url' => route('menu.show', ['meal' => $meal, 'goal' => $goal]),
            ])
            ->values();

        return response()->json($meals);
    }

    public function show(Meal $meal, Request $request): View
    {
        abort_unless(isset(Catalog::MEAL_TYPES[$meal->meal_type]), 404);
        $goal = $request->string('goal')->toString() ?: 'cut';
        if (! isset(Catalog::GOALS[$goal])) {
            $goal = 'cut';
        }
        $meal->load(['allergens', 'ingredients' => fn ($query) => $query->orderBy('name')]);
        $related = Meal::query()
            ->where('meal_type', $meal->meal_type)
            ->whereKeyNot($meal->id)
            ->take(4)
            ->get();

        return view('menu.show', compact('meal', 'goal', 'related'));
    }

    public function add(Request $request, Meal $meal): RedirectResponse
    {
        abort_unless(isset(Catalog::MEAL_TYPES[$meal->meal_type]), 404);
        $data = $request->validate([
            'goal' => 'required|in:'.implode(',', array_keys(Catalog::GOALS)),
            'same_day' => 'nullable|boolean',
            'qty' => 'nullable|integer|min:1|max:10',
        ]);
        $sameDay = $request->boolean('same_day');
        if ($sameDay && ! $meal->sameDayAvailable()) {
            return back()->withErrors(['stock' => 'That plate is not on the same-day pass right now. You can still preorder it.']);
        }
        if ($meal->sold_out) {
            return back()->withErrors(['stock' => 'This plate is sold out.']);
        }
        Tray::add($meal, $data['goal'], $sameDay, (int) ($data['qty'] ?? 1));

        return back()->with('status', $meal->name.' is in your cart.');
    }
}
