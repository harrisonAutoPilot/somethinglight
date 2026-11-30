<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meal;
use App\Models\Schedule;
use App\Support\Catalog;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $search = Search::term($request);

        return view('admin.schedules.index', [
            'search' => $search,
            'schedules' => Schedule::query()
                ->withCount('days')
                ->when($search !== '', fn ($query) => $query->where('name', 'like', Search::like($search)))
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Schedule(['goal' => 'cut', 'is_public' => true, 'target_calories' => ['min' => 1500, 'max' => 1500]]));
    }

    public function store(Request $request): RedirectResponse
    {
        $schedule = Schedule::query()->create($this->payload($request));
        $this->syncDays($schedule, $request);

        return redirect()->route('admin.schedules.edit', $schedule)->with('status', 'Schedule saved.');
    }

    public function edit(Schedule $schedule): View
    {
        $schedule->load('days.items');

        return $this->form($schedule);
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule->load('days.items');
        $hidden = [];
        foreach ($schedule->days as $day) {
            foreach ($day->items as $item) {
                if (! isset(Catalog::MEAL_TYPES[$item->meal_type])) {
                    $hidden[$day->day][] = $item;
                }
            }
        }
        $schedule->update($this->payload($request, $schedule));
        $schedule->days()->delete();
        $this->syncDays($schedule, $request, $hidden);

        return back()->with('status', 'Schedule updated.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('status', 'Schedule archived from the catalogue.');
    }

    private function form(Schedule $schedule): View
    {
        $selected = [];
        foreach ($schedule->days as $day) {
            foreach ($day->items as $item) {
                $selected[$day->day][$item->meal_type] = $item->meal_id;
            }
        }

        return view('admin.schedules.form', [
            'schedule' => $schedule,
            'meals' => Meal::query()->orderBy('meal_type')->orderBy('name')->get()->groupBy('meal_type'),
            'selected' => $selected,
        ]);
    }

    private function payload(Request $request, ?Schedule $schedule = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'description' => 'nullable|string',
            'goal' => 'required|in:cut,maintain,bulk',
            'spotlight_category' => 'nullable|string|max:40',
            'target_min' => 'nullable|integer|min:0',
            'target_max' => 'nullable|integer|min:0',
        ]);
        $slug = Str::slug($data['name']);
        $base = $slug;
        $i = 2;
        while (Schedule::query()->where('slug', $slug)->when($schedule, fn ($q) => $q->whereKeyNot($schedule->id))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return [
            'name' => $data['name'],
            'slug' => $request->boolean('is_public') ? $slug : null,
            'description' => $data['description'] ?? null,
            'goal' => $data['goal'],
            'spotlight_category' => $data['spotlight_category'] ?? null,
            'is_public' => $request->boolean('is_public'),
            'is_spotlight' => $request->boolean('is_spotlight'),
            'archived' => $request->boolean('archived'),
            'target_calories' => ['min' => (int) ($data['target_min'] ?? 0), 'max' => (int) ($data['target_max'] ?? 0)],
        ];
    }

    private function syncDays(Schedule $schedule, Request $request, array $hidden = []): void
    {
        foreach (Catalog::DAYS as $index => $day) {
            $slots = $request->input("slots.$day", []);
            $filled = array_filter($slots);
            $kept = $hidden[$day] ?? [];
            if ($filled === [] && $kept === []) {
                continue;
            }
            $dayModel = $schedule->days()->create(['day' => $day, 'sort' => $index]);
            $sort = 0;
            foreach ($filled as $type => $mealId) {
                if (! isset(Catalog::MEAL_TYPES[$type])) {
                    continue;
                }
                $dayModel->items()->create([
                    'meal_id' => $mealId,
                    'meal_type' => $type,
                    'sort' => $sort++,
                ]);
            }
            foreach ($kept as $item) {
                $dayModel->items()->create([
                    'meal_id' => $item->meal_id,
                    'meal_type' => $item->meal_type,
                    'sort' => $sort++,
                ]);
            }
        }
    }
}
