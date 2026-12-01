@php
    $statusColors = ['In Progress' => '#457bf8', 'Upcoming' => '#fc9514', 'Scheduled' => '#278c51', 'On Hold' => '#f9bf24', 'Completed' => '#6a31d5', 'Cancelled' => '#df4652'];
    $healthColors = ['On Track' => '#278c51', 'At Risk' => '#ed830d', 'Needs Attention' => '#df4652'];
    $total = $statusCounts->sum();
    $healthTotal = $healthCounts->sum();
    $segments = [];
    $position = 0;
    foreach ($statusColors as $status => $color) {
        $count = $statusCounts->get($status, 0);
        if ($count) {
            $end = $position + 100 * $count / $total;
            $segments[] = $color.' '.number_format($position, 4, '.', '').'% '.number_format($end, 4, '.', '').'%';
            $position = $end;
        }
    }
    $ring = $segments ? 'conic-gradient('.implode(', ', $segments).')' : '#eef0f7';
    $cards = [
        ['Average Engagement Score', $insights->average_score === null ? '—' : round($insights->average_score).'%', 'arrow-trend-up', 'green'],
        ['Student Participation Rate', $insights->average_participation === null ? '—' : round($insights->average_participation).'%', 'users', 'purple'],
        ['Average Sessions Completed', $insights->average_completed === null ? '—' : number_format($insights->average_completed, 1).' / '.number_format($insights->average_planned, 1), 'clock', 'blue'],
    ];
@endphp

<aside class="institution-referral-insights institution-program-insights" aria-label="Engagement analytics">
    <section class="institution-panel">
        <h2>Engagements by Status</h2>
        <div class="institution-status-breakdown">
            <div class="institution-status-ring" style="background: {{ $ring }}" aria-hidden="true"><span><strong>{{ number_format($total) }}</strong><small>Total</small></span></div>
            <ul>
                @foreach ($statusColors as $status => $color)
                    @php($count = $statusCounts->get($status, 0))
                    <li><span class="institution-status-dot" style="background: {{ $color }}"></span><span>{{ $status }}</span><strong>{{ $count }} ({{ $total ? round(100 * $count / $total) : 0 }}%)</strong></li>
                @endforeach
            </ul>
        </div>
    </section>
    <section class="institution-panel">
        <h2>Engagement Health</h2>
        <ul class="institution-program-rank institution-engagement-health">
            @foreach ($healthColors as $health => $color)
                @php($count = $healthCounts->get($health, 0))
                <li><span>{{ $health }}</span><progress style="--health-color: {{ $color }}" aria-label="{{ $health }} engagements" value="{{ $count }}" max="{{ max(1, $healthTotal) }}">{{ $count }}</progress><strong>{{ $count }} ({{ $healthTotal ? round(100 * $count / $healthTotal) : 0 }}%)</strong></li>
            @endforeach
        </ul>
        @if (!$healthTotal)<p class="institution-insight-empty">No health ratings recorded.</p>@endif
    </section>
    <section class="institution-panel">
        <h2>Engagement Insights</h2>
        <ul class="institution-engagement-insights">
            @foreach ($cards as [$label, $value, $icon, $tone])
                <li><span class="institution-summary-icon {{ $tone }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span><div><small>{{ $label }}</small><strong>{{ $value }}</strong></div></li>
            @endforeach
        </ul>
        <a class="institution-outline-button institution-view-referrals" href="{{ route('account.institution.engagements.report', \Illuminate\Support\Arr::except($filters, 'per_page')) }}">Download Engagement Report <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
    </section>
</aside>
