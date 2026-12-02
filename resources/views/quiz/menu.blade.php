@extends('layouts.site')
@section('title', 'Menu for your target')
@section('content')
<h1>Browse the menu</h1>
<p class="lede">{{ number_format($quiz->calorie_target) }} kcal, shared across breakfast, lunch, and dinner. Each list stays at or under that meal’s share, on the {{ $goalLabel }} size, lightest plate first.</p>
@foreach ($sections as $section)
    <h2 style="margin-top:2rem">{{ $section['label'] }}</h2>
    <p class="muted">Up to {{ number_format($section['kcal']) }} kcal</p>
    @if ($section['meals']->isEmpty())
        <p>No {{ strtolower($section['label']) }} plate is {{ number_format($section['kcal']) }} kcal or under.</p>
    @else
        <div class="grid-4">
            @foreach ($section['meals'] as $meal)
                @include('partials.meal-card', ['meal' => $meal, 'goal' => $goal])
            @endforeach
        </div>
    @endif
@endforeach
<p style="margin-top:1.5rem"><a class="btn secondary" href="{{ route('quiz.show', $quiz) }}">Back to your target</a></p>
@endsection
