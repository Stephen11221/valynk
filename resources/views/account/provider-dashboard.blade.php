@extends('layouts.account')

@section('title', 'Your Provider Dashboard')

@php
    $profileStrength = (int) round(100 * collect([
        $user->name, $user->email, $user->phone, $user->location, $profile?->service, $profile?->category,
    ])->filter(fn ($field) => filled($field))->count() / 6);
    $requestCount = $statusCounts->sum();
    $approval = $profile?->status ?? 'Pending';
    $verification = $profile?->verification ?? 'Not Verified';
@endphp

@section('content')
    <div class="provider-workspace provider-reference">
        @include('account.partials.status')
        <header class="provider-page-heading">
            <div><h1>Provider Overview</h1><p>Welcome back, {{ $user->name }}. Here’s what’s happening with your provider account.</p></div>
            <a class="provider-action" href="{{ route('account.profile.edit') }}"><i class="fa-solid fa-pen" aria-hidden="true"></i> Update Profile</a>
        </header>

        <section class="provider-stat-grid" aria-label="Provider account summary">
            @foreach ([
                ['address-card', 'purple', 'Profile strength', $profileStrength.'%'],
                ['link', 'blue', 'Match requests', number_format($requestCount)],
                ['shield-halved', 'green', 'Verification', $verification],
                ['clipboard-check', 'orange', 'Application status', $approval],
            ] as [$icon, $tone, $label, $value])
                <article><span class="provider-stat-icon {{ $tone }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span><div><small>{{ $label }}</small><strong>{{ $value }}</strong></div></article>
            @endforeach
        </section>

        <div class="provider-content-grid">
            <div class="provider-main-column">
                <section class="provider-panel" id="provider-match-requests">
                    <header class="provider-panel-heading">
                        <div><h2>Recent Opportunities</h2><p>Connection requests for your provider profile.</p></div>
                        <a class="provider-text-link" href="{{ route('account.provider.opportunities') }}">View all →</a>
                    </header>
                    @forelse ($connections as $connection)
                        <article class="provider-record">
                            <span class="provider-request-icon"><i class="fa-solid fa-link" aria-hidden="true"></i></span>
                            <div><h3>Connection request #{{ $connection->id }}</h3><small>Received {{ $connection->created_at->format('j M Y') }}</small></div>
                            <span class="provider-status-pill {{ str($connection->status)->slug() }}">{{ $connection->status }}</span>
                            <a class="provider-action secondary" href="{{ route('account.provider.evidence', $connection) }}">View Evidence</a>
                        </article>
                    @empty
                        <div class="provider-empty-inline"><i class="fa-regular fa-folder-open" aria-hidden="true"></i><div><strong>No match requests yet</strong><p>Requests appear here when a family chooses your provider profile.</p></div></div>
                    @endforelse
                </section>

                <section class="provider-panel">
                    <header class="provider-panel-heading"><div><h2>Matches Summary</h2><p>Request counts by current status.</p></div><a href="{{ route('account.provider.section', 'matches') }}">View Matches →</a></header>
                    @forelse ($statusCounts as $label => $count)
                        <div class="provider-report-row"><span>{{ $label }}</span><progress class="provider-meter" value="{{ $count }}" max="{{ $requestCount }}" aria-label="{{ $label }}"></progress><strong>{{ $count }}</strong></div>
                    @empty
                        <p>No match activity to report yet.</p>
                    @endforelse
                </section>
            </div>

            <aside class="provider-side-column" aria-label="Account details and verification">
                <section class="provider-panel" id="provider-verification">
                    <h2>Profile Verification</h2>
                    <dl class="provider-details">
                        <div><dt>Approval</dt><dd>{{ $approval }}</dd></div>
                        <div><dt>Verification</dt><dd>{{ $verification }}</dd></div>
                    </dl>
                    <a class="provider-text-link" href="{{ route('account.provider.section', 'verification') }}">View Verification →</a>
                </section>

                <section class="provider-panel" id="provider-profile">
                    <h2>Profile &amp; Services</h2>
                    <dl class="provider-details">
                        <div><dt>Service</dt><dd>{{ $profile?->service ?: 'Not set' }}</dd></div>
                        <div><dt>Category</dt><dd>{{ $profile?->category ?: 'Not set' }}</dd></div>
                        <div><dt>Location</dt><dd>{{ $user->location ?: 'Not set' }}</dd></div>
                        <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                        <div><dt>Phone</dt><dd>{{ $user->phone ?: 'Not set' }}</dd></div>
                    </dl>
                    <a class="provider-text-link" href="{{ route('account.provider.section', 'profile') }}">View Provider Profile →</a>
                </section>
                <section class="provider-panel">
                    <h2>Earnings Overview</h2>
                    <p>No provider invoices on file.</p>
                    <a class="provider-text-link" href="{{ route('account.provider.section', 'earnings') }}">View Earnings &amp; Invoices →</a>
                </section>
            </aside>
        </div>
    </div>
@endsection
