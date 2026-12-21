@extends('layouts.admin')
@section('content')
<h1>{{ $meal->exists ? 'Edit meal' : 'New meal' }}</h1>
<form method="post" action="{{ $meal->exists ? route('admin.meals.update', $meal) : route('admin.meals.store') }}" enctype="multipart/form-data" class="card">
    @csrf
    @if ($meal->exists) @method('PUT') @endif
    <div class="field"><label>Name</label><input name="name" value="{{ old('name', $meal->name) }}" required></div>
    <div class="field"><label>When it is eaten</label>
        <select name="meal_type">
            @foreach (\App\Support\Catalog::MEAL_TYPES as $key => $label)
                <option value="{{ $key }}" @selected(old('meal_type', $meal->meal_type) === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="field"><label>Description</label><textarea name="description" required>{{ old('description', $meal->description) }}</textarea></div>
    <div class="field"><label>Why it is on the menu</label><textarea name="why_special">{{ old('why_special', $meal->why_special) }}</textarea></div>
    <div class="field"><label>Storage</label><textarea name="storage_instructions">{{ old('storage_instructions', $meal->storage_instructions) }}</textarea></div>
    <div class="field">
        <label>Photo</label>
        @if ($meal->imageUrl())
            <p><img src="{{ $meal->imageUrl() }}" alt="{{ $meal->name }}" style="max-width:12rem;border-radius:12px"></p>
        @endif
        <input type="file" name="image" accept="image/*">
    </div>
    <h3>Price and nutrition by tier</h3>
    @foreach (\App\Support\Catalog::GOALS as $goal => $label)
        <h4>{{ $label }}</h4>
        <div class="grid-3">
            <div class="field"><label>Price</label><input name="prices[{{ $goal }}]" type="number" step="0.01" value="{{ $meal->prices[$goal] ?? 0 }}" required></div>
            @foreach (['kcal','protein','carb','fat','fiber'] as $macro)
                <div class="field"><label>{{ $macro }}</label><input name="nutrition[{{ $goal }}][{{ $macro }}]" type="number" step="0.01" value="{{ $meal->nutrition[$goal][$macro] ?? 0 }}"></div>
            @endforeach
        </div>
    @endforeach
    <h3>Tags</h3>
    @foreach (\App\Support\Catalog::CATEGORIES as $key => $label)
        <label class="choice"><input type="checkbox" name="categories[]" value="{{ $key }}" @checked(in_array($key, $meal->categories ?? [], true))> {{ $label }}</label>
    @endforeach
    <h3>Flags</h3>
    @foreach (['spotlight'=>'Spotlight','is_new'=>'New','is_best_seller'=>'House favourite','is_chef_special'=>'Chef special','is_addon'=>'Add-on','is_substitutable'=>'Can be swapped','sold_out'=>'Sold out','preorder_enabled'=>'Preorder','same_day_enabled'=>'Same day'] as $flag => $label)
        <label class="choice"><input type="checkbox" name="{{ $flag }}" value="1" @checked(old($flag, $meal->{$flag}))> {{ $label }}</label>
    @endforeach
    <div class="field"><label>Prepared portions on hand</label><input type="number" name="prepared_qty" value="{{ $meal->prepared_qty ?? 0 }}"></div>
    <h3>Allergens</h3>
    @php $selected = $meal->exists ? $meal->allergens->pluck('id')->all() : []; @endphp
    @foreach ($allergens as $allergen)
        <label class="choice"><input type="checkbox" name="allergens[]" value="{{ $allergen->id }}" @checked(in_array($allergen->id, $selected, true))> {{ $allergen->name }}</label>
    @endforeach
    <h3>Recipe (maintain portion)</h3>
    <p class="muted">Something Light draws 85% of this. Something Just Right is the recipe as written. That is what leaves inventory.</p>
    @php $rows = $meal->exists ? $meal->ingredients : collect(); @endphp
    @for ($i = 0; $i < 8; $i++)
        @php $row = $rows[$i] ?? null; @endphp
        <div class="grid-2">
            <select name="recipe[{{ $i }}][id]">
                <option value="">Ingredient</option>
                @foreach ($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}" @selected($row && $row->id === $ingredient->id)>{{ $ingredient->name }} ({{ $ingredient->on_hand }} {{ $ingredient->unit }})</option>
                @endforeach
            </select>
            <input name="recipe[{{ $i }}][quantity]" type="number" step="0.001" placeholder="Quantity" value="{{ $row->pivot->quantity ?? '' }}">
        </div>
    @endfor
    <button class="btn" style="margin-top:1rem">Save meal</button>
</form>
@if ($meal->exists)
    <form method="post" action="{{ route('admin.meals.destroy', $meal) }}" style="margin-top:1rem">@csrf @method('DELETE')<button class="btn danger">Delete meal</button></form>
@endif
@endsection
