@extends('layouts.admin')
@section('content')
<h1>{{ $order->number }}</h1>
<p>{{ $order->user->name }} · {{ $order->user->email }} · {{ $order->fulfillment }} · {{ $order->location?->name }}</p>
<p>{{ $order->address }}</p>
@foreach ($order->items as $item)
    <p>{{ $item->quantity }} × {{ $item->name }} · {{ $item->goal }} · @naira($item->unit_price) @if($item->same_day) same day @endif</p>
@endforeach
<p>Stock {{ $order->stock_committed ? 'committed' : 'not yet drawn' }}.</p>
<form method="post" action="{{ route('admin.orders.update', $order) }}" class="row">
    @csrf
    <select name="status">
        @foreach (['pending','paid','preparing','out_for_delivery','delivered','cancelled'] as $status)
            <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
        @endforeach
    </select>
    <button class="btn">Update status</button>
</form>
@endsection
