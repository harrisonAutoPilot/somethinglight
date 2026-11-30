@extends('layouts.admin')
@section('content')
<h1>People</h1>
@include('partials.lookup', [
    'action' => route('admin.users.index'),
    'suggest' => route('admin.suggest', 'people'),
    'value' => $search,
    'placeholder' => 'Search people',
    'empty' => 'No one matches that.',
])
<table>
    @foreach ($users as $user)
        <tr>
            <td><a href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a></td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>{{ $user->location?->name }}</td>
        </tr>
    @endforeach
</table>
{{ $users->links() }}
@endsection
