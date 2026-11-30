@extends('layouts.site')
@section('title', 'Checkout')
@section('content')
<h1>Checkout</h1>
<div class="split">
    <form method="post" action="{{ route('checkout.store') }}" class="card">
        @csrf
        <label class="choice"><input type="radio" name="fulfillment" value="delivery" checked> Delivery</label>
        <label class="choice"><input type="radio" name="fulfillment" value="pickup"> Pickup · no fee</label>
        <div class="field"><label>Area</label>
            <select name="location_id">
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" @selected(auth()->user()->location_id == $location->id)>{{ $location->name }} · @naira($location->delivery_price)</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label>Address</label><input name="address" value="{{ old('address', auth()->user()->address) }}"></div>
        <div class="field"><label>Notes for the rider</label><textarea name="delivery_notes">{{ old('delivery_notes') }}</textarea></div>
        <div class="field"><label>Discount or partner code</label><input name="discount_code" value="{{ old('discount_code', $code) }}"></div>
        <label class="choice"><input type="radio" name="payment_method" value="card" checked> Card (demo — marks the order paid)</label>
        <label class="choice"><input type="radio" name="payment_method" value="delivery"> Pay on delivery</label>
        {{-- @if (in_array($draft['source'], ['plan','pack','week']))
            <label class="choice"><input type="checkbox" name="include_snacks" value="1"> Include a snack slot when the kitchen can</label>
        @endif --}}
        <button class="btn leaf">Place order · @naira($quote['total'])</button>
    </form>
    <aside class="card">
        <p class="muted">Delivery day {{ $quote['delivery_date']->toFormattedDateString() }} @if($quote['same_day']) · same day @endif</p>
        @foreach ($quote['lines'] as $line)
            <p>{{ $line['qty'] }} × {{ $line['name'] }} @if($line['day']) <span class="muted">{{ $line['day'] }}</span> @endif<br>@naira($line['unit_price'] * $line['qty'])</p>
        @endforeach
        <p>Meals @naira($quote['subtotal'])</p>
        <p>Delivery @naira($quote['delivery_fee'])</p>
        <p>Discount @naira($quote['discount'])</p>
        <h2>@naira($quote['total'])</h2>
    </aside>
</div>
@endsection
