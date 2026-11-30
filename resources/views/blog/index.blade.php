@extends('layouts.site')
@section('title', 'Journal')
@section('content')
<h1>Journal</h1>
@include('partials.lookup', [
    'action' => route('blog.index'),
    'suggest' => route('blog.suggest'),
    'value' => $search,
    'placeholder' => 'Search the journal',
    'empty' => 'No posts match that.',
    'hidden' => ['category' => $category],
])
<div class="filters">
    <a class="chip {{ $category === '' ? 'on' : '' }}" href="{{ route('blog.index') }}">All</a>
    @foreach ($categories as $item)
        <a class="chip {{ $category === $item ? 'on' : '' }}" href="{{ route('blog.index', ['category' => $item]) }}">{{ $item }}</a>
    @endforeach
</div>
<div class="grid-2">
    @foreach ($posts as $post)
        <a class="card" href="{{ route('blog.show', $post) }}" style="text-decoration:none">
            <span class="badge">{{ $post->category }}</span>
            <h2>{{ $post->title }}</h2>
            <p class="muted">{{ $post->excerpt }}</p>
            <p class="muted">{{ $post->published_at->toFormattedDateString() }} · {{ $post->readingMinutes() }} min</p>
        </a>
    @endforeach
</div>
{{ $posts->links() }}
@endsection
