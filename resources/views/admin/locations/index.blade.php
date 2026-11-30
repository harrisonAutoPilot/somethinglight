@extends('layouts.admin')
@section('content')
<h1>Delivery areas</h1>
@include('partials.lookup', [
    'action' => route('admin.locations.index'),
    'suggest' => route('admin.suggest', 'locations'),
    'value' => $search,
    'placeholder' => 'Search areas',
    'empty' => 'No areas match that.',
])
<form method="post" action="{{ route('admin.locations.store') }}" class="row">
    @csrf
    <input name="name" placeholder="Area" required>
    <input name="delivery_price" type="number" placeholder="Fee" required>
    <button class="btn small">Add</button>
</form>
@foreach ($locations as $location)
    <form id="area-{{ $location->id }}" method="post" action="{{ route('admin.locations.update', $location) }}" class="row">
        @csrf @method('PUT')
        <strong style="min-width:160px">{{ $location->name }}</strong>
        <input style="max-width:140px" name="delivery_price" value="{{ $location->delivery_price }}">
        <label><input type="checkbox" name="active" value="1" @checked($location->active)> Active</label>
        <button class="btn small">Save</button>
    </form>
@endforeach
@endsection
