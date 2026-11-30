@extends('layouts.site')
@section('title', 'Your profile')
@section('content')
<h1>A few details for the kitchen</h1>
<form method="post" action="{{ route('account.onboarding.save') }}" class="card">
    @csrf
    <div class="grid-2">
        <div class="field"><label>Phone</label><input name="phone" value="{{ old('phone') }}"></div>
        <div class="field"><label>Goal tier</label>
            <select name="goal">
                @foreach (\App\Support\Catalog::GOALS as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label>Area</label>
            <select name="location_id">
                <option value="">Choose later</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label>Address</label><input name="address"></div>
    </div>
    <div class="field"><label>Health notes</label><textarea name="health_notes" placeholder="Anything the kitchen should read. This is not a medical plan."></textarea></div>
    <h3>Allergens to avoid</h3>
    @foreach ($allergens as $allergen)
        <label class="choice"><input type="checkbox" name="allergens[]" value="{{ $allergen->id }}"> {{ $allergen->name }}</label>
    @endforeach
    <button class="btn">Save and continue</button>
</form>
@endsection
