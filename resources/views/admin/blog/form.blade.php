@extends('layouts.admin')
@section('content')
<h1>{{ $post->exists ? 'Edit post' : 'New post' }}</h1>
<form method="post" action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}" class="card">
    @csrf
    @if ($post->exists) @method('PUT') @endif
    <div class="field"><label>Title</label><input name="title" value="{{ $post->title }}" required></div>
    <div class="field"><label>Category</label><input name="category" value="{{ $post->category }}" required></div>
    <div class="field"><label>Excerpt</label><textarea name="excerpt" required>{{ $post->excerpt }}</textarea></div>
    <div class="field"><label>Body</label><textarea name="body" required style="min-height:240px">{{ $post->body }}</textarea></div>
    <label class="choice"><input type="checkbox" name="featured" value="1" @checked($post->featured)> Featured</label>
    <label class="choice"><input type="checkbox" name="published" value="1" @checked($post->published_at)> Published</label>
    <button class="btn">Save</button>
</form>
@endsection
