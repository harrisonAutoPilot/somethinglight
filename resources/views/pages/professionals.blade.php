@extends('layouts.site')
@section('title', 'For clinics and coaches')
@section('content')
<h1>Refer a client. Skip the content.</h1>
<p class="lede">Doctors, dietitians, trainers, and gyms can share a code. No posts required. Same 10% off for the client, same 10% for you, same Friday payout.</p>
<p class="muted">Something Light is convenient food, not a prescription or a diet written for a diagnosis.</p>
<form method="post" action="{{ route('partners.apply') }}" class="card">
    @csrf
    <input type="hidden" name="partner_type" value="professional">
    <div class="grid-2">
        <div class="field"><label>Name</label><input name="name" required></div>
        <div class="field"><label>Email</label><input type="email" name="email" required></div>
        <div class="field"><label>Password</label><input type="password" name="password" required></div>
        <div class="field"><label>Confirm</label><input type="password" name="password_confirmation" required></div>
        <div class="field"><label>Bank</label><input name="bank_name"></div>
        <div class="field"><label>Account number</label><input name="bank_account"></div>
    </div>
    <button class="btn">Apply as a professional</button>
</form>
@endsection
