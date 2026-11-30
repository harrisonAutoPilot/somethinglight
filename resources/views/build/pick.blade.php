@extends('layouts.site')
@section('title', 'Choose '.ucfirst($type))
@section('content')
<h1>{{ ucfirst($day) }} · {{ \App\Support\Catalog::MEAL_TYPES[$type] }}</h1>
<div class="grid-2">
    @foreach ($meals as $meal)
        <form method="post" action="{{ route('build.set', [$day, $type]) }}" class="card">
            @csrf
            <input type="hidden" name="meal_id" value="{{ $meal->id }}">
            <strong>{{ $meal->name }}</strong>
            <p class="muted">@naira($meal->priceFor($goal)) · {{ $meal->nutritionFor($goal)['kcal'] }} kcal · {{ $meal->nutritionFor($goal)['protein'] }}g protein</p>
            <button class="btn small">Use this plate</button>
        </form>
    @endforeach
</div>
@endsection
