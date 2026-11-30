<?php

namespace App\Http\Controllers;

use App\Models\Allergen;
use App\Models\Location;
use App\Models\Meal;
use App\Models\Order;
use App\Support\Money;
use App\Support\Search;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function home(): View
    {
        $user = auth()->user();
        $subscription = $user->activeSubscription();
        $subscription?->load('plan', 'schedule.days.items.meal');

        return view('account.home', [
            'subscription' => $subscription,
            'orders' => $user->orders()->latest()->take(5)->get(),
        ]);
    }

    public function onboarding(): View
    {
        return view('account.onboarding', [
            'allergens' => Allergen::query()->orderBy('name')->get(),
            'locations' => Location::query()->where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function saveOnboarding(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => 'nullable|string|max:30',
            'gender' => 'nullable|in:female,male',
            'date_of_birth' => 'nullable|date|before:-16 years',
            'weight_kg' => 'nullable|numeric|min:35|max:250',
            'height_cm' => 'nullable|integer|min:120|max:230',
            'activity_level' => 'nullable|string|max:40',
            'goal' => 'nullable|in:cut,maintain,bulk',
            'health_notes' => 'nullable|string|max:1000',
            'address' => 'nullable|string|max:255',
            'location_id' => 'nullable|exists:locations,id',
            'allergens' => 'array',
            'allergens.*' => 'exists:allergens,id',
        ]);
        $user = $request->user();
        $user->fill(collect($data)->except('allergens')->all());
        $user->onboarded_at = now();
        $user->save();
        $user->allergies()->sync($data['allergens'] ?? []);

        return redirect()->route('account.home')->with('status', 'Your profile is set. The kitchen will avoid the allergens you marked.');
    }

    public function plan(): View
    {
        $subscription = auth()->user()->activeSubscription();
        $subscription?->load('plan', 'schedule.days.items.meal');

        return view('account.plan', compact('subscription'));
    }

    public function pause(Request $request): RedirectResponse
    {
        $subscription = $request->user()->activeSubscription();
        abort_unless($subscription && $subscription->status === 'active', 404);
        $data = $request->validate([
            'resumes_on' => 'required|date|after:today',
            'pause_reason' => 'required|string|max:180',
        ]);
        if (now()->hour >= 22) {
            return back()->withErrors(['pause' => 'Pauses need to be in before 10:00 PM so tomorrow’s cook is already locked.']);
        }
        $subscription->update([
            'status' => 'paused',
            'paused_on' => now(),
            'resumes_on' => $data['resumes_on'],
            'pause_reason' => $data['pause_reason'],
        ]);

        return back()->with('status', 'Plan paused. It resumes on '.Carbon::parse($data['resumes_on'])->toFormattedDateString().'.');
    }

    public function resume(Request $request): RedirectResponse
    {
        $subscription = $request->user()->subscriptions()->where('status', 'paused')->latest()->firstOrFail();
        $subscription->update([
            'status' => 'active',
            'paused_on' => null,
            'resumes_on' => null,
            'pause_reason' => null,
        ]);

        return back()->with('status', 'Your plan is active again.');
    }

    public function orders(Request $request): View
    {
        $search = Search::term($request);

        return view('account.orders', [
            'search' => $search,
            'orders' => $request->user()->orders()
                ->when($search !== '', fn ($query) => $query->where('number', 'like', Search::like($search)))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function suggestOrders(Request $request): JsonResponse
    {
        $search = Search::term($request);
        if ($search === '') {
            return response()->json([]);
        }
        $orders = $request->user()->orders()
            ->where('number', 'like', Search::like($search))
            ->latest()
            ->limit(8)
            ->get()
            ->map(fn (Order $order) => [
                'name' => $order->number,
                'detail' => $order->status,
                'aside' => Money::naira($order->total),
                'url' => route('account.orders.show', $order),
            ]);

        return response()->json($orders);
    }

    public function order(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load('items.meal', 'location', 'plan');

        return view('account.order', compact('order'));
    }

    public function blacklist(): View
    {
        return view('account.blacklist', [
            'meals' => Meal::query()->orderBy('name')->get(),
            'blocked' => auth()->user()->blacklistedMeals()->pluck('meals.id'),
        ]);
    }

    public function saveBlacklist(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'meals' => 'array',
            'meals.*' => 'exists:meals,id',
        ]);
        $request->user()->blacklistedMeals()->sync($data['meals'] ?? []);

        return back()->with('status', 'Blacklist updated. Those plates will not be assigned to you.');
    }

    public function profile(): View
    {
        return view('account.profile', [
            'locations' => Location::query()->where('active', true)->orderBy('name')->get(),
            'allergens' => Allergen::query()->orderBy('name')->get(),
        ]);
    }

    public function saveProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'location_id' => 'nullable|exists:locations,id',
            'health_notes' => 'nullable|string|max:1000',
            'goal' => 'nullable|in:cut,maintain,bulk',
            'allergens' => 'array',
            'allergens.*' => 'exists:allergens,id',
        ]);
        $request->user()->fill(collect($data)->except('allergens')->all())->save();
        $request->user()->allergies()->sync($data['allergens'] ?? []);

        return back()->with('status', 'Profile saved.');
    }
}
