@extends('layouts.site')
@section('title', 'Orders')
@section('content')
<h1>Orders</h1>
@if ($orders->total() === 0 && $search === '')
    <article class="card empty-state">
        <img src="{{ asset('images/empty-orders.jpg') }}" alt="An empty plate, a small bowl, and a spoon.">
        <h2>Nothing on the table yet</h2>
        <p class="muted">Order a plate and the receipt will wait here.</p>
        <a class="btn" href="{{ route('menu.index') }}">See the menu</a>
    </article>
@else
    @include('partials.lookup', [
        'action' => route('account.orders'),
        'suggest' => route('account.orders.suggest'),
        'value' => $search,
        'placeholder' => 'Search your orders',
        'empty' => 'No orders match that.',
    ])
    @if ($orders->isEmpty())
        <p class="muted">No orders match that.</p>
    @else
        <div class="order-list">
            @foreach ($orders as $order)
                <a class="card order-row" href="{{ route('account.orders.show', $order) }}">
                    <span class="meta">
                        <strong>{{ $order->number }}</strong>
                        <span class="muted">{{ $order->created_at->toFormattedDateString() }}</span>
                    </span>
                    <span class="badge">{{ ucfirst($order->status) }}</span>
                    <span class="price">@naira($order->total)</span>
                </a>
            @endforeach
        </div>
        {{ $orders->links() }}
    @endif
@endif
@endsection
