<div class="provider-stat-grid">
    @foreach ($impact as $label => $value)
        <article><div><small>{{ $label }}</small><strong>{{ $value ?? 'No ratings yet' }}</strong></div></article>
    @endforeach
</div>
<div class="provider-content-grid">
    <section class="provider-panel">
        <header class="provider-panel-heading"><div><h2>Top services</h2><p>Ranked by completed sessions during the selected period.</p></div>
            <a href="{{ route('account.provider.reports.export', ['period' => $period['period']]) }}">Export CSV</a>
        </header>
        @forelse ($topServices as $service => $count)
            <div class="provider-report-row"><span>{{ $service }}</span><progress class="provider-meter" value="{{ $count }}" max="{{ $topServices->max() }}" aria-label="{{ $service }}"></progress><strong>{{ $count }}</strong></div>
        @empty
            <p class="provider-empty-inline">Complete sessions to see your top services.</p>
        @endforelse
        <p class="provider-note">An engagement counts when marked complete. A repeat client has at least two completed engagements in the period. Satisfaction averages the client ratings recorded by VALYNK.</p>
    </section>
    <div class="provider-side-column">
        <section class="provider-panel">
            <h2>Sessions delivered over time</h2>
            @if (array_sum($sessionTrend))
                @foreach ($sessionTrend as $month => $count)
                    <div class="provider-report-row"><span>{{ $month }}</span><progress class="provider-meter" value="{{ $count }}" max="{{ max($sessionTrend) }}" aria-label="{{ $month }} sessions"></progress><strong>{{ $count }}</strong></div>
                @endforeach
            @else
                <p class="provider-empty-inline">No completed sessions were recorded in this period.</p>
            @endif
        </section>
        @include('account.partials.provider-earnings-trend')
    </div>
</div>
