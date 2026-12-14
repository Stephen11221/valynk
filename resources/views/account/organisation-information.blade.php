@extends('layouts.organisation')

@section('title', config('organisations.workspace_pages.'.$page.'.label'))
@section('workspace')
    <header class="school-dashboard-hero">
        <h1>{{ config('organisations.workspace_pages.'.$page.'.label') }}</h1>
    </header>

    <section class="school-section">
        @switch($page)
            @case('impact')
                <h2>Submitted and reviewed requests</h2>
                <p>These all-time totals count requests by service. Participation and outcomes require separate delivery records.</p>
                <dl class="school-metrics">
                    @foreach (config('organisations.modules') as $slug => $module)
                        <div class="school-panel"><dt>{{ $module['label'] }}</dt><dd><strong>{{ $totals[$slug] ?? 0 }}</strong></dd></div>
                    @endforeach
                </dl>
                @break
            @case('finance')
                <p><a class="school-link" href="{{ route('masterclasses.dashboard', ['view' => 'organisation']) }}">Open Group Impact Pass billing and receipts</a></p>
                <div class="school-list">
                    @forelse ($bookings as $booking)
                        <article class="school-panel school-list-item">
                            <a class="school-link" href="{{ route('masterclasses.dashboard', ['view' => 'organisation', 'sponsorship' => $booking->id]) }}">Group Impact Pass · {{ $booking->created_at->timezone('Africa/Nairobi')->format('j M Y') }}</a>
                            <span>KSh {{ number_format($booking->amount) }} · {{ \Illuminate\Support\Str::headline($booking->status) }}</span>
                        </article>
                    @empty
                        <p class="school-panel">There are no Group Impact Pass transactions for this account.</p>
                    @endforelse
                </div>
                {{ $bookings->links() }}
                @break
            @case('notifications')
                <div class="school-list">
                    @forelse ($responses as $item)
                        <article class="school-panel school-list-item">
                            <a class="school-link" href="{{ route('organisations.requests.show', $item) }}">{{ $item->title }}</a>
                            <span class="school-badge">{{ $item->response_read_at ? 'Read' : 'Unread' }}</span>
                        </article>
                    @empty
                        <p class="school-panel">There are no responses from VALYNK yet.</p>
                    @endforelse
                </div>
                {{ $responses->links() }}
                @break
            @case('rewards')
                <p class="school-panel">Partnership rewards are pending approval of programme terms.</p>
                @break
        @endswitch
    </section>
@endsection
