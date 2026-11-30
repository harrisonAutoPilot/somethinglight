@extends('layouts.admin')
@section('content')
<h1>Partners</h1>
@include('partials.lookup', [
    'action' => route('admin.partners.index'),
    'suggest' => route('admin.suggest', 'partners'),
    'value' => $search,
    'placeholder' => 'Search partners or codes',
    'empty' => 'No partners match that.',
])
<form method="post" action="{{ route('admin.partners.release') }}" class="row">@csrf<button class="btn small">Release matured earnings</button></form>
<form method="post" action="{{ route('admin.partners.payout') }}" class="row">@csrf<button class="btn small gold">Run Friday payout</button></form>
<table>
    @foreach ($partners as $partner)
        <tr>
            <td>{{ $partner->name }}</td>
            <td>{{ $partner->partner_type }}</td>
            <td>{{ $partner->partner_status }}</td>
            <td>{{ $partner->referral_code }}</td>
            <td>
                @if ($partner->partner_status !== 'approved')
                    <form method="post" action="{{ route('admin.partners.approve', $partner) }}">@csrf<button class="btn small">Approve</button></form>
                @endif
                @if ($partner->partner_status === 'pending')
                    <form method="post" action="{{ route('admin.partners.reject', $partner) }}">@csrf<button class="btn small danger">Reject</button></form>
                @endif
            </td>
        </tr>
    @endforeach
</table>
<h2>Earnings</h2>
@foreach ($earnings as $earning)
    <p>{{ $earning->partner->name }} · @naira($earning->amount) · {{ $earning->status }} · available {{ optional($earning->available_on)->toDateString() }}</p>
@endforeach
@endsection
