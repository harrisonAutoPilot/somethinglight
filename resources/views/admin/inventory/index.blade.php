@extends('layouts.admin')
@section('content')
<h1>Inventory</h1>
<p class="muted">Ingredient stock is what a recipe consumes. Prepared portions live on each meal and only move for same-day orders.</p>
@include('partials.lookup', [
    'action' => route('admin.inventory.index'),
    'suggest' => route('admin.suggest', 'inventory'),
    'value' => $search,
    'placeholder' => 'Search ingredients',
    'empty' => 'No ingredients match that.',
])
<form method="post" action="{{ route('admin.inventory.store') }}" class="card grid-4">
    @csrf
    <div class="field"><label>Name</label><input name="name" required></div>
    <div class="field"><label>Unit</label><input name="unit" value="g" required></div>
    <div class="field"><label>Reorder at</label><input name="reorder_point" type="number" step="0.001" value="0" required></div>
    <div class="field"><label>Cost / unit</label><input name="cost_per_unit" type="number" step="0.01" value="0" required></div>
    <div class="field"><label>Opening quantity</label><input name="opening" type="number" step="0.001" value="0"></div>
    <button class="btn">Add ingredient</button>
</form>
@foreach ($ingredients as $ingredient)
    <article id="ingredient-{{ $ingredient->id }}" class="card" style="margin-top:.7rem">
        <strong>{{ $ingredient->name }}</strong>
        <span class="badge {{ $ingredient->isLow() ? 'off' : 'live' }}">{{ $ingredient->on_hand }} {{ $ingredient->unit }}</span>
        <span class="muted">reorder {{ $ingredient->reorder_point }} · ₦{{ $ingredient->cost_per_unit }}/{{ $ingredient->unit }}</span>
        <div class="grid-3" style="margin-top:.6rem">
            <form method="post" action="{{ route('admin.inventory.receive', $ingredient) }}">@csrf
                <label>Receive</label>
                <input name="quantity" type="number" step="0.001" required>
                <input name="note" placeholder="Note">
                <button class="btn small">Add stock</button>
            </form>
            <form method="post" action="{{ route('admin.inventory.adjust', $ingredient) }}">@csrf
                <label>Set count</label>
                <input name="on_hand" type="number" step="0.001" value="{{ $ingredient->on_hand }}" required>
                <input name="note" placeholder="Count note">
                <button class="btn small secondary">Save count</button>
            </form>
            <form method="post" action="{{ route('admin.inventory.waste', $ingredient) }}">@csrf
                <label>Waste</label>
                <input name="quantity" type="number" step="0.001" required>
                <input name="note" placeholder="Why">
                <button class="btn small danger">Record waste</button>
            </form>
        </div>
    </article>
@endforeach
<h2>Movements</h2>
<table>
    <tr><th>When</th><th>Item</th><th>Type</th><th>Change</th><th>After</th><th>Note</th></tr>
    @foreach ($movements as $movement)
        <tr>
            <td>{{ $movement->created_at->format('d M H:i') }}</td>
            <td>{{ $movement->ingredient->name }}</td>
            <td>{{ $movement->type }}</td>
            <td>{{ $movement->quantity }}</td>
            <td>{{ $movement->balance_after }}</td>
            <td>{{ $movement->note }}</td>
        </tr>
    @endforeach
</table>
@endsection
