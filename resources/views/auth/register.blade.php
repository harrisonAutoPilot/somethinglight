@extends('layouts.site')
@section('title', 'Create account')
@section('content')
<form method="post" action="{{ route('register') }}" class="card" style="max-width:520px">
    @csrf
    <h1>Create an account</h1>
    <div class="field"><label>Name</label><input name="name" value="{{ old('name') }}" required></div>
    <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
    <div class="field"><label>Phone</label><input name="phone" value="{{ old('phone') }}" required></div>
    <div class="field"><label>Area</label>
        <select name="location_id" required>
            <option value="">Choose an area</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>{{ $location->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="field"><label>Password</label><input type="password" name="password" required></div>
    <div class="field"><label>Confirm password</label><input type="password" name="password_confirmation" required></div>
    <button class="btn">Create account</button>
</form>
@endsection
