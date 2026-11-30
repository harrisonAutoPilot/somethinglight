<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Support\Catalog;
use App\Support\Search;
use App\Support\WeekPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackController extends Controller
{
    public function index(Request $request): View
    {
        $search = Search::term($request);
        $packs = Schedule::query()
            ->where('is_public', true)
            ->where('archived', false)
            ->whereIn('goal', array_keys(Catalog::GOALS))
            ->when($search !== '', function ($query) use ($search) {
                $like = Search::like($search);
                $query->where(fn ($inner) => $inner->where('name', 'like', $like)->orWhere('description', 'like', $like));
            })
            ->with('days.items.meal')
            ->latest()
            ->get();

        return view('packs.index', compact('packs', 'search'));
    }

    public function suggest(Request $request): JsonResponse
    {
        $search = Search::term($request);
        if ($search === '') {
            return response()->json([]);
        }
        $like = Search::like($search);
        $packs = Schedule::query()
            ->where('is_public', true)
            ->where('archived', false)
            ->whereIn('goal', array_keys(Catalog::GOALS))
            ->where(fn ($query) => $query->where('name', 'like', $like)->orWhere('description', 'like', $like))
            ->withCount('days')
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(fn (Schedule $pack) => [
                'name' => $pack->name,
                'detail' => Catalog::GOALS[$pack->goal] ?? $pack->goal,
                'aside' => $pack->days_count.' days',
                'url' => route('packs.show', $pack),
            ]);

        return response()->json($packs);
    }

    public function show(Schedule $schedule): View
    {
        abort_unless($schedule->is_public && ! $schedule->archived && isset(Catalog::GOALS[$schedule->goal]), 404);
        $schedule->load('days.items.meal');

        return view('packs.show', compact('schedule'));
    }

    public function use(Schedule $schedule): RedirectResponse
    {
        abort_unless($schedule->is_public && isset(Catalog::GOALS[$schedule->goal]), 404);
        $schedule->load('days.items');
        $slots = [];
        foreach (Catalog::DAYS as $day) {
            $slots[$day] = [];
        }
        foreach ($schedule->days as $day) {
            foreach ($day->items as $item) {
                if (! isset(Catalog::MEAL_TYPES[$item->meal_type])) {
                    continue;
                }
                $slots[$day->day][$item->meal_type] = $item->meal_id;
            }
        }
        WeekPlan::loadSlots($slots, $schedule->goal);

        return redirect()->route('build.index')->with('status', '“'.$schedule->name.'” is loaded in your week. Swap anything before you pay.');
    }
}
