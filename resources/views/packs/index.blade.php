@extends('layouts.site')
@section('title', 'Packs')
@section('content')
<h1>Packs</h1>
<p class="lede">A week someone else already argued about. Load it, swap a plate, then pay.</p>
@include('partials.lookup', [
    'action' => route('packs.index'),
    'suggest' => route('packs.suggest'),
    'value' => $search,
    'placeholder' => 'Search packs',
    'empty' => 'No packs match that.',
])
<div class="grid-2">
    @foreach ($packs as $pack)
        <a class="card" href="{{ route('packs.show', $pack) }}" style="text-decoration:none">
            <span class="badge">{{ \App\Support\Catalog::GOALS[$pack->goal] ?? $pack->goal }} · {{ $pack->days->count() }} days</span>
            <h2>{{ $pack->name }}</h2>
            <p class="muted">{{ $pack->description }}</p>
        </a>
    @endforeach
</div>
@endsection
