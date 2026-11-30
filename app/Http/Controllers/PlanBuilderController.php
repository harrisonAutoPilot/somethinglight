<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Support\Catalog;
use App\Support\WeekPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanBuilderController extends Controller
{
    public function index(): View
    {
        $state = WeekPlan::state();
        $meals = Meal::query()->whereIn('id', WeekPlan::selectedMealIds())->get()->keyBy('id');

        return view('build.index', compact('state', 'meals'));
    }

    public function goal(Request $request): RedirectResponse
    {
        $data = $request->validate(['goal' => 'required|in:'.implode(',', array_keys(Catalog::GOALS))]);
        WeekPlan::setGoal($data['goal']);

        return back();
    }

    public function toggle(string $day): RedirectResponse
    {
        abort_unless(in_array($day, Catalog::DAYS, true), 404);
        WeekPlan::toggleDay($day);

        return back();
    }

    public function clear(string $day): RedirectResponse
    {
        abort_unless(in_array($day, Catalog::DAYS, true), 404);
        WeekPlan::clearDay($day);

        return back();
    }

    public function pick(string $day, string $type, Request $request): View
    {
        abort_unless(in_array($day, Catalog::DAYS, true) && isset(Catalog::MEAL_TYPES[$type]), 404);
        $goal = $request->string('goal')->toString() ?: WeekPlan::goal();
        $meals = Meal::query()->where('meal_type', $type)->where('is_addon', false)->orderBy('name')->get();

        return view('build.pick', compact('day', 'type', 'meals', 'goal'));
    }

    public function set(Request $request, string $day, string $type): RedirectResponse
    {
        abort_unless(in_array($day, Catalog::DAYS, true) && isset(Catalog::MEAL_TYPES[$type]), 404);
        $data = $request->validate(['meal_id' => 'required|exists:meals,id']);
        $meal = Meal::query()->findOrFail($data['meal_id']);
        abort_unless($meal->meal_type === $type, 422);
        WeekPlan::setSlot($day, $type, $meal->id);

        return redirect()->route('build.index')->with('status', $meal->name.' added to '.ucfirst($day).'.');
    }
}
