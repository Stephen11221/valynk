<article class="provider-record">
    <div>
        <h3>{{ $session->title }}</h3>
        <p>{{ $session->starts_at->timezone('Africa/Nairobi')->format('j M, H:i') }}–{{ $session->ends_at->timezone('Africa/Nairobi')->format('H:i') }} EAT · {{ $session->delivery_mode }}</p>
        @if (isset($session->engagement) && $session->engagement?->client)<p>{{ $session->engagement->client->name }}</p>@endif
        @if ($session->status === 'Scheduled' && $session->delivery_mode === 'Online')
            <a class="provider-text-link" href="{{ $session->venue }}" rel="noopener noreferrer">Join session</a>
        @endif
    </div>
    <span class="provider-status-pill {{ str($session->status)->slug() }}">{{ $session->status }}</span>
    @if ($session->status === 'Scheduled')
        <a class="provider-action secondary" href="{{ route('account.provider.appointments.edit', $session) }}">View</a>
    @elseif (!($compact ?? false))
        <small>{{ $session->venue }}</small>
    @endif
</article>
