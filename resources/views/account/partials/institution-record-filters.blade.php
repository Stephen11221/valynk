<form action="{{ $indexUrl }}" method="GET" class="institution-record-filters" aria-label="{{ $title }} filters">
    @foreach ($preservedFilters ?? ['month', 'per_page'] as $field)
        @if(filled($filters[$field] ?? null))<input type="hidden" name="{{ $field }}" value="{{ $filters[$field] }}">@endif
    @endforeach
    <label class="institution-record-search">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <span class="sr-only">{{ $searchPlaceholder }}</span>
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ $searchPlaceholder }}" maxlength="100">
    </label>
    @foreach ($filterOptions as $field => [$label, $options])
        <label>
            <span class="sr-only">{{ $label }}</span>
            <select name="{{ $field }}">
                <option value="">{{ $label }}</option>
                @foreach ($options as $option)
                    <option value="{{ $option }}" @selected((string) ($filters[$field] ?? '') === (string) $option)>{{ $option }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
    <button class="institution-outline-button" type="submit"><i class="fa-solid fa-filter" aria-hidden="true"></i> Filters</button>
    @if (collect($filters)->except($preservedFilters ?? ['month', 'per_page'])->filter(fn ($value) => filled($value))->isNotEmpty())
        <a class="institution-clear-filters" href="{{ $clearUrl ?? $indexUrl }}">Clear</a>
    @endif
    @isset($createUrl)
        <a class="institution-primary-button institution-add-record" href="{{ $createUrl }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> {{ $createLabel }}</a>
    @endisset
</form>
