@extends('layouts.site')
@section('title', 'Creators')
@section('content')
<h1>Create with the kitchen.</h1>
<p class="lede">A long partnership for people who already talk about food. Your audience gets 10% off. You earn 10% of what they pay for meals.</p>
<div class="grid-3">
    <article class="card"><h3>Your code</h3><p class="muted">A link and a 10% code after approval. Attribution lasts 30 days.</p></article>
    <article class="card"><h3>A 7-day hold</h3><p class="muted">Earnings stay pending until a refund window closes, then move to available.</p></article>
    <article class="card"><h3>Friday payout</h3><p class="muted">Available earnings are paid to the bank account on your application.</p></article>
</div>
<h2 style="margin-top:2rem">Apply</h2>
<form method="post" action="{{ route('partners.apply') }}" class="card">
    @csrf
    <input type="hidden" name="partner_type" value="creator">
    <div class="grid-2">
        <div class="field"><label>Name</label><input name="name" required></div>
        <div class="field"><label>Email</label><input type="email" name="email" required></div>
        <div class="field"><label>Password</label><input type="password" name="password" required></div>
        <div class="field"><label>Confirm</label><input type="password" name="password_confirmation" required></div>
        <div class="field"><label>Bank</label><input name="bank_name"></div>
        <div class="field"><label>Account number</label><input name="bank_account"></div>
    </div>
    <button class="btn">Apply as a creator</button>
</form>
@endsection
