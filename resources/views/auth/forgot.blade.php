@extends('layouts.site')
@section('title', 'Reset password')
@section('content')
<form method="post" action="{{ route('password.email') }}" class="card" style="max-width:480px">
    @csrf
    <h1>Reset password</h1>
    <div class="field"><label>Email</label><input type="email" name="email" required></div>
    <button class="btn">Send reset link</button>
</form>
@endsection
