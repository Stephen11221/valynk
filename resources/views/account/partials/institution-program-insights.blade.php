@php
    $stageColors = ['Understand' => '#4718be', 'Strengthen' => '#218e58', 'Direct' => '#4586f7', 'Develop' => '#d62995', 'Thrive' => '#45a9a3'];
    $statusColors = ['Active' => '#218e58', 'Upcoming' => '#ce6809', 'In Progress' => '#4586f7', 'Scheduled' => '#018aae', 'Draft' => '#7c829b', 'Completed' => '#4718be', 'Archived' => '#546172'];
    $enrollmentCount = $stageCounts->sum();
    $programCount = $statusCounts->sum();
    $segments = [];
    $position = 0;
    foreach ($stageColors as $stage => $color) {
        $count = $stageCounts->get($stage, 0);
        if ($count) {
            $end = $position + 100 * $count / $enrollmentCount;
            $segments[] = $color.' '.number_format($position, 4, '.', '').'% '.number_format($end, 4, '.', '').'%';
            $position = $end;
        }
    }
    $ring = $segments ? 'conic-gradient('.implode(', ', $segments).')' : '#eef0f7';
@endphp

<aside class="institution-referral-insights institution-program-insights" aria-label="Program insights">
    <section class="institution-panel">
        <h2>Programs by Stage</h2>
        <div class="institution-status-breakdown">
            <div class="institution-status-ring" style="background: {{ $ring }}" aria-hidden="true">
                <span><strong>{{ number_format($enrollmentCount) }}</strong><small>Enrollments</small></span>
            </div>
            <ul>
                @foreach ($stageColors as $stage => $color)
                    @php($count = $stageCounts->get($stage, 0))
                    <li><span class="institution-status-dot" style="background: {{ $color }}"></span><span>{{ $stage }}</span><strong>{{ number_format($count) }} ({{ $enrollmentCount ? round(100 * $count / $enrollmentCount) : 0 }}%)</strong></li>
                @endforeach
            </ul>
        </div>
    </section>
    <section class="institution-panel">
        <h2>Top Program Categories</h2>
        <ul class="institution-program-rank">
            @forelse ($topCategories as $category => $count)
                <li><span>{{ $category }}</span><progress aria-label="{{ $category }} enrollments" value="{{ $count }}" max="{{ $topCategories->first() }}">{{ $count }}</progress><strong>{{ number_format($count) }}</strong></li>
            @empty
                <li class="institution-insight-empty">No category enrollments yet.</li>
            @endforelse
        </ul>
    </section>
    <section class="institution-panel">
        <h2>Program Status Overview</h2>
        <ul class="institution-program-status">
            @foreach ($statusColors as $status => $color)
                @php($count = $statusCounts->get($status, 0))
                <li><span class="institution-status-dot" style="background: {{ $color }}"></span><span>{{ $status }}</span><strong>{{ number_format($count) }} ({{ $programCount ? round(100 * $count / $programCount) : 0 }}%)</strong></li>
            @endforeach
        </ul>
        <a class="institution-program-reports" href="{{ route('account.institution.reports.index') }}">View All Reports <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </section>
</aside>
