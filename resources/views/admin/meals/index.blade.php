@extends('layouts.admin')
@section('content')
<div class="row" style="justify-content:space-between"><h1>Meals</h1><a class="btn" href="{{ route('admin.meals.create') }}">New meal</a></div>
@include('partials.lookup', [
    'action' => route('admin.meals.index'),
    'suggest' => route('admin.suggest', 'meals'),
    'value' => $search,
    'placeholder' => 'Search meals',
    'empty' => 'No meals match that.',
])
<table>
    <tr><th>Name</th><th>Type</th><th>Something Light</th><th>Same day</th><th>Recipe lines</th><th></th></tr>
    @foreach ($meals as $meal)
        <tr>
            <td>{{ $meal->name }}</td>
            <td>{{ $meal->meal_type }}</td>
            <td>@naira($meal->priceFor('cut'))</td>
            <td>{{ $meal->same_day_enabled ? $meal->prepared_qty : '—' }}</td>
            <td>{{ $meal->ingredients_count }}</td>
            <td><a href="{{ route('admin.meals.edit', $meal) }}">Edit</a></td>
        </tr>
    @endforeach
</table>
@endsection
