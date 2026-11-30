@extends('layouts.site')
@section('title', 'Allergens')
@section('content')
<h1>Allergens to avoid</h1>
<p class="muted">Tick anything the kitchen should keep off your plates. This is not a medical plan.</p>
<form method="post" action="{{ route('account.allergens.save') }}" class="card" style="max-width:640px">
    @csrf
    @php $ids = auth()->user()->allergies->pluck('id'); @endphp
    @foreach ($allergens as $allergen)
        <label class="choice"><input type="checkbox" name="allergens[]" value="{{ $allergen->id }}" @checked($ids->contains($allergen->id))> {{ $allergen->name }}</label>
    @endforeach
    <button class="btn">Save</button>
</form>
@endsection
