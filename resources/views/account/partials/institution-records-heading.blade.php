<header class="institution-page-heading institution-records-heading">
    <div class="institution-heading-label">
        <button class="institution-menu-toggle" type="button" aria-label="Open institution navigation" aria-expanded="false" aria-controls="institution-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
        <div>
            <h1>{{ $title }}</h1>
            <p>{{ $description }}</p>
        </div>
    </div>
    <form action="{{ $indexUrl }}" method="GET" class="institution-heading-tools" role="search" aria-label="{{ $title }} quick search">
        @foreach (\Illuminate\Support\Arr::except($filters, ['q', 'month']) as $field => $value)
            @if(filled($value))<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endif
        @endforeach
        <div class="institution-record-search">
            <input type="search" aria-label="{{ $searchLabel }}" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="{{ $searchLabel }}…">
            <button type="submit" aria-label="{{ $searchLabel }}" @isset($searchAnchor) formaction="{{ $indexUrl }}#{{ $searchAnchor }}" @endisset><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
        </div>
        <a href="{{ route('account.institution.notifications.index') }}" aria-label="Notifications{{ ($institutionUnreadActivity ?? 0) ? ', '.$institutionUnreadActivity.' unread' : '' }}" class="institution-topbar-icon">
            <i class="fa-regular fa-bell" aria-hidden="true"></i>@if ($institutionUnreadActivity ?? 0)<small class="institution-unread-count" aria-hidden="true">{{ $institutionUnreadActivity > 99 ? '99+' : $institutionUnreadActivity }}</small>@endif
        </a>
        <a href="{{ route('account.institution.messages.index') }}" aria-label="Messages" class="institution-topbar-icon"><i class="fa-regular fa-envelope" aria-hidden="true"></i></a>
        @if (isset($dateLabel))
            <span class="institution-month-control"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i>{{ $dateLabel }}</span>
        @elseif($showMonth ?? true)
        @php($monthStart = now('Africa/Nairobi')->startOfMonth())
        @php($monthOptions = collect(range(0, 11))->mapWithKeys(fn ($offset) => [($month = $monthStart->copy()->subMonths($offset))->format('Y-m') => $month->format('F Y')]))
        @if(filled($filters['month'] ?? null) && !$monthOptions->has($filters['month']))
            @php($monthOptions->put($filters['month'], \Illuminate\Support\Carbon::parse($filters['month'].'-01')->format('F Y')))
        @endif
        <label class="institution-month-control">
            <i class="fa-regular fa-calendar-days" aria-hidden="true"></i>
            <span class="sr-only">Reporting month</span>
            <select name="month" onchange="this.form.requestSubmit()">
                <option value="">{{ $defaultMonthLabel ?? 'All dates' }}</option>
                @foreach ($monthOptions as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['month'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        @endif
    </form>
</header>
