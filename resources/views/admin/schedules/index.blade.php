@extends('layouts.admin')
@section('content')
<div class="row" style="justify-content:space-between"><h1>Schedules</h1><a class="btn" href="{{ route('admin.schedules.create') }}">New schedule</a></div>
@include('partials.lookup', [
    'action' => route('admin.schedules.index'),
    'suggest' => route('admin.suggest', 'schedules'),
    'value' => $search,
    'placeholder' => 'Search schedules and packs',
    'empty' => 'No schedules match that.',
])
<table>
    @foreach ($schedules as $schedule)
        <tr>
            <td>{{ $schedule->name }}</td>
            <td>{{ $schedule->is_public ? 'Public pack' : 'Private' }}</td>
            <td>{{ $schedule->goal }}</td>
            <td>{{ $schedule->days_count }} days</td>
            <td><a href="{{ route('admin.schedules.edit', $schedule) }}">Edit</a></td>
        </tr>
    @endforeach
</table>
@endsection
