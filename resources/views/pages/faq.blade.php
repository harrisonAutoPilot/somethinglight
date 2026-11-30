@extends('layouts.site')
@section('title', 'FAQs')
@section('content')
<h1>Questions</h1>
@include('partials.lookup', [
    'action' => route('faq'),
    'suggest' => route('faq.suggest'),
    'value' => $search,
    'placeholder' => 'Search questions',
    'empty' => 'No questions match that.',
])
@foreach ($faqs as $category => $items)
    <h2>{{ $category }}</h2>
    @foreach ($items as $faq)
        <details id="faq-{{ $faq->id }}" class="card" style="margin-bottom:.5rem"><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
    @endforeach
@endforeach
@endsection
