@extends('layouts.admin')
@section('content')
<h1>Discounts</h1>
@include('partials.lookup', [
    'action' => route('admin.discounts.index'),
    'suggest' => route('admin.suggest', 'discounts'),
    'value' => $search,
    'placeholder' => 'Search codes',
    'empty' => 'No codes match that.',
])
<form method="post" action="{{ route('admin.discounts.store') }}" class="card grid-3">
    @csrf
    <div class="field"><label>Code</label><input name="code" required></div>
    <div class="field"><label>Type</label><select name="type"><option value="percent">Percent</option><option value="fixed">Fixed naira</option></select></div>
    <div class="field"><label>Value</label><input name="value" type="number" step="0.01" required></div>
    <div class="field"><label>Use limit</label><input name="usage_limit" type="number"></div>
    <button class="btn small">Create</button>
</form>
<table>
    @foreach ($discounts as $discount)
        <tr>
            <td>{{ $discount->code }}</td>
            <td>{{ $discount->type }} {{ $discount->value }}</td>
            <td>{{ $discount->partner?->name }}</td>
            <td>{{ $discount->used_count }}{{ $discount->usage_limit ? ' / '.$discount->usage_limit : '' }}</td>
            <td>
                <form method="post" action="{{ route('admin.discounts.toggle', $discount) }}">@csrf<button class="btn small secondary">{{ $discount->active ? 'Disable' : 'Enable' }}</button></form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
