@extends('layouts.site')
@section('title', $post->title)
@section('content')
<p><a href="{{ route('blog.index') }}">Journal</a></p>
<p class="badge">{{ $post->category }}</p>
<h1>{{ $post->title }}</h1>
<p class="muted">{{ $post->author?->name }} · {{ $post->published_at->toFormattedDateString() }} · {{ $post->readingMinutes() }} min</p>
<div style="white-space:pre-wrap;max-width:42rem">{{ $post->body }}</div>
@endsection
