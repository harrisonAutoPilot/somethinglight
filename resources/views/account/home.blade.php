@extends('layouts.site')
@section('title', 'Account')
@section('content')
<h1>Hello, {{ auth()->user()->name }}</h1>
<div class="row">
    <a class="btn small secondary" href="{{ route('account.plan') }}">Plan</a>
    <a class="btn small secondary" href="{{ route('account.orders') }}">Orders</a>
    <a class="btn small secondary" href="{{ route('account.blacklist') }}">Blacklist</a>
    <a class="btn small secondary" href="{{ route('account.profile') }}">Profile</a>
</div>
@if ($subscription)
    <article class="card" style="margin-top:1rem">
        <span class="badge">{{ $subscription->status }}</span>
        <h2>{{ $subscription->plan->name ?? 'Custom week' }}</h2>
        <p>{{ $subscription->starts_on->toFormattedDateString() }} – {{ $subscription->ends_on->toFormattedDateString() }} · {{ \App\Support\Catalog::GOALS[$subscription->goal] ?? $subscription->goal }}</p>
        @if ($subscription->schedule)
            @foreach ($subscription->schedule->days as $day)
                <p><strong>{{ ucfirst($day->day) }}:</strong>
                    {{ $day->items->map(fn ($item) => $item->meal?->name)->filter()->join(', ') }}
                </p>
            @endforeach
        @endif
    </article>
@else
    <p>No active plan yet. <a href="{{ route('plans.index') }}">See plans</a> or <a href="{{ route('build.index') }}">build a week</a>.</p>
@endif
<h2>Recent orders</h2>
@forelse ($orders as $order)
    <p><a href="{{ route('account.orders.show', $order) }}">{{ $order->number }}</a> · {{ $order->status }} · @naira($order->total)</p>
@empty
    <p class="muted">No orders yet.</p>
@endforelse
@if (auth()->user()->role === 'partner')
    <article class="card">
        <h2>Partner application</h2>
        <p>Status: {{ auth()->user()->partner_status }}. @if(auth()->user()->isApprovedPartner()) Your code is <strong>{{ auth()->user()->referral_code }}</strong>. Customers get 10% off. You earn 10% of what they pay for meals, after a 7-day hold. @endif</p>
    </article>
@endif
@endsection
