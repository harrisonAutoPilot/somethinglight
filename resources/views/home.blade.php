@extends('layouts.site')

@section('content')
<section class="hero">
    <div>
        <p class="badge">Abuja · cut, maintain, bulk</p>
        <h1>Eat for the day you meant to have.</h1>
        <p class="lede">Chef-made plates, portioned to a calorie target. Take the quiz, start from a pack, or build the week yourself. Weekend food leaves on Friday.</p>
        <div class="row" style="margin-top:1.2rem">
            <a class="btn leaf" href="{{ route('quiz.create') }}">Find your calories</a>
            <a class="btn secondary" href="{{ route('menu.index') }}">Browse the menu</a>
        </div>
    </div>
    <div class="hero-card">
        <div>
            <div class="badge hero-kicker">Three sizes, one recipe</div>
            <h2>The plate changes. The dish does not.</h2>
        </div>
        <p>Cut is the smaller serving. Maintain holds steady. Bulk is the larger plate for training weeks. Price and macros follow the size.</p>
    </div>
</section>

<section class="section">
    <h2>How a week starts</h2>
    <div class="grid-3" style="margin-top:1rem">
        <article class="card"><h3>1. Quiz</h3><p class="muted">Weight, height, age, and how you move. We estimate a daily calorie target and point at a plan.</p></article>
        <article class="card"><h3>2. Plates</h3><p class="muted">Use a pack we already filled, or pick breakfast, lunch, dinner, and snacks day by day.</p></article>
        <article class="card"><h3>3. Door</h3><p class="muted">Delivery by area, or pickup. Pause before 10:00 PM the night before if the week changes.</p></article>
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
        <article class="card"><h3>A number, not a guess</h3><p class="muted">You want fat loss or muscle, and you are tired of hoping the portion was right.</p></article>
        <article class="card"><h3>A condition to respect</h3><p class="muted">Diabetes-friendly and heart-friendly tags are filters, not a prescription. Allergens are listed on every plate.</p></article>
        <article class="card"><h3>A desk and a deadline</h3><p class="muted">Same-day when the kitchen has portions ready. Preorder when it does not.</p></article>
        <article class="card"><h3>Just a calmer week</h3><p class="muted">No goal required. Maintain is a complete way to eat.</p></article>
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
@endsection
