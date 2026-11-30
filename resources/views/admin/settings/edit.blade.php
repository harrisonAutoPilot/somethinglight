@extends('layouts.admin')
@section('content')
<h1>Shop settings</h1>
<form method="post" action="{{ route('admin.settings.update') }}" class="card">
    @csrf @method('PUT')
    <label class="choice"><input type="checkbox" name="same_day_open" value="1" @checked($sameDayOpen)> Same-day pass is open</label>
    <div class="field"><label>Banner</label><textarea name="banner">{{ $banner }}</textarea></div>
    <button class="btn">Save</button>
</form>
@endsection
