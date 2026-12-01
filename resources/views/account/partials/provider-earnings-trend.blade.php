<section class="provider-panel">
    <header class="provider-panel-heading"><div><h2>{{ $trendHeading ?? 'Payments received over time' }}</h2><p>Recorded payments by month in the selected period.</p></div></header>
    @if (array_sum($earningsTrend) === 0)
        <p class="provider-empty-inline">No payments were recorded in this period.</p>
    @else
        @foreach ($earningsTrend as $label => $amount)
            <div class="provider-report-row provider-money-row">
                <span>{{ $label }}</span><progress class="provider-meter" value="{{ $amount }}" max="{{ max($earningsTrend) }}" aria-label="{{ $label }} received"></progress>
                <strong>{{ \App\Services\ProviderPortalMetrics::money($amount) }}</strong>
            </div>
        @endforeach
    @endif
</section>
