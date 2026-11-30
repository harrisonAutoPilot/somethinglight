@extends('layouts.admin')
@section('content')
<h1>{{ $user->name }}</h1>
<p>{{ $user->email }} · {{ $user->role }} · {{ $user->phone }}</p>
<p>{{ $user->address }} {{ $user->location?->name }}</p>
<p>Allergens: {{ $user->allergies->pluck('name')->join(', ') ?: 'none listed' }}</p>
<p>{{ $user->health_notes }}</p>
<h2>Plans</h2>
@foreach ($user->subscriptions as $subscription)
    <p>{{ $subscription->plan->name ?? 'Custom' }} · {{ $subscription->status }} · {{ $subscription->starts_on->toDateString() }}</p>
@endforeach
<h2>Orders</h2>
@foreach ($user->orders as $order)
    <p><a href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a> · @naira($order->total)</p>
@endforeach
@endsection
