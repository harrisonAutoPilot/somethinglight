<a class="card meal-card" href="{{ route('menu.show', ['meal' => $meal, 'goal' => $goal]) }}">
    @if ($meal->imageUrl())
        <img class="meal-photo" src="{{ $meal->imageUrl() }}" alt="{{ $meal->name }}">
    @else
        <div class="plate {{ $meal->tone() }}">
            <span>{{ $meal->typeLabel() }}</span>
        </div>
    @endif
    <div class="row">
        @if ($meal->sameDayAvailable()) <span class="badge live">Same day</span> @elseif ($meal->preorder_enabled) <span class="badge">Preorder</span> @endif
        @if ($meal->sold_out) <span class="badge off">Sold out</span> @endif
    </div>
    <strong>{{ $meal->name }}</strong>
    <div class="row">
        <span class="price">@naira($meal->priceFor($goal))</span>
        <span class="muted">{{ $meal->nutritionFor($goal)['kcal'] }} kcal · {{ $meal->nutritionFor($goal)['protein'] }}g protein</span>
    </div>
</a>
