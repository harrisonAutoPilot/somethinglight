@extends('layouts.site')

@section('content')
<section class="hero">
    <div>
        <p class="badge">Abuja · you eat, we count</p>
        <h1>Eat right. Feel light.</h1>
        <p class="lede">Wholesome Nigerian food for the week, plated so the number is already done. Take the quiz, start from a pack, or build the days yourself. Weekend food leaves on Friday.</p>
        <div class="row" style="margin-top:1.2rem">
            <a class="btn" href="{{ route('quiz.create') }}">Count it for me</a>
            <a class="btn secondary" href="{{ route('menu.index') }}">See the menu</a>
        </div>
    </div>
    <div class="hero-card">
        <div>
            <div class="badge hero-kicker">No guilt here</div>
            <h2>Two sizes, one recipe.</h2>
        </div>
        <p>Something Light is the smaller plate. Something Just Right is the steady one. Same dish. Price and macros follow the size you pick.</p>
    </div>
</section>

<section class="section">
    <h2>How a week starts</h2>
    <div class="grid-3" style="margin-top:1rem">
        <article class="card"><h3>1. Quiz</h3><p class="muted">Weight, height, age, and how you move. We count a daily target and point at a plan. You eat.</p></article>
        <article class="card"><h3>2. Plates</h3><p class="muted">Start from a pack we already filled, or pick breakfast, lunch, and dinner day by day.</p></article>
        <article class="card"><h3>3. Door</h3><p class="muted">Delivery across Abuja, or pickup. Pause before 10:00 PM the night before if the week changes.</p></article>
    </div>
</section>

<section class="section">
    <div class="row" style="justify-content:space-between">
        <h2>Packs</h2>
        <a href="{{ route('packs.index') }}">All packs</a>
    </div>
    <div class="grid-2" style="margin-top:1rem">
        @forelse ($packs as $pack)
            <a class="card" href="{{ route('packs.show', $pack) }}" style="text-decoration:none">
                <span class="badge">{{ \App\Support\Catalog::GOALS[$pack->goal] ?? $pack->goal }}</span>
                <h3>{{ $pack->name }}</h3>
                <p class="muted">{{ $pack->description }}</p>
            </a>
        @empty
            <p>Packs will show here once the office publishes a schedule.</p>
        @endforelse
    </div>
</section>

<section class="section">
    <div class="row" style="justify-content:space-between">
        <h2>From the pass</h2>
        <a href="{{ route('menu.index') }}">Full menu</a>
    </div>
    <div class="grid-4" style="margin-top:1rem">
        @foreach ($meals as $meal)
            @include('partials.meal-card', ['meal' => $meal, 'goal' => 'cut'])
        @endforeach
    </div>
</section>

<section class="section">
    <h2>Who it is for</h2>
    <div class="grid-2" style="margin-top:1rem">
        <article class="card"><h3>A number, already counted</h3><p class="muted">You want the portion to match the day. The kitchen does that counting, then you just eat.</p></article>
        <article class="card"><h3>A plate that fits</h3><p class="muted">Diabetes-friendly and heart-friendly tags are filters, not a prescription. Allergens are listed on every plate.</p></article>
        <article class="card"><h3>A desk and a deadline</h3><p class="muted">Same-day when the kitchen has portions ready. Preorder when it does not.</p></article>
        <article class="card"><h3>Just a good week</h3><p class="muted">No goal required. The steady plate is a complete way to eat.</p></article>
    </div>
</section>

@if ($faqs->isNotEmpty())
<section class="section">
    <h2>Before you order</h2>
    @foreach ($faqs as $faq)
        <details class="card" style="margin-top:.6rem">
            <summary>{{ $faq->question }}</summary>
            <p>{{ $faq->answer }}</p>
        </details>
    @endforeach
    <p><a href="{{ route('faq') }}">All questions</a></p>
</section>
@endif

@auth
    @if (! auth()->user()->allergens_prompted_at)
        <aside class="card allergen-prompt" role="dialog" aria-labelledby="allergen-prompt-title">
            <h2 id="allergen-prompt-title">Any allergens to avoid?</h2>
            <p class="muted">Tell the kitchen and those plates stay off your week. This is not a medical plan.</p>
            <div class="row">
                <a class="btn small" href="{{ route('account.allergens') }}">Yes</a>
                <form method="post" action="{{ route('account.allergens.skip') }}">
                    @csrf
                    <button class="btn small secondary" type="submit">No</button>
                </form>
            </div>
        </aside>
    @endif
@endauth
@endsection
