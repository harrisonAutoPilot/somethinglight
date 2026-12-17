@extends('layouts.site')
@section('title', 'Your target')
@section('content')
<style>
@include('quiz.report-css')
</style>
@include('quiz.report')
<div class="row" style="margin-top:1.1rem">
    <a class="btn leaf" href="{{ route('quiz.pdf', $quiz) }}">Download PDF</a>
    <a class="btn secondary" href="{{ route('menu.index', ['goal' => $quiz->recommended_goal]) }}">Browse the menu on {{ $goal }}</a>
    @if ($quiz->plan)
        @auth
            <form method="post" action="{{ route('checkout.start') }}">
                @csrf
                <input type="hidden" name="source" value="plan">
                <input type="hidden" name="plan_id" value="{{ $quiz->plan->id }}">
                <input type="hidden" name="goal" value="{{ $quiz->recommended_goal }}">
                <input type="hidden" name="duration" value="week">
                <button class="btn">Subscribe for a week · @naira($quiz->plan->priceFor($quiz->recommended_goal, 'week'))</button>
            </form>
        @else
            <a class="btn" href="{{ route('register') }}">Create an account to subscribe</a>
        @endauth
    @endif
</div>
@endsection
