@extends('layouts.site')
@section('title', 'Blacklist')
@section('content')
<h1>Plates to never assign</h1>
<p class="muted">A hard stop for future weeks. It does not change an order already paid.</p>
<form method="post">
    @csrf
    <div class="grid-2">
        @foreach ($meals as $meal)
            <label class="choice"><input type="checkbox" name="meals[]" value="{{ $meal->id }}" @checked($blocked->contains($meal->id))> {{ $meal->name }}</label>
        @endforeach
    </div>
    <button class="btn">Save blacklist</button>
</form>
@endsection
