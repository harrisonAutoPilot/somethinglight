@extends('layouts.site')
@section('title', $schedule->name)
@section('content')
<p><a href="{{ route('packs.index') }}">All packs</a></p>
<h1>{{ $schedule->name }}</h1>
<p class="lede">{{ $schedule->description }}</p>
<div class="row">
    <form method="post" action="{{ route('packs.use', $schedule) }}">@csrf<button class="btn secondary">Load into the week builder</button></form>
    @auth
        <form method="post" action="{{ route('checkout.start') }}">
            @csrf
            <input type="hidden" name="source" value="pack">
            <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
            <input type="hidden" name="goal" value="{{ $schedule->goal }}">
            <button class="btn leaf">Order this pack</button>
        </form>
    @endauth
</div>
<div class="week" style="margin-top:1.5rem">
    @foreach ($schedule->days as $day)
        <article class="card">
            <h3>{{ ucfirst($day->day) }}</h3>
            @foreach ($day->items as $item)
                @if ($item->meal && isset(\App\Support\Catalog::MEAL_TYPES[$item->meal_type]))
                    <p><strong>{{ \App\Support\Catalog::MEAL_TYPES[$item->meal_type] ?? $item->meal_type }}:</strong>
                        {{ $item->meal->name }} · @naira($item->meal->priceFor($schedule->goal)) · {{ $item->meal->nutritionFor($schedule->goal)['kcal'] }} kcal</p>
                @endif
            @endforeach
        </article>
    @endforeach
</div>
@endsection
