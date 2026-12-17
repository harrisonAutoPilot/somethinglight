@extends('layouts.site')
@section('title', 'Menu')
@section('body-class', 'tone-'.$goal)
@section('content')
@php
    $keep = array_filter([
        'goal' => $goal,
        'type' => $type,
        'q' => $search,
        'kcal' => $kcal,
    ], fn ($value) => $value !== null && $value !== '');
@endphp
<h1>Menu</h1>
{{-- <p class="lede">Pick a size. Every card updates its calories, protein, and price. Same recipe either way.</p> --}}
@include('partials.lookup', [
    'action' => route('menu.index'),
    'suggest' => route('menu.suggest'),
    'value' => $search,
    'placeholder' => 'Search plates',
    'empty' => 'No plates match that.',
    'hidden' => ['goal' => $goal, 'category' => $category, 'type' => $type, 'kcal' => $kcal],
])
<div class="filters">
    @foreach (\App\Support\Catalog::GOALS as $key => $label)
        <a class="chip goal-{{ $key }} {{ $goal === $key ? 'on' : '' }}" href="{{ route('menu.index', array_merge($keep, ['goal' => $key, 'category' => $category])) }}">{{ $label }}</a>
    @endforeach
</div>
<div class="menu-layout">
    <aside class="card menu-side">
        <form method="get" action="{{ route('menu.index') }}">
            <input type="hidden" name="goal" value="{{ $goal }}">
            @if ($type !== '') <input type="hidden" name="type" value="{{ $type }}"> @endif
            @if ($category !== '') <input type="hidden" name="category" value="{{ $category }}"> @endif
            @if ($search !== '') <input type="hidden" name="q" value="{{ $search }}"> @endif
            <fieldset class="kcal-choices">
                <legend>Calories</legend>
                <p class="muted">Plates at or under the count you pick.</p>
                <label class="choice">
                    <input type="radio" name="kcal" value="" @checked($kcal === null) onchange="this.form.submit()">
                    Any count
                </label>
                @foreach ($calorieOptions as $option)
                    <label class="choice">
                        <input type="radio" name="kcal" value="{{ $option }}" @checked((int) $kcal === $option) onchange="this.form.submit()">
                        {{ number_format($option) }} kcal
                    </label>
                @endforeach
            </fieldset>
        </form>
    </aside>
    <div>
        <div class="filters">
            <a class="chip {{ $category === '' ? 'on' : '' }}" href="{{ route('menu.index', $keep) }}">All</a>
            @foreach (\App\Support\Catalog::CATEGORIES as $key => $label)
                <a class="chip {{ $category === $key ? 'on' : '' }}" href="{{ route('menu.index', array_merge($keep, ['category' => $key])) }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="filters">
            @foreach (\App\Support\Catalog::MEAL_TYPES as $key => $label)
                <a class="chip {{ $type === $key ? 'on' : '' }}" href="{{ route('menu.index', array_merge($keep, ['category' => $category, 'type' => $key])) }}">{{ $label }}</a>
            @endforeach
        </div>
        @forelse ($meals as $mealType => $group)
            <h2 style="margin-top:1.2rem">{{ \App\Support\Catalog::MEAL_TYPES[$mealType] ?? $mealType }}</h2>
            <div class="menu-plates">
                @foreach ($group as $meal)
                    @include('partials.meal-card', ['meal' => $meal, 'goal' => $goal])
                @endforeach
            </div>
        @empty
            <p>No plates match that filter.</p>
        @endforelse
    </div>
</div>
@endsection
