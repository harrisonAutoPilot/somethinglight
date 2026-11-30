@extends('layouts.site')
@section('title', 'Body quiz')
@section('content')
<h1>What should today add up to?</h1>
<p class="lede">Three short steps. Then view the result here, or download the same report as a PDF.</p>
<form method="post" action="{{ route('quiz.store') }}" id="quiz">
    @csrf
    <div class="card" data-step="1">
        <h2>Goal</h2>
        <p class="muted">Choose up to three.</p>
        @foreach (\App\Support\Catalog::QUIZ_GOALS as $key => $label)
            <label class="choice"><input type="checkbox" name="goals[]" value="{{ $key }}"> {{ $label }}</label>
        @endforeach
        <button class="btn" type="button" data-next>Next</button>
    </div>
    <div class="card" data-step="2" hidden>
        <h2>Body</h2>
        <div class="grid-2">
            <div class="field"><label>Weight (kg)</label><input name="weight_kg" type="number" step="0.1" required value="{{ old('weight_kg') }}"></div>
            <div class="field"><label>Date of birth</label><input name="date_of_birth" type="date" required value="{{ old('date_of_birth') }}"></div>
            <div class="field"><label>Height (ft)</label><input name="height_ft" type="number" min="4" max="7" required value="{{ old('height_ft', 5) }}"></div>
            <div class="field"><label>Height (in)</label><input name="height_in" type="number" min="0" max="11" value="{{ old('height_in', 7) }}"></div>
        </div>
        <label class="choice"><input type="radio" name="gender" value="female" required> Female</label>
        <label class="choice"><input type="radio" name="gender" value="male"> Male</label>
        <button class="btn secondary" type="button" data-prev>Back</button>
        <button class="btn" type="button" data-next>Next</button>
    </div>
    <div class="card" data-step="3" hidden>
        <h2>Activity</h2>
        @foreach (\App\Support\Catalog::ACTIVITIES as $key => $row)
            <label class="choice"><input type="radio" name="activity_level" value="{{ $key }}" {{ $loop->first ? 'required' : '' }}> {{ $row['label'] }}</label>
        @endforeach
        <button class="btn secondary" type="button" data-prev>Back</button>
        <button class="btn" type="button" data-next>Next</button>
    </div>
    <div class="card" data-step="4" hidden>
        <h2>Your target is ready.</h2>
        <p class="muted">Open it on this page, or take the same report as a PDF.</p>
        <div class="row" style="margin-top:1rem">
            <button class="btn secondary" type="button" data-prev>Back</button>
            <button class="btn leaf" type="submit" name="intent" value="view">View result</button>
            <button class="btn" type="submit" name="intent" value="pdf">Download PDF</button>
        </div>
    </div>
</form>
<script>
const form = document.getElementById('quiz');
const cards = [...form.querySelectorAll('[data-step]')];
let step = 0;

function show(i) {
    cards.forEach((card, index) => { card.hidden = index !== i; });
    step = i;
}

function goalsOk() {
    const picked = form.querySelectorAll('input[name="goals[]"]:checked').length;
    if (picked === 0) {
        alert('Pick at least one goal.');
        return false;
    }
    if (picked > 3) {
        alert('Three goals is the maximum.');
        return false;
    }
    return true;
}

function stepValid(index) {
    if (index === 0) {
        return goalsOk();
    }
    for (const field of cards[index].querySelectorAll('input, select, textarea')) {
        if (!field.checkValidity()) {
            field.reportValidity();
            return false;
        }
    }
    return true;
}

form.querySelectorAll('[data-next]').forEach(button => {
    button.addEventListener('click', () => {
        if (!stepValid(step)) {
            return;
        }
        show(step + 1);
    });
});
form.querySelectorAll('[data-prev]').forEach(button => {
    button.addEventListener('click', () => show(step - 1));
});

form.querySelectorAll('button[name="intent"]').forEach(button => {
    button.addEventListener('click', (event) => {
        cards.forEach(card => { card.hidden = false; });
        if (!goalsOk()) {
            event.preventDefault();
            show(0);
        }
    });
});

let revealing = false;
form.addEventListener('invalid', (event) => {
    if (revealing) {
        return;
    }
    revealing = true;
    const index = cards.findIndex(card => card.contains(event.target));
    if (index >= 0) {
        show(index);
    }
    setTimeout(() => { revealing = false; }, 0);
}, true);

form.addEventListener('submit', (event) => {
    const submitter = event.submitter;
    if (!submitter) {
        return;
    }
    submitter.textContent = submitter.value === 'pdf' ? 'Preparing PDF…' : 'Opening…';
});
@if ($errors->any())
show(cards.length - 1);
@endif
</script>
@endsection
