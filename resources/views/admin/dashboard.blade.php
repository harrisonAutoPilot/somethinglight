@extends('layouts.admin')
@section('title', 'Overview')
@section('content')
<h1>Overview</h1>
<div class="grid-4">
    <article class="card"><div class="muted">Orders today</div><div class="stat">{{ $ordersToday }}</div></article>
    <article class="card"><div class="muted">Paid volume</div><div class="stat">@naira($paidTotal)</div></article>
    <article class="card"><div class="muted">Active plans</div><div class="stat">{{ $activePlans }}</div></article>
    <article class="card"><div class="muted">Customers</div><div class="stat">{{ $customers }}</div></article>
</div>
<h2>Low stock</h2>
@forelse ($lowStock as $ingredient)
    <p>{{ $ingredient->name }}: {{ $ingredient->on_hand }} {{ $ingredient->unit }} (reorder at {{ $ingredient->reorder_point }})</p>
@empty
    <p class="muted">Nothing is under its reorder point.</p>
@endforelse
<h2>Latest orders</h2>
@foreach ($recentOrders as $order)
    <p><a href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a> · {{ $order->user->name }} · {{ $order->status }} · @naira($order->total)</p>
@endforeach
@endsection
