@php
    $stageColors = ['Understand' => '#4718be', 'Strengthen' => '#218e58', 'Direct' => '#ffb426', 'Develop' => '#e84659', 'Thrive' => '#47a9d7'];
    $studentCount = $stageCounts->sum();
    $position = 0;
    $segments = [];
    foreach ($stageColors as $stage => $color) {
        $count = $stageCounts->get($stage, 0);
        if ($count) {
            $endPosition = $position + 100 * $count / $studentCount;
            $segments[] = $color.' '.number_format($position, 4, '.', '').'% '.number_format($endPosition, 4, '.', '').'%';
            $position = $endPosition;
        }
    }
    $ring = $segments ? 'conic-gradient('.implode(', ', $segments).')' : '#eef0f7';
@endphp
<section class="institution-panel institution-report-card">
    <p class="institution-report-comparison"><i class="fa-solid fa-code-compare" aria-hidden="true"></i> Comparing with {{ $compareLabel }}</p>
    <h2>Impact by Stage</h2>
    <div class="institution-status-breakdown institution-report-stage">
        <div class="institution-status-ring" style="background: {{ $ring }}" aria-hidden="true"><span><strong>{{ number_format($studentCount) }}</strong><small>Total Students</small></span></div>
        <ul>
            @foreach ($stageColors as $stage => $color)
                @php($count = $stageCounts->get($stage, 0))
                <li><span class="institution-status-dot" style="background: {{ $color }}"></span><span>{{ $stage }}</span><strong>{{ $studentCount ? round(100 * $count / $studentCount) : 0 }}% ({{ number_format($count) }})</strong></li>
            @endforeach
        </ul>
    </div>
    <a class="institution-outline-button institution-report-action" href="{{ $exportUrl('stages') }}">Download Stage Report <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
</section>

<section class="institution-panel institution-report-card">
    <h2>Top Performing Programs</h2>
    <ul class="institution-program-rank institution-report-ranking">
        @forelse ($rankedPrograms as $program)
            <li><span>{{ $program->name }}</span><progress aria-label="{{ $program->name }} average impact score" max="100" value="{{ $program->impact_score }}">{{ $percent($program->impact_score) }}</progress><strong>{{ $percent($program->impact_score) }}</strong></li>
        @empty
            <li class="institution-insight-empty">No scored programs for this period.</li>
        @endforelse
    </ul>
    <a class="institution-program-reports" href="{{ route('account.institution.programs.index') }}">View All Programs <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
</section>

<section class="institution-panel institution-report-card" id="available-reports">
    <h2>Available Reports</h2>
    <p class="institution-report-document-period">{{ $rangeLabel }}</p>
    <ul class="institution-report-documents">
        @forelse ($reportMatches as [$type, $name, $description, $tone])
            <li><span class="institution-summary-icon {{ $tone }}"><i class="fa-regular fa-file-lines" aria-hidden="true"></i></span>
                <div><a href="{{ $exportUrl($type) }}">{{ $name }}</a><small>{{ $description }}</small></div>
                <a class="institution-row-action" href="{{ $exportUrl($type) }}" aria-label="Download {{ $name }}"><i class="fa-solid fa-download" aria-hidden="true"></i></a>
            </li>
        @empty
            <li>No reports match this search.</li>
        @endforelse
    </ul>
</section>
