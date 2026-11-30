@extends('layouts.site')
@section('title', 'Your plan')
@section('content')
<h1>Your plan</h1>
@if (!$subscription)
    <p>You do not have a plan to pause. <a href="{{ route('plans.index') }}">Choose one</a>.</p>
@else
    <article class="card">
        <p>{{ $subscription->plan->name ?? 'Custom week' }} · {{ $subscription->status }}</p>
        <p>{{ $subscription->starts_on->toFormattedDateString() }} to {{ $subscription->ends_on->toFormattedDateString() }}</p>
        @if ($subscription->status === 'active')
            <form method="post" action="{{ route('account.plan.pause') }}">
                @csrf
                <div class="field"><label>Resume on</label><input type="date" name="resumes_on" required></div>
                <div class="field"><label>Reason</label><input name="pause_reason" required placeholder="Travel, reset, something else"></div>
                <button class="btn">Pause</button>
            </form>
        @else
            <form method="post" action="{{ route('account.plan.resume') }}">@csrf<button class="btn leaf">Resume now</button></form>
        @endif
    </article>
@endif
@endsection
