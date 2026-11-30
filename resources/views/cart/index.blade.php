@extends('layouts.site')
@section('title', 'Cart')
@section('content')
<h1>Cart</h1>
@if ($lines === [])
    <article class="card empty-state">
        <img src="{{ asset('images/empty-cart.jpg') }}" alt="An empty basket and a folded napkin.">
        <h2>Nothing in the cart yet</h2>
        <p class="muted">Pick a plate and it will wait here.</p>
        <a class="btn" href="{{ route('menu.index') }}">See the menu</a>
    </article>
@else
<form method="post" action="{{ route('cart.goal') }}" class="row">
    @csrf
    @foreach (\App\Support\Catalog::GOALS as $key => $label)
        <button class="chip {{ $goal === $key ? 'on' : '' }}" name="goal" value="{{ $key }}">{{ $label }}</button>
    @endforeach
</form>
    @php $sum = 0; @endphp
    @foreach ($lines as $line)
        @php $sum += $line['line_total']; @endphp
        <article class="card" style="margin-top:.6rem">
            <strong>{{ $line['meal']->name }}</strong>
            @if ($line['same_day']) <span class="badge live">Same day</span> @endif
            <p>@naira($line['unit_price']) each</p>
            <form method="post" action="{{ route('cart.update', $line['key']) }}" class="row">
                @csrf
                <input style="width:90px" type="number" name="qty" min="0" value="{{ $line['qty'] }}">
                <button class="btn small">Update</button>
            </form>
        </article>
    @endforeach
    <h2 style="margin-top:1rem">@naira($sum)</h2>
    @auth
        <form method="post" action="{{ route('checkout.start') }}">
            @csrf
            <input type="hidden" name="source" value="cart">
            <input type="hidden" name="goal" value="{{ $goal }}">
            <button class="btn leaf">Checkout</button>
        </form>
    @else
        <a class="btn" href="{{ route('login') }}">Sign in to checkout</a>
    @endauth
@endif
@endsection
