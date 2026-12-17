@extends('layouts.site')

@section('content')
<section class="hero">
    <div>
        <p class="badge">Abuja · we got you!</p>
        <h1>Eat right. Feel light.</h1>
        <p class="lede">We've created a way for you to eat the Naija food you love, without the stress and healthier. Every meal comes with its calories already counted and its macros calculated for you, so all you have to do is enjoy it.</p>
        <div class="row" style="margin-top:1.2rem">
            <a class="btn" href="{{ route('quiz.create') }}">Count it for me</a>
            <a class="btn secondary" href="{{ route('menu.index') }}">See the menu</a>
        </div>
    </div>
    <div class="hero-card">
        <div>
            <div class="badge hero-kicker">No food guilt here</div>
            <h2>One Recipe, Two Tiers.</h2>
        </div>
        <p>We have something for everyone, no matter your health goals. As long as you enjoy familiar Nigerian foods, have no desire to give it up, and want to track your calories, we've got you!</p>
    </div>
</section>

<section class="section">
    <h2>How it works</h2>
    <div class="grid-3" style="margin-top:1rem">
        <article class="card"><h3>1. Calculate your calories </h3><p class="muted">Use this calculator to get your body's calorie needs. Just share your weight, height, age and how active you are, and we'll point you to a meal that fits.</p></article>
        <article class="card"><h3>2. Browse the menu</h3><p class="muted">Browse through our mouth-watering recipes, where we use your calculated calorie count as a guide. We can start from a meal you really love to something new but familiar.</p></article>
        <article class="card"><h3>3. Watch it arrive</h3><p class="muted">Your Something Light can be delivered anywhere across Abuja, or you can pick it up at our stall at the Axis. You can also subscribe for our I Don't Like Stress delivery.</p></article>
    </div>
</section>

<section class="section">
    <div class="row" style="justify-content:space-between">
        <h2>Tiers</h2>
     
        {{-- <a href="{{ route('packs.index') }}">All packs</a> --}}
    </div>
    <p>Grab healthy meals with the calories already calculated for you, sorted in tiers.</p>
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

{{-- <section class="section">
    <div class="row" style="justify-content:space-between">
        <h2>From the pass</h2>
        <a href="{{ route('menu.index') }}">Full menu</a>
    </div>
    <div class="grid-4" style="margin-top:1rem">
        @foreach ($meals as $meal)
            @include('partials.meal-card', ['meal' => $meal, 'goal' => 'cut'])
        @endforeach
    </div>
</section> --}}

<section class="section">
    <h2>Who we are for</h2>
    <div class="grid-2" style="margin-top:1rem">
        <article class="card"><h3>Busy professionals</h3><p class="muted">Our favorite workaholics who need healthy grab and go meals with the calories already counted and the macros already calculated.</p></article>
        <article class="card"><h3>New mums</h3><p class="muted">Yummy mummies who want to get back in shape, and need low calorie nutritious meals with no stress.</p></article>
        <article class="card"><h3>Fitness and wellness enthusiasts</h3><p class="muted">Wellness Enthusiasts who are intentional about what they eat, want well-calculated and honest portions to match their performance goals, and do not want the stress of meal preps.</p></article>
        <article class="card"><h3>Potential converts and newbies</h3><p class="muted">Newbies who want to lose weight, eat healthier, and don't want to eat 'grass'. They want something light, healthy and delicious.</p></article>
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
    {{-- <p><a href="{{ route('faq') }}">All questions</a></p> --}}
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
