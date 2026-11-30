<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Schedule;
use App\Services\CheckoutService;
use App\Support\Catalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function start(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'source' => 'required|in:cart,week,pack,plan',
            'goal' => 'nullable|in:'.implode(',', array_keys(Catalog::GOALS)),
            'schedule_id' => 'nullable|exists:schedules,id',
            'plan_id' => 'nullable|exists:plans,id',
            'duration' => 'nullable|in:week,month',
        ]);
        if ($data['source'] === 'pack') {
            $schedule = Schedule::query()->findOrFail($data['schedule_id']);
            $data['goal'] = $data['goal'] ?? $schedule->goal;
        }
        if ($data['source'] === 'plan') {
            $data['goal'] = $data['goal'] ?? 'cut';
            $data['duration'] = $data['duration'] ?? 'week';
        }
        session(['checkout' => $data]);

        return redirect()->route('checkout.show');
    }

    public function show(Request $request, CheckoutService $checkout): View
    {
        $draft = session('checkout');
        abort_unless($draft, 404);
        $code = $request->string('code')->toString() ?: null;
        $locationId = $request->integer('location_id') ?: $request->user()->location_id;
        try {
            $quote = $checkout->quote($draft, $code, $locationId, $request->string('fulfillment')->toString() ?: 'delivery');
        } catch (ValidationException $e) {
            $quote = $checkout->quote($draft, null, $locationId, 'delivery');
            session()->flash('errors', $e->validator->errors());
        }

        return view('checkout.show', [
            'draft' => $draft,
            'quote' => $quote,
            'locations' => Location::query()->where('active', true)->orderBy('name')->get(),
            'code' => $code,
            'plan' => isset($draft['plan_id']) ? Plan::query()->find($draft['plan_id']) : null,
        ]);
    }

    public function store(Request $request, CheckoutService $checkout): RedirectResponse
    {
        $draft = session('checkout');
        abort_unless($draft, 404);
        $data = $request->validate([
            'fulfillment' => 'required|in:delivery,pickup',
            'location_id' => 'required_if:fulfillment,delivery|nullable|exists:locations,id',
            'address' => 'nullable|string|max:255',
            'delivery_notes' => 'nullable|string|max:500',
            'discount_code' => 'nullable|string|max:40',
            'payment_method' => 'required|in:card,delivery',
            'include_snacks' => 'nullable|boolean',
        ]);
        $order = $checkout->place($request->user(), $draft, $data);
        session()->forget('checkout');

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load('items', 'location', 'plan');

        return view('checkout.success', compact('order'));
    }

    public function plans(): View
    {
        $plans = Plan::query()->where('active', true)->orderBy('name')->get()->groupBy('slug');

        return view('pages.plans', [
            'groups' => $plans,
            'goals' => Catalog::GOALS,
        ]);
    }
}
