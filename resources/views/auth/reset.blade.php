@extends('layouts.site')
@section('title', 'Choose a password')
@section('content')
<form method="post" action="{{ route('password.update') }}" class="card" style="max-width:480px">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <h1>Choose a new password</h1>
    <div class="field"><label>Email</label><input type="email" name="email" value="{{ $email }}" required></div>
    <div class="field"><label>Password</label><input type="password" name="password" required></div>
    <div class="field"><label>Confirm</label><input type="password" name="password_confirmation" required></div>
    <button class="btn">Save password</button>
</form>
@endsection
