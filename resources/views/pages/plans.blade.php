@extends('layouts.site')
@section('title', 'Plans')
@section('content')
<h1>Plans</h1>
<p class="lede">Weekday plans skip Saturday and Sunday. Every-day plans include them, and those plates still leave on Friday.</p>
@foreach ($groups as $slug => $plans)
    <h2 style="margin-top:1.5rem">{{ $plans->first()->name }}</h2>
    <p class="muted">{{ $plans->first()->description }} Meals: {{ implode(', ', $plans->first()->meals) }}.</p>
    <div class="grid-2">
        @foreach ($plans as $plan)
            <article class="card">
                <h3>{{ $plan->scopeLabel() }}</h3>
                @foreach ($goals as $goal => $label)
                    <p>{{ $label }} week @naira($plan->priceFor($goal, 'week')) · month @naira($plan->priceFor($goal, 'month'))</p>
                    @auth
                        <form method="post" action="{{ route('checkout.start') }}" class="row">
                            @csrf
                            <input type="hidden" name="source" value="plan">
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <input type="hidden" name="goal" value="{{ $goal }}">
                            <button class="btn small" name="duration" value="week">Week</button>
                            <button class="btn small secondary" name="duration" value="month">Month</button>
                        </form>
                    @endauth
                @endforeach
            </article>
        @endforeach
    </div>
@endforeach
@guest
    <p><a href="{{ route('register') }}">Create an account</a> to subscribe.</p>
@endguest
@endsection
