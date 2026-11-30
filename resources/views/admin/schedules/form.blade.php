@extends('layouts.admin')
@section('content')
<h1>{{ $schedule->exists ? 'Edit schedule' : 'New schedule' }}</h1>
<form method="post" action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}">
    @csrf
    @if ($schedule->exists) @method('PUT') @endif
    <div class="field"><label>Name</label><input name="name" value="{{ $schedule->name }}" required></div>
    <div class="field"><label>Story</label><textarea name="description">{{ $schedule->description }}</textarea></div>
    <div class="field"><label>Goal</label>
        <select name="goal">
            @foreach (\App\Support\Catalog::GOALS as $key => $label)
                <option value="{{ $key }}" @selected($schedule->goal === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid-2">
        <div class="field"><label>Calorie min</label><input name="target_min" value="{{ $schedule->target_calories['min'] ?? '' }}"></div>
        <div class="field"><label>Calorie max</label><input name="target_max" value="{{ $schedule->target_calories['max'] ?? '' }}"></div>
    </div>
    <div class="field"><label>Spotlight category</label><input name="spotlight_category" value="{{ $schedule->spotlight_category }}" placeholder="calorie or convenience"></div>
    <label class="choice"><input type="checkbox" name="is_public" value="1" @checked($schedule->is_public)> Show as a pack</label>
    <label class="choice"><input type="checkbox" name="is_spotlight" value="1" @checked($schedule->is_spotlight)> Feature on the home page</label>
    <label class="choice"><input type="checkbox" name="archived" value="1" @checked($schedule->archived)> Hide from the shop</label>
    @foreach (\App\Support\Catalog::DAYS as $day)
        <h3>{{ ucfirst($day) }}</h3>
        <div class="grid-2">
            @foreach (['breakfast','lunch','dinner' /* ,'snack' */] as $type)
                <div class="field"><label>{{ $type }}</label>
                    <select name="slots[{{ $day }}][{{ $type }}]">
                        <option value="">—</option>
                        @foreach (($meals[$type] ?? collect()) as $meal)
                            <option value="{{ $meal->id }}" @selected(($selected[$day][$type] ?? null) == $meal->id)>{{ $meal->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
        </div>
    @endforeach
    <button class="btn">Save schedule</button>
</form>
@endsection
