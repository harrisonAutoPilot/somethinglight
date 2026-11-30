@extends('layouts.site')
@section('title', 'Order '.$order->number)
@section('content')
<h1>Order {{ $order->number }}</h1>
<p class="lede">Status: {{ $order->status }}. @if($order->payment_reference) Reference {{ $order->payment_reference }}. @endif Delivery {{ optional($order->delivery_date)->toFormattedDateString() }}.</p>
<p>Total @naira($order->total). @if($order->stock_committed) Ingredient stock for these plates has been drawn. @endif</p>
<a class="btn" href="{{ route('account.orders.show', $order) }}">View in your account</a>
@endsection
