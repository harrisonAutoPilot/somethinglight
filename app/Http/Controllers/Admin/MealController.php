<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Allergen;
use App\Models\Ingredient;
use App\Models\Meal;
use App\Models\ScheduleItem;
use App\Services\CloudinaryMedia;
use App\Support\Catalog;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MealController extends Controller
{
    public function index(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.meals.index', [
            'search' => $search,
            'meals' => Meal::query()
                ->whereIn('meal_type', array_keys(Catalog::MEAL_TYPES))
                ->withCount('ingredients')
                ->when($search !== '', fn ($query) => $query->where('name', 'like', Search::like($search)))
                ->orderBy('meal_type')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.meals.form', [
            'meal' => new Meal([
                'prices' => ['cut' => 0, 'maintain' => 0, 'bulk' => 0],
                'nutrition' => [
                    'cut' => ['kcal' => 0, 'protein' => 0, 'carb' => 0, 'fat' => 0, 'fiber' => 0],
                    'maintain' => ['kcal' => 0, 'protein' => 0, 'carb' => 0, 'fat' => 0, 'fiber' => 0],
                    'bulk' => ['kcal' => 0, 'protein' => 0, 'carb' => 0, 'fat' => 0, 'fiber' => 0],
                ],
                'categories' => [],
                'preorder_enabled' => true,
                'is_substitutable' => true,
            ]),
            'allergens' => Allergen::query()->orderBy('name')->get(),
            'ingredients' => Ingredient::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $meal = Meal::query()->create($this->validated($request));
        $this->sync($meal, $request);

        return redirect()->route('admin.meals.edit', $meal)->with('status', 'Meal published.');
    }

    public function edit(Meal $meal): View
    {
        $meal->load('allergens', 'ingredients');

        return view('admin.meals.form', [
            'meal' => $meal,
            'allergens' => Allergen::query()->orderBy('name')->get(),
            'ingredients' => Ingredient::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Meal $meal): RedirectResponse
    {
        $meal->update($this->validated($request, $meal));
        $this->sync($meal, $request);

        return back()->with('status', 'Meal saved.');
    }

    public function destroy(Meal $meal): RedirectResponse
    {
        if (ScheduleItem::query()->where('meal_id', $meal->id)->exists()) {
            return back()->withErrors(['meal' => 'This meal is inside a schedule. Remove it there first.']);
        }
        $meal->delete();

        return redirect()->route('admin.meals.index')->with('status', 'Meal removed.');
    }

    private function validated(Request $request, ?Meal $meal = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'meal_type' => 'required|in:'.implode(',', array_keys(Catalog::MEAL_TYPES)),
            'description' => 'required|string',
            'why_special' => 'nullable|string',
            'storage_instructions' => 'nullable|string',
            'prices' => 'required|array',
            'prices.cut' => 'required|numeric|min:0',
            'prices.maintain' => 'required|numeric|min:0',
            'nutrition' => 'required|array',
            'categories' => 'array',
            'prepared_qty' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:4096',
        ]);
        foreach (Catalog::GOALS as $goal => $label) {
            foreach (['kcal', 'protein', 'carb', 'fat', 'fiber'] as $macro) {
                $data['nutrition'][$goal][$macro] = (float) ($request->input("nutrition.$goal.$macro") ?? 0);
            }
        }
        $slug = Str::slug($data['name']);
        $base = $slug;
        $i = 2;
        while (Meal::query()->where('slug', $slug)->when($meal, fn ($q) => $q->whereKeyNot($meal->id))->exists()) {
            $slug = $base.'-'.$i++;
        }
        if ($meal?->meal_type === 'snack') {
            $data['meal_type'] = 'snack';
        }
        $data['slug'] = $slug;
        $hiddenCategories = ['weight_loss', 'gain', 'muscle'];
        $kept = array_values(array_intersect($meal?->categories ?? [], $hiddenCategories));
        $data['categories'] = array_values(array_unique([...$request->input('categories', []), ...$kept]));
        foreach (['spotlight', 'is_new', 'is_best_seller', 'is_chef_special', 'is_addon', 'is_substitutable', 'sold_out', 'preorder_enabled', 'same_day_enabled'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }
        $data['prepared_qty'] = (int) ($data['prepared_qty'] ?? 0);
        $existingPrices = $meal?->prices ?? [];
        $existingNutrition = $meal?->nutrition ?? [];
        $data['prices']['bulk'] = $data['prices']['bulk'] ?? ($existingPrices['bulk'] ?? $data['prices']['maintain']);
        $data['nutrition']['bulk'] = $data['nutrition']['bulk'] ?? ($existingNutrition['bulk'] ?? $data['nutrition']['maintain']);
        if ($request->hasFile('image')) {
            $data['image'] = app(CloudinaryMedia::class)->upload($request->file('image'), 'meals');
        } else {
            unset($data['image']);
        }

        return $data;
    }

    private function sync(Meal $meal, Request $request): void
    {
        $meal->allergens()->sync($request->input('allergens', []));
        $recipe = [];
        foreach ($request->input('recipe', []) as $row) {
            if (! empty($row['id']) && (float) ($row['quantity'] ?? 0) > 0) {
                $recipe[(int) $row['id']] = ['quantity' => $row['quantity']];
            }
        }
        $meal->ingredients()->sync($recipe);
    }
}
