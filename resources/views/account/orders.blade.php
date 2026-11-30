@extends('layouts.site')
@section('title', 'Orders')
@section('content')
<h1>Orders</h1>
@include('partials.lookup', [
    'action' => route('account.orders'),
    'suggest' => route('account.orders.suggest'),
    'value' => $search,
    'placeholder' => 'Search your orders',
    'empty' => 'No orders match that.',
])
@foreach ($orders as $order)
    <p><a href="{{ route('account.orders.show', $order) }}">{{ $order->number }}</a> · {{ $order->status }} · @naira($order->total) · {{ $order->created_at->toFormattedDateString() }}</p>
@endforeach
{{ $orders->links() }}
@endsection
