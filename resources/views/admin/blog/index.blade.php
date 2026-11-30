@extends('layouts.admin')
@section('content')
<div class="row" style="justify-content:space-between"><h1>Journal</h1><a class="btn" href="{{ route('admin.blog.create') }}">New post</a></div>
@include('partials.lookup', [
    'action' => route('admin.blog.index'),
    'suggest' => route('admin.suggest', 'posts'),
    'value' => $search,
    'placeholder' => 'Search posts',
    'empty' => 'No posts match that.',
])
@foreach ($posts as $post)
    <p><a href="{{ route('admin.blog.edit', $post) }}">{{ $post->title }}</a> · {{ $post->published_at ? 'Live' : 'Draft' }}</p>
@endforeach
@endsection
