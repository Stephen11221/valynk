@php
    $listUrl = function (array $parameters = []) use ($section): string {
        $parameters = array_filter($parameters, fn ($value) => $value !== '');

        return $section === 'opportunities'
            ? route('account.provider.opportunities', $parameters)
            : route('account.provider.section', ['section' => $section] + $parameters);
    };
    $noRequests = match ($section) {
        'opportunities' => 'No match requests yet',
        'matches' => 'No matches yet',
        default => 'No engagements yet',
    };
@endphp

<section class="provider-panel provider-list-panel" aria-label="{{ $heading }}">
    <nav class="provider-tabs" aria-label="Filter by status">
        <a href="{{ $listUrl(['reference' => $reference]) }}" @if ($status === '') aria-current="true" @endif>All ({{ $statuses->sum() }})</a>
        @foreach ($statuses as $label => $count)
            <a href="{{ $listUrl(['status' => $label, 'reference' => $reference]) }}" @if ($status === $label) aria-current="true" @endif>{{ $label }} ({{ $count }})</a>
        @endforeach
    </nav>

    <form class="provider-filter provider-form" action="{{ $listUrl() }}" method="GET">
        @if ($status !== '')<input type="hidden" name="status" value="{{ $status }}">@endif
        <label>Request reference<input type="search" name="reference" value="{{ $reference }}" placeholder="Search by request number" maxlength="24"></label>
        <button class="provider-action secondary" type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Search</button>
        @if ($reference !== '')<a class="provider-text-link" href="{{ $listUrl(['status' => $status]) }}">Clear search</a>@endif
    </form>

    @forelse ($connections as $connection)
        <article class="provider-record">
            <span class="provider-request-icon"><i class="fa-solid fa-link" aria-hidden="true"></i></span>
            <div><h3>Connection request #{{ $connection->id }}</h3><p>{{ $profile?->service ?: 'Provider connection request' }} @if ($user->location) <span>· {{ $user->location }}</span> @endif</p><small>Received {{ $connection->created_at->format('j M Y') }}</small></div>
            <span class="provider-status-pill {{ str($connection->status)->slug() }}">{{ $connection->status }}</span>
            <a class="provider-action secondary" href="{{ route('account.provider.evidence', $connection) }}">View Evidence</a>
        </article>
    @empty
        <div class="provider-empty-inline">
            <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
            <div>
                <strong>{{ $reference === '' && $status === '' && $connections->total() === 0 ? $noRequests : 'No requests on this page' }}</strong>
                @if (!$profile)
                    <p>Add your service and category to set up your provider profile.</p>
                @elseif ($reference !== '' || $status !== '' || $connections->currentPage() > 1)
                    <p><a class="provider-text-link" href="{{ $listUrl() }}">View all requests</a></p>
                @else
                    <p>{{ $section === 'engagements' ? 'Engagements appear here when a connection moves forward.' : 'Requests appear here when a family chooses your provider profile.' }}</p>
                @endif
            </div>
        </div>
    @endforelse
    @if ($connections->hasPages())<div class="provider-pagination">{{ $connections->links() }}</div>@endif
    @if (!$profile)<a class="provider-text-link provider-back-link" href="{{ route('account.profile.edit') }}">Set up your profile →</a>@endif
</section>
