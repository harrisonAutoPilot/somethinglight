@extends('layouts.admin')
@section('content')
<h1>Orders</h1>
@include('partials.lookup', [
    'action' => route('admin.orders.index'),
    'suggest' => route('admin.suggest', 'orders'),
    'value' => $search,
    'placeholder' => 'Search orders or customers',
    'empty' => 'No orders match that.',
    'hidden' => ['status' => $status],
])
<div class="filters">
    @foreach (['', 'pending', 'paid', 'preparing', 'out_for_delivery', 'delivered', 'cancelled'] as $item)
        <a class="chip {{ $status === $item ? 'on' : '' }}" href="{{ route('admin.orders.index', array_filter(['status' => $item, 'q' => $search])) }}">{{ $item === '' ? 'All' : $item }}</a>
    @endforeach
</div>
<table>
    @foreach ($orders as $order)
        <tr>
            <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a></td>
            <td>{{ $order->user->name }}</td>
            <td>{{ $order->status }}</td>
            <td>{{ $order->source }}</td>
            <td>@naira($order->total)</td>
        </tr>
    @endforeach
</table>
{{ $orders->links() }}
@endsection
