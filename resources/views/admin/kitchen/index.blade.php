@extends('layouts.admin')
@section('content')
<h1>Kitchen today</h1>
<h2>To plate</h2>
@forelse ($tally as $row)
    <p>{{ $row['qty'] }} × {{ $row['name'] }} ({{ $row['goal'] }}) @if($row['same_day']) <span class="badge live">Same day</span> @endif</p>
@empty
    <p>No deliveries dated today.</p>
@endforelse
<h2>Orders</h2>
@foreach ($orders as $order)
    <article class="card" style="margin-top:.5rem">
        <a href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a> · {{ $order->user->name }} · {{ $order->status }}
        <p>{{ $order->items->pluck('name')->join(', ') }}</p>
    </article>
@endforeach
@endsection
