@extends('layouts.site')
@section('title', $order->number)
@section('content')
<h1>{{ $order->number }}</h1>
<p>{{ ucfirst($order->status) }} · {{ $order->fulfillment }} · {{ optional($order->delivery_date)->toFormattedDateString() }}</p>
@foreach ($order->items as $item)
    <p>{{ $item->quantity }} × {{ $item->name }} @if($item->day) ({{ $item->day }}) @endif · @naira($item->unit_price * $item->quantity)</p>
@endforeach
<p>Delivery @naira($order->delivery_fee) · Discount @naira($order->discount_amount)</p>
<h2>@naira($order->total)</h2>
<p class="muted">{{ $order->address }} {{ $order->location?->name }}</p>
@endsection
