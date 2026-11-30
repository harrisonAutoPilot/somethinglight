@extends('layouts.site')
@section('title', 'Menu')
@section('content')
<h1>Menu</h1>
<p class="lede">Pick a size. Every card updates its calories, protein, and price. Same recipe either way.</p>
@include('partials.lookup', [
    'action' => route('menu.index'),
    'suggest' => route('menu.suggest'),
    'value' => $search,
    'placeholder' => 'Search plates',
    'empty' => 'No plates match that.',
    'hidden' => ['goal' => $goal, 'category' => $category, 'type' => $type],
])
<div class="filters">
    @foreach (\App\Support\Catalog::GOALS as $key => $label)
        <a class="chip {{ $goal === $key ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['goal' => $key]) }}">{{ $label }}</a>
    @endforeach
</div>
<div class="filters">
    <a class="chip {{ $category === '' ? 'on' : '' }}" href="{{ route('menu.index', ['goal' => $goal]) }}">All</a>
    @foreach (\App\Support\Catalog::CATEGORIES as $key => $label)
        <a class="chip {{ $category === $key ? 'on' : '' }}" href="{{ route('menu.index', ['goal' => $goal, 'category' => $key]) }}">{{ $label }}</a>
    @endforeach
</div>
<div class="filters">
    @foreach (\App\Support\Catalog::MEAL_TYPES as $key => $label)
        <a class="chip {{ $type === $key ? 'on' : '' }}" href="{{ route('menu.index', ['goal' => $goal, 'type' => $key, 'category' => $category, 'q' => $search]) }}">{{ $label }}</a>
    @endforeach
</div>
@forelse ($meals as $mealType => $group)
    <h2 style="margin-top:2rem">{{ \App\Support\Catalog::MEAL_TYPES[$mealType] ?? $mealType }}</h2>
    <div class="grid-4">
        @foreach ($group as $meal)
            @include('partials.meal-card', ['meal' => $meal, 'goal' => $goal])
        @endforeach
    </div>
@empty
    <p>No plates match that filter.</p>
@endforelse
@endsection
