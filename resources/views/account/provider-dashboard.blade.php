@extends('layouts.account')

@section('title', 'Your Provider Dashboard')

@section('content')
    <div class="provider-workspace provider-reference">
        @include('account.partials.status')
        <header class="provider-page-heading">
            <div><h1>Provider Overview</h1><p>Welcome back, {{ $profile?->business['name'] ?? $user->name }}. Here’s what’s happening with your provider account.</p></div>
            @include('account.partials.provider-period')
        </header>

        <section class="provider-stat-grid" aria-label="Provider account summary">
            @foreach ([
                ['address-card', 'purple', 'Profile strength', $completion['percent'].'%', 'profile'],
                ['eye', 'blue', 'Profile views', number_format($profileViews), 'profile'],
                ['compass', 'orange', 'Open opportunities posted', number_format($opportunityCount), null],
                ['link', 'blue', 'Matches received', number_format($statusCounts->sum()), 'matches'],
                ['handshake', 'purple', 'Current engagements', number_format($activeEngagements), 'engagements'],
                ['circle-check', 'green', 'Completed engagements', number_format($completedEngagements), 'engagements'],
                ['wallet', 'orange', 'Payments received', \App\Services\ProviderPortalMetrics::money($paidCents), 'earnings'],
                ['shield-halved', 'green', 'Verification', $profile?->verification ?? 'Not Verified', 'verification'],
            ] as [$icon, $tone, $label, $value, $destination])
                <article><a class="provider-stat-link" href="{{ $destination ? route('account.provider.section', $destination) : route('account.provider.opportunities') }}">
                    <span class="provider-stat-icon {{ $tone }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span>
                    <span><small>{{ $label }}</small><strong>{{ $value }}</strong></span></a></article>
            @endforeach
        </section>

        <div class="provider-content-grid">
            <div class="provider-main-column">
                <section class="provider-panel">
                    <header class="provider-panel-heading"><div><h2>Matches Summary</h2><p>Requests received in this period, grouped by current status.</p></div><a href="{{ route('account.provider.section', 'matches') }}">View matches →</a></header>
                    @if ($statusCounts->isEmpty())
                        <p class="provider-empty-inline">No match requests in this period.</p>
                    @else
                        @php
                            $colors = ['#5933d5', '#4379d7', '#198466', '#d18a20', '#845cd2', '#8189a4'];
                            $total = $statusCounts->sum();
                            $position = 0;
                            $segments = [];
                            foreach ($statusCounts->values() as $index => $count) {
                                $next = $position + $count;
                                $segments[] = sprintf('%s %.4f%% %.4f%%', $colors[$index % count($colors)], 100 * $position / $total, 100 * $next / $total);
                                $position = $next;
                            }
                        @endphp
                        <div class="provider-match-chart">
                            <div class="provider-donut" style="--match-chart: {{ implode(',', $segments) }}" aria-hidden="true"><span>{{ $total }}<small>Requests</small></span></div>
                            <ul class="provider-match-legend" aria-label="Match counts by status">
                                @foreach ($statusCounts as $label => $count)
                                    <li><span class="provider-legend-dot" style="--legend-color: {{ $colors[$loop->index % count($colors)] }}" aria-hidden="true"></span><span>{{ $label }}</span><strong>{{ $count }}</strong></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>

                <section class="provider-panel">
                    <header class="provider-panel-heading"><div><h2>Recent Opportunities</h2><p>Open listings posted in your category during this period.</p></div><a href="{{ route('account.provider.opportunities') }}">View opportunities →</a></header>
                    @forelse ($recentOpportunities as $opportunity)
                        <article class="provider-record">
                            <span class="provider-request-icon"><i class="fa-solid fa-compass" aria-hidden="true"></i></span>
                            <div><h3>{{ $opportunity->title }}</h3><p>{{ $opportunity->organisation }} · {{ $opportunity->location ?: $opportunity->delivery_mode }}</p></div>
                            <a class="provider-action secondary" href="{{ route('account.provider.opportunities.show', $opportunity) }}">View</a>
                        </article>
                    @empty
                        <p class="provider-empty-inline">No recent opportunities in this period.</p>
                    @endforelse
                </section>
            </div>

            <aside class="provider-side-column" aria-label="Verification and earnings">
                <section class="provider-panel">
                    <h2>Profile Verification</h2>
                    <p><span class="provider-status-pill {{ str($profile?->verification ?? 'Not Verified')->slug() }}">{{ $profile?->verification ?? 'Not Verified' }}</span></p>
                    <p class="provider-note">Application status: {{ $profile?->status ?? 'Pending' }}</p>
                    <p class="provider-note">{{ $profile?->isVerified() ? 'Your application is approved.' : ($profile?->verification === 'Under Review' ? 'VALYNK is reviewing your submission.' : 'Complete your profile and submit the required documents.') }}</p>
                    <a class="provider-text-link" href="{{ route('account.provider.section', 'verification') }}">{{ $profile?->isVerified() ? 'View verification' : 'See next step' }} →</a>
                </section>
                @include('account.partials.provider-earnings-trend', ['trendHeading' => 'Earnings Overview'])
                <section class="provider-panel">
                    <header class="provider-panel-heading"><div><h2>Profile &amp; Services</h2></div><a href="{{ route('account.provider.section', 'profile') }}">Manage profile →</a></header>
                    <dl class="provider-details">
                        <div><dt>Primary service</dt><dd>{{ $profile?->service ?: 'Not set' }}</dd></div>
                        <div><dt>Category</dt><dd>{{ $profile?->category ?: 'Not set' }}</dd></div>
                        <div><dt>Location</dt><dd>{{ $user->location ?: 'Not set' }}</dd></div>
                        <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                        <div><dt>Phone</dt><dd>{{ $user->phone ?: 'Not set' }}</dd></div>
                    </dl>
                </section>
            </aside>
        </div>
    </div>
@endsection
