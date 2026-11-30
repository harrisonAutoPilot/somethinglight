@extends('layouts.site')
@section('title', 'Profile')
@section('content')
<h1>Profile</h1>
<form method="post" class="card">
    @csrf
    <div class="field"><label>Name</label><input name="name" value="{{ auth()->user()->name }}" required></div>
    <div class="field"><label>Phone</label><input name="phone" value="{{ auth()->user()->phone }}"></div>
    <div class="field"><label>Goal</label>
        <select name="goal">
            @foreach (\App\Support\Catalog::GOALS as $key => $label)
                <option value="{{ $key }}" @selected(auth()->user()->goal === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="field"><label>Area</label>
        <select name="location_id">
            @foreach ($locations as $location)
                <option value="{{ $location->id }}" @selected(auth()->user()->location_id == $location->id)>{{ $location->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="field"><label>Address</label><input name="address" value="{{ auth()->user()->address }}"></div>
    <div class="field"><label>Health notes</label><textarea name="health_notes">{{ auth()->user()->health_notes }}</textarea></div>
    <h3>Allergens</h3>
    @php $ids = auth()->user()->allergies->pluck('id'); @endphp
    @foreach ($allergens as $allergen)
        <label class="choice"><input type="checkbox" name="allergens[]" value="{{ $allergen->id }}" @checked($ids->contains($allergen->id))> {{ $allergen->name }}</label>
    @endforeach
    <button class="btn">Save</button>
</form>
@endsection
