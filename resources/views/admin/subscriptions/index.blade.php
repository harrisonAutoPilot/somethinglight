@extends('layouts.admin')
@section('content')
<h1>Subscriptions</h1>
@include('partials.lookup', [
    'action' => route('admin.subscriptions.index'),
    'suggest' => route('admin.suggest', 'subscriptions'),
    'value' => $search,
    'placeholder' => 'Search by customer or plan',
    'empty' => 'No subscriptions match that.',
])
<table>
    @foreach ($subscriptions as $subscription)
        <tr>
            <td>{{ $subscription->user->name }}</td>
            <td>{{ $subscription->plan->name ?? 'Custom week' }}</td>
            <td>{{ $subscription->status }}</td>
            <td>{{ $subscription->goal }}</td>
            <td>{{ $subscription->starts_on->toDateString() }} – {{ $subscription->ends_on->toDateString() }}</td>
        </tr>
    @endforeach
</table>
{{ $subscriptions->links() }}
@endsection
