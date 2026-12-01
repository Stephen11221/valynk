<section class="provider-panel">
    <header class="provider-panel-heading">
        <div><h2>Activity feed</h2><p>Opportunities, matches, messages, payments, compliance and system updates.</p></div>
        <form method="POST" action="{{ route('account.provider.notifications.read-all') }}">@csrf @method('PATCH')<button class="provider-action secondary" type="submit">Mark all as read</button></form>
    </header>
    @forelse ($alerts->getCollection()->groupBy(fn ($alert) => $alert->data['category']) as $category => $items)
        <h3 class="provider-secondary-heading">{{ \App\Notifications\ProviderActivity::CATEGORIES[$category] ?? 'Other' }}</h3>
        @foreach ($items as $alert)
            <article class="provider-record">
                <div><h3><a class="provider-text-link" href="{{ $alert->data['url'] }}">{{ $alert->data['title'] }}</a></h3><small>{{ $alert->created_at->timezone('Africa/Nairobi')->format('j M Y, H:i') }} EAT</small></div>
                @if ($alert->read_at === null)
                    <form method="POST" action="{{ route('account.provider.notifications.read', $alert) }}">@csrf @method('PATCH')<button class="provider-action secondary" type="submit">Mark as read</button></form>
                @endif
            </article>
        @endforeach
    @empty
        <p class="provider-empty-inline">You have no new activity to display.</p>
    @endforelse
    {{ $alerts->links() }}
</section>
@if ($alerts->total() === 0 && $legacyAlerts->isNotEmpty())
    <section class="provider-panel provider-section-gap">
        <h2>Recent activity</h2>
        @foreach ($legacyAlerts as $alert)
            <article class="provider-record"><div><h3><a class="provider-text-link" href="{{ $alert['url'] }}">{{ $alert['label'] }}</a></h3><small>{{ $alert['time']->timezone('Africa/Nairobi')->format('j M Y, H:i') }} EAT</small></div></article>
        @endforeach
    </section>
@endif
