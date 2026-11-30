@extends('layouts.admin')
@section('content')
<h1>FAQs</h1>
@include('partials.lookup', [
    'action' => route('admin.faqs.index'),
    'suggest' => route('admin.suggest', 'faqs'),
    'value' => $search,
    'placeholder' => 'Search questions',
    'empty' => 'No questions match that.',
])
<form method="post" action="{{ route('admin.faqs.store') }}" class="card">
    @csrf
    <div class="field"><label>Category</label>
        <select name="category">@foreach ($categories as $category)<option>{{ $category }}</option>@endforeach</select>
    </div>
    <div class="field"><label>Question</label><input name="question" required></div>
    <div class="field"><label>Answer</label><textarea name="answer" required></textarea></div>
    <button class="btn small">Publish</button>
</form>
@foreach ($faqs as $faq)
    <article id="faq-{{ $faq->id }}" class="card" style="margin-top:.5rem">
        <strong>{{ $faq->category }}</strong>
        <p>{{ $faq->question }}</p>
        <p class="muted">{{ $faq->answer }}</p>
        <form method="post" action="{{ route('admin.faqs.destroy', $faq) }}">@csrf @method('DELETE')<button class="btn small danger">Remove</button></form>
    </article>
@endforeach
@endsection
