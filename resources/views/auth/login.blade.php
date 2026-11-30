@extends('layouts.site')
@section('title', 'Sign in')
@section('content')
<div class="split">
    <form method="post" action="{{ route('login') }}" class="card">
        @csrf
        <h1>Welcome back</h1>
        <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="field"><label>Password</label><input type="password" name="password" required></div>
        <label class="choice"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button class="btn">Sign in</button>
        <p><a href="{{ route('password.request') }}">Forgot password</a> · <a href="{{ route('register') }}">Create an account</a></p>
    </form>
    <aside class="card">
        <h2>Office and kitchen share one login.</h2>
        <p class="muted">Customers land in their account. The office role opens the stock, orders, and menu tools.</p>
    </aside>
</div>
@endsection
