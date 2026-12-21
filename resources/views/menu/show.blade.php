@extends('layouts.site')
@section('title', $meal->name)
@section('body-class', 'tone-'.$goal)
@section('content')
<p><a href="{{ route('menu.index', ['goal' => $goal]) }}">Back to menu</a></p>
<div class="split">
    <div>
        @if ($meal->imageUrl())
            <img class="meal-hero-photo" src="{{ $meal->imageUrl() }}" alt="{{ $meal->name }}">
        @else
            <div class="plate {{ $meal->tone() }}" style="height:220px;border-radius:24px">{{ $meal->typeLabel() }}</div>
        @endif
        <h1 style="margin-top:1rem">{{ $meal->name }}</h1>
        <p>{{ $meal->description }}</p>
        @if ($meal->why_special)
            <h3>Why this plate</h3>
            <p>{{ $meal->why_special }}</p>
        @endif
        @if ($meal->storage_instructions)
            <h3>From fridge to fork</h3>
            <p>{{ $meal->storage_instructions }}</p>
        @endif
        @if ($meal->allergens->isNotEmpty())
            <p class="muted">Allergens: {{ $meal->allergens->pluck('name')->join(', ') }}</p>
        @endif
        @if ($meal->ingredients->isNotEmpty())
            <article class="card ingredient-card">
                <h3>In this plate</h3>
                <p class="muted">Amounts for {{ \App\Support\Catalog::GOALS[$goal] ?? $goal }}.</p>
                <ul class="ingredients">
                    @foreach ($meal->ingredients as $ingredient)
                        @php
                            $amount = (float) $ingredient->pivot->quantity * \App\Support\Catalog::portion($goal);
                            $shown = rtrim(rtrim(number_format($amount, $amount >= 10 ? 0 : 1), '0'), '.');
                        @endphp
                        <li>
                            <span>{{ $ingredient->name }}</span>
                            <span class="muted">{{ $shown }} {{ $ingredient->unit }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>
        @endif
    </div>
    <aside class="card meal-order">
        <div class="filters">
            @foreach (\App\Support\Catalog::GOALS as $key => $label)
                <a class="chip goal-{{ $key }} {{ $goal === $key ? 'on' : '' }}" href="{{ route('menu.show', ['meal' => $meal, 'goal' => $key]) }}">{{ $label }}</a>
            @endforeach
        </div>
        <p class="stat">@naira($meal->priceFor($goal))</p>
        @php $n = $meal->nutritionFor($goal); @endphp
        <div class="macros">
            <span>{{ $n['kcal'] }} kcal</span>
            <span>{{ $n['protein'] }}g protein</span>
            <span>{{ $n['carb'] }}g carbs</span>
            <span>{{ $n['fat'] }}g fat</span>
            <span>{{ $n['fiber'] }}g fibre</span>
        </div>
        @auth
            <form method="post" action="{{ route('menu.add', $meal) }}" style="margin-top:1rem">
                @csrf
                <input type="hidden" name="goal" value="{{ $goal }}">
                <input type="hidden" name="same_day" value="0">
                <button class="btn" style="width:100%">Preorder</button>
            </form>
            @if ($meal->sameDayAvailable())
                <form method="post" action="{{ route('menu.add', $meal) }}" style="margin-top:.5rem">
                    @csrf
                    <input type="hidden" name="goal" value="{{ $goal }}">
                    <input type="hidden" name="same_day" value="1">
                    <button class="btn leaf" style="width:100%">Order for today · {{ $meal->prepared_qty }} ready</button>
                </form>
            @endif
        @else
            <p><a class="btn" href="{{ route('login') }}">Sign in to order</a></p>
        @endauth
    </aside>
</div>
@if ($related->isNotEmpty())
    <h2 style="margin-top:2rem">Also in {{ strtolower($meal->typeLabel()) }}</h2>
    <div class="grid-4">
        @foreach ($related as $item)
            @include('partials.meal-card', ['meal' => $item, 'goal' => $goal])
        @endforeach
    </div>
@endif
@endsection
