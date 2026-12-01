@php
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
@endphp
<aside class="institution-referral-insights institution-program-insights" aria-label="Appointment insights">
    <section class="institution-panel">
        <h2>Appointments by Status</h2>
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
        <h2>Upcoming by Program</h2>
        <ul class="institution-program-rank institution-appointment-rank">
            @forelse ($programCounts as $program)
                <li><span>{{ $program->program->name }}</span><progress value="{{ $program->total }}" max="{{ $programCounts->first()->total }}" aria-label="{{ $program->program->name }} upcoming appointments">{{ $program->total }}</progress><strong>{{ $program->total }}</strong></li>
            @empty
                <li class="institution-insight-empty">No upcoming program appointments.</li>
            @endforelse
        </ul>
    </section>
    <section class="institution-panel">
        <h2>Recent Activity</h2>
        <ul class="institution-referral-activity">
            @forelse ($recent as $activity)
                <li><i class="fa-regular fa-calendar-check" aria-hidden="true"></i><div><a href="{{ route('account.institution.appointments.edit', $activity) }}">{{ $activity->title }}</a><small>{{ $activity->status }}</small></div><time datetime="{{ $activity->updated_at->toAtomString() }}">{{ $activity->updated_at->timezone('Africa/Nairobi')->format('j M Y') }}</time></li>
            @empty
                <li class="institution-insight-empty">No appointment activity yet.</li>
            @endforelse
        </ul>
    </section>
</aside>
