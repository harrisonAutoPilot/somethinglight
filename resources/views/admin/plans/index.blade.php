@extends('layouts.admin')
@section('content')
<h1>Plans</h1>
@include('partials.lookup', [
    'action' => route('admin.plans.index'),
    'suggest' => route('admin.suggest', 'plans'),
    'value' => $search,
    'placeholder' => 'Search plans',
    'empty' => 'No plans match that.',
])
@foreach ($plans as $plan)
    <form id="plan-{{ $plan->id }}" method="post" action="{{ route('admin.plans.update', $plan) }}" class="card" style="margin-bottom:1rem">
        @csrf @method('PUT')
        <h2>{{ $plan->name }} · {{ $plan->scopeLabel() }}</h2>
        <label class="choice"><input type="checkbox" name="active" value="1" @checked($plan->active)> On sale</label>
        <div class="field"><label>Description</label><textarea name="description">{{ $plan->description }}</textarea></div>
        @foreach (\App\Support\Catalog::GOALS as $goal => $label)
            <div class="grid-2">
                <div class="field"><label>{{ $label }} week</label><input name="prices[{{ $goal }}][week]" value="{{ $plan->prices[$goal]['week'] }}"></div>
                <div class="field"><label>{{ $label }} month</label><input name="prices[{{ $goal }}][month]" value="{{ $plan->prices[$goal]['month'] }}"></div>
            </div>
        @endforeach
        <button class="btn small">Save</button>
    </form>
@endforeach
@endsection
