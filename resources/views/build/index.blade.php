@extends('layouts.site')
@section('title', 'Build a week')
@section('content')
<h1>Build a week</h1>
<p class="muted">Saturday and Sunday plates are packed into Friday’s delivery.</p>
<form method="post" action="{{ route('build.goal') }}" class="row">
    @csrf
    @foreach (\App\Support\Catalog::GOALS as $key => $label)
        <button class="chip {{ $state['goal'] === $key ? 'on' : '' }}" name="goal" value="{{ $key }}">{{ $label }}</button>
    @endforeach
</form>
@php
    $totals = ['kcal'=>0,'protein'=>0,'carb'=>0,'fat'=>0,'fiber'=>0,'price'=>0];
@endphp
<div class="week" style="margin-top:1rem">
    @foreach (\App\Support\Catalog::DAYS as $day)
        @php $on = $state['days'][$day] ?? false; @endphp
        <article class="card" style="{{ $on ? '' : 'opacity:.55' }}">
            <div class="day-head">
                <h3>{{ ucfirst($day) }} @if(in_array($day, ['saturday','sunday'])) <span class="badge">Friday drop</span> @endif</h3>
                <form method="post" action="{{ route('build.toggle', $day) }}">@csrf<button class="btn small secondary">{{ $on ? 'Skip day' : 'Include day' }}</button></form>
            </div>
            @foreach (['breakfast','lunch','dinner' /* ,'snack' */] as $type)
                @php $id = $state['slots'][$day][$type] ?? null; $meal = $id ? $meals->get($id) : null; @endphp
                <div class="row" style="justify-content:space-between;margin:.4rem 0">
                    <div>
                        <span class="muted">{{ \App\Support\Catalog::MEAL_TYPES[$type] }}</span><br>
                        @if ($meal && $on)
                            @php $n = $meal->nutritionFor($state['goal']); $totals['kcal']+=$n['kcal']; $totals['protein']+=$n['protein']; $totals['carb']+=$n['carb']; $totals['fat']+=$n['fat']; $totals['fiber']+=$n['fiber']; $totals['price']+=$meal->priceFor($state['goal']); @endphp
                            <strong>{{ $meal->name }}</strong> · @naira($meal->priceFor($state['goal']))
                        @else
                            <span>Empty</span>
                        @endif
                    </div>
                    <a class="btn small" href="{{ route('build.pick', [$day, $type]) }}">Choose</a>
                </div>
            @endforeach
            <form method="post" action="{{ route('build.clear', $day) }}">@csrf<button class="btn small secondary">Clear day</button></form>
        </article>
    @endforeach
</div>
<aside class="card" style="margin-top:1rem">
    <h2>@naira($totals['price'])</h2>
    <div class="macros">
        <span>{{ round($totals['kcal']) }} kcal</span>
        <span>{{ round($totals['protein']) }}g protein</span>
        <span>{{ round($totals['carb']) }}g carbs</span>
        <span>{{ round($totals['fat']) }}g fat</span>
        <span>{{ round($totals['fiber']) }}g fibre</span>
    </div>
    @auth
        <form method="post" action="{{ route('checkout.start') }}" style="margin-top:1rem">
            @csrf
            <input type="hidden" name="source" value="week">
            <input type="hidden" name="goal" value="{{ $state['goal'] }}">
            <button class="btn leaf">Checkout this week</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Sign in to check out</a></p>
    @endauth
</aside>
@endsection
