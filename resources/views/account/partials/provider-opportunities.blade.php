<section class="provider-panel provider-list-panel">
    <nav class="provider-tabs" aria-label="Opportunity status">
        @foreach (['open' => 'Open', 'applied' => 'My applications', 'closed' => 'Closed'] as $key => $label)
            <a href="{{ route('account.provider.opportunities', array_replace($filters, ['tab' => $key])) }}" @if ($opportunityTab === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <form class="provider-form provider-filter provider-search-grid" method="GET" action="{{ route('account.provider.opportunities') }}">
        <input type="hidden" name="tab" value="{{ $opportunityTab }}">
        <label>Search<input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Role or organisation" maxlength="100"></label>
        <label>Category<input name="category" value="{{ $filters['category'] ?? '' }}" maxlength="100"></label>
        <label>Location<input name="location" value="{{ $filters['location'] ?? '' }}" maxlength="100"></label>
        <button class="provider-action secondary" type="submit">Filter</button>
    </form>
    @forelse ($opportunities as $opportunity)
        <article class="provider-record">
            <span class="provider-request-icon"><i class="fa-solid fa-compass" aria-hidden="true"></i></span>
            <div>
                <h3>{{ $opportunity->title }}</h3>
                <p>{{ $opportunity->organisation }} · {{ $opportunity->delivery_mode }} @if ($opportunity->location) · {{ $opportunity->location }} @endif @if ($opportunity->age_group) · {{ $opportunity->age_group }} @endif</p>
                <small>Posted {{ $opportunity->published_at?->timezone('Africa/Nairobi')->format('j M Y') ?? '—' }} · {{ $opportunity->deadline_at ? 'Closes '.$opportunity->deadline_at->timezone('Africa/Nairobi')->format('j M Y, H:i').' EAT' : 'No listed deadline' }}</small>
            </div>
            @php($statusLabel = $opportunity->applications->first()?->status ?? ($opportunity->isOpen() ? 'Open' : 'Closed'))
            <span class="provider-status-pill {{ str($statusLabel)->slug() }}">{{ $statusLabel }}</span>
            <a class="provider-action secondary" href="{{ route('account.provider.opportunities.show', $opportunity) }}">View listing</a>
        </article>
    @empty
        <p class="provider-empty-inline">No opportunities match this view.</p>
    @endforelse
    {{ $opportunities->links() }}
</section>
<section class="provider-section-gap" aria-label="Direct connection requests">
    <h2 class="provider-secondary-heading">Direct connection requests</h2>
    @include('account.partials.provider-requests')
</section>
