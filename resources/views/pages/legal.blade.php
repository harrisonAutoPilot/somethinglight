@extends('layouts.site')
@section('title', $title)
@section('content')
<h1>{{ $title }}</h1>
<p class="lede">{{ $body }}</p>
@endsection
