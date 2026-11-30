@extends('layouts.admin')
@section('content')
<h1>Allergens</h1>
@include('partials.lookup', [
    'action' => route('admin.allergens.index'),
    'suggest' => route('admin.suggest', 'allergens'),
    'value' => $search,
    'placeholder' => 'Search allergens',
    'empty' => 'No allergens match that.',
])
<form method="post" class="card" action="{{ route('admin.allergens.store') }}">
    @csrf
    <div class="field"><label>Name</label><input name="name" required></div>
    <div class="field"><label>Note</label><input name="description"></div>
    <button class="btn small">Add</button>
</form>
<ul>
    @foreach ($allergens as $allergen)
        <li id="allergen-{{ $allergen->id }}"><strong>{{ $allergen->name }}</strong> — {{ $allergen->description }}</li>
    @endforeach
</ul>
@endsection
