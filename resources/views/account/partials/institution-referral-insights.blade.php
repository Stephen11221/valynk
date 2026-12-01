@php
    $statusColors = ['Matched' => '#218e49', 'Pending' => '#f9a716', 'Under Review' => '#7450dc', 'Declined' => '#e83b51'];
    $position = 0;
    $segments = [];
    foreach ($statusColors as $status => $color) {
        $count = (int) $statusCounts->get($status, 0);
        if ($count) {
            $end = $position + 100 * $count / $total;
            $segments[] = $color.' '.number_format($position, 4, '.', '').'% '.number_format($end, 4, '.', '').'%';
            $position = $end;
        }
    }
    $ring = $segments ? 'conic-gradient('.implode(', ', $segments).')' : '#eef0f7';
@endphp

<aside class="institution-referral-insights" aria-label="Referral insights">
    <section class="institution-panel">
        <h2>Referrals by Status</h2>
        <div class="institution-status-breakdown">
            <div class="institution-status-ring" style="background: {{ $ring }}" aria-hidden="true"><span><strong>{{ number_format($total) }}</strong><small>Total</small></span></div>
            <ul>
                @foreach ($statusColors as $status => $color)
                    @php($count = (int) $statusCounts->get($status, 0))
                    <li><span class="institution-status-dot" style="background: {{ $color }}"></span><span>{{ $status }} ({{ $count }})</span><strong>{{ $total ? round(100 * $count / $total) : 0 }}%</strong></li>
                @endforeach
            </ul>
        </div>
    </section>
    <section class="institution-panel">
        <h2>Top Programs</h2>
        <ul class="institution-program-rank">
            @forelse ($topPrograms as $program => $count)
                <li><i class="fa-solid fa-people-group" aria-hidden="true"></i><span>{{ $program }}</span><progress aria-label="{{ $program }} referrals" value="{{ $count }}" max="{{ $topPrograms->first() }}">{{ $count }}</progress><strong>{{ $count }}</strong></li>
            @empty
                <li class="institution-insight-empty">No program referrals yet.</li>
            @endforelse
        </ul>
    </section>
    <section class="institution-panel">
        <h2>Recent Activity</h2>
        <ul class="institution-referral-activity">
            @forelse ($recentReferrals as $activity)
                <li><i class="fa-regular fa-clipboard" aria-hidden="true"></i><div><a href="{{ route('account.institution.referrals.edit', $activity) }}">{{ $activity->status }} · {{ $activity->program }}</a><small>{{ $activity->student->name }}</small></div><time datetime="{{ $activity->updated_at->toAtomString() }}">{{ $activity->updated_at->timezone('Africa/Nairobi')->diffForHumans(short: true) }}</time></li>
            @empty
                <li class="institution-insight-empty">No referral activity yet.</li>
            @endforelse
        </ul>
        @if ($filters)
            <a class="institution-outline-button institution-view-referrals" href="{{ $indexUrl }}">View All Referrals <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        @endif
    </section>
</aside>
