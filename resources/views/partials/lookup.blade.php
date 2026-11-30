<form class="lookup" method="get" action="{{ $action }}" data-lookup data-suggest="{{ $suggest }}" data-empty="{{ $empty ?? 'Nothing matches that.' }}">
    <div class="lookup-field">
        <input type="search" name="q" value="{{ $value ?? '' }}" placeholder="{{ $placeholder ?? 'Search' }}" autocomplete="off" role="combobox" aria-expanded="false" aria-autocomplete="list">
        <div class="suggest" data-lookup-box role="listbox" hidden></div>
    </div>
    @foreach (($hidden ?? []) as $name => $fieldValue)
        @if ($fieldValue !== '' && $fieldValue !== null)
            <input type="hidden" name="{{ $name }}" value="{{ $fieldValue }}">
        @endif
    @endforeach
    <button class="btn small">Search</button>
</form>
