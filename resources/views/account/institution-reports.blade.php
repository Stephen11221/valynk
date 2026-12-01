@extends('layouts.institution')

@section('title', 'Reports & Impact')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    use Illuminate\Support\Arr;

    $title = 'Reports & Impact';
    $indexUrl = route('account.institution.reports.index');
    $exportUrl = fn (string $type = 'overview') => route('account.institution.reports.export', ['report' => $type] + $filters);
    $rangeLabel = $start->format('j M Y').' – '.$end->format('j M Y');
    $compareLabel = $previousStart->format('j M Y').' – '.$previousEnd->format('j M Y');
    $percent = fn ($value) => $value === null ? '—' : number_format($value, 0).'%';
    $delta = static function (string $metric) use ($current, $previous): ?array {
        if ($current[$metric] === null || $previous[$metric] === null || ($metric !== 'impact' && !$previous[$metric])) {
            return null;
        }
        $value = $metric === 'impact'
            ? round($current[$metric] - $previous[$metric], 1)
            : round(100 * ($current[$metric] - $previous[$metric]) / $previous[$metric]);
        return [$value, ($value > 0 ? '+' : '').$value.($metric === 'impact' ? ' pp' : '%')];
    };
    $metrics = [
        ['Total Students', number_format($current['students']), 'user-plus', 'purple', $delta('students')],
        ['Engagements', number_format($current['engagements']), 'circle-check', 'green', $delta('engagements')],
        ['Program Completions', number_format($current['completions']), 'bullseye', 'orange', $delta('completions')],
        ['Average Impact Score', $percent($current['impact']), 'arrow-trend-up', 'blue', $delta('impact')],
        ['Satisfaction Rate', '—', 'thumbs-up', 'purple', null],
        ['Total Spend', '—', 'coins', 'orange', null],
    ];
    $reports = [
        ['overview', 'Impact Overview', 'Key metrics, program performance and stage breakdown.', 'green'],
        ['programs', 'Program Performance Report', 'Enrollments, completed engagements and recorded scores.', 'orange'],
        ['outcomes', 'Outcomes Summary', 'Program completions, participation and session progress.', 'blue'],
    ];
    $reportMatches = array_filter($reports, fn ($report) => mb_stripos($report[1].' '.$report[2], $filters['q'] ?? '') !== false);
    $enteredFrom = old('from', $start->toDateString());
    $enteredTo = old('to', $end->toDateString());
    $showDateFields = $period === 'custom' || $errors->hasAny(['from', 'to']);
@endphp

@section('content')
    <div class="institution-workspace institution-report-workspace">
        @include('account.partials.institution-records-heading', [
            'description' => 'Track performance, measure impact, and make data-driven decisions.',
            'searchLabel' => 'Search reports',
            'searchAnchor' => 'available-reports',
            'dateLabel' => $period === 'custom' ? $rangeLabel : null,
            'defaultMonthLabel' => 'Current month',
        ])
        <div class="institution-report-export"><a class="institution-outline-button" href="{{ $exportUrl() }}"><i class="fa-solid fa-download" aria-hidden="true"></i> Export Report</a></div>
        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">{{ $errors->first() }}</div>
        @endif

        <section class="institution-summary-grid institution-record-metrics institution-report-metrics" aria-label="Impact summary">
            @foreach ($metrics as [$label, $value, $icon, $tone, $change])
                <article>
                    <span class="institution-summary-icon {{ $tone }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span>
                    <div>
                        <small>{{ $label }}</small><strong>{{ $value }}</strong>
                        @if ($change)
                            <p><b @class(['institution-trend-positive' => $change[0] > 0, 'institution-trend-negative' => $change[0] < 0])>{{ $change[1] }}</b> vs. prior period</p>
                        @elseif ($value === '—')
                            <p>No data available</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>

        <div class="institution-report-grid">
            <div class="institution-report-main">
                <section class="institution-panel institution-report-chart-panel" aria-label="Engagement and impact trends">
                    <div class="institution-report-controls">
                        <form method="GET" action="{{ $indexUrl }}" aria-label="Filter by program">
                            @foreach (Arr::except($filters, 'program') as $field => $value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
                            <label class="institution-report-select">
                                <i class="fa-solid fa-link" aria-hidden="true"></i><span class="sr-only">Program</span>
                                <select name="program" onchange="this.form.requestSubmit()">
                                    <option value="">All Programs</option>
                                    @foreach ($programOptions as $programId => $name)
                                        <option value="{{ $programId }}" @selected((int) ($filters['program'] ?? 0) === $programId)>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </form>
                        <nav class="institution-report-periods" aria-label="Reporting period">
                            @foreach (['mtd' => 'MTD', 'qtd' => 'QTD', 'ytd' => 'YTD'] as $preset => $label)
                                <a href="{{ route('account.institution.reports.index', ['period' => $preset] + Arr::except($filters, ['period', 'from', 'to'])) }}"
                                    @if($period === $preset) aria-current="page" @endif title="{{ ['mtd' => 'Month to date', 'qtd' => 'Quarter to date', 'ytd' => 'Year to date'][$preset] }}">{{ $label }}</a>
                            @endforeach
                            <button type="button" id="institution-custom-range-toggle" aria-controls="institution-custom-range" aria-expanded="{{ $showDateFields ? 'true' : 'false' }}">Custom <i class="fa-regular fa-calendar-days" aria-hidden="true"></i></button>
                        </nav>
                    </div>
                    <form class="institution-custom-range" id="institution-custom-range" method="GET" action="{{ $indexUrl }}" @if(!$showDateFields) hidden @endif>
                        @foreach (Arr::except($filters, ['period', 'month', 'from', 'to']) as $field => $value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
                        <input type="hidden" name="period" value="custom">
                        <label>From <input type="date" name="from" required max="{{ $generatedAt->toDateString() }}" value="{{ is_string($enteredFrom) ? $enteredFrom : '' }}"></label>
                        <label>To <input type="date" name="to" required max="{{ $generatedAt->toDateString() }}" value="{{ is_string($enteredTo) ? $enteredTo : '' }}"></label>
                        <button class="institution-outline-button" type="submit">Apply Dates</button>
                    </form>
                    <div class="institution-report-two-up">
                        @include('account.partials.institution-report-chart', [
                            'chartTitle' => 'Engagement Trend', 'series' => $trend, 'kind' => 'trend', 'grain' => $trendGrain,
                            'grainField' => 'trend_grain', 'hasData' => $current['engagements'] || $previous['engagements'],
                        ])
                        @include('account.partials.institution-report-chart', [
                            'chartTitle' => 'Impact Score Over Time', 'series' => $scores, 'kind' => 'score', 'grain' => $scoreGrain,
                            'grainField' => 'score_grain', 'hasData' => $current['impact'] !== null,
                        ])
                    </div>
                </section>
                <div class="institution-report-two-up institution-report-lower">
                    <section class="institution-panel institution-report-card">
                        <h2>Program Performance</h2>
                        <div class="institution-table-scroll" role="region" aria-label="Program performance" tabindex="0">
                            <table class="institution-record-table institution-performance-table">
                                <thead><tr><th scope="col">Program</th><th scope="col">Enrolled</th><th scope="col">Completed Engagements</th><th scope="col">Completion Rate</th><th scope="col">Avg. Impact Score</th></tr></thead>
                                <tbody>
                                    @forelse ($programPerformance->take(5) as $program)
                                        <tr><th scope="row">{{ $program->name }}</th><td>{{ number_format($program->students_count) }}</td><td>{{ number_format($program->completed_total) }}</td>
                                            <td>{{ $program->engagement_total ? $percent(100 * $program->completed_total / $program->engagement_total) : '—' }}</td><td>{{ $percent($program->impact_score) }}</td></tr>
                                    @empty
                                        <tr><td colspan="5" class="institution-table-empty">No program records available.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <a class="institution-outline-button institution-report-action" href="{{ $exportUrl('programs') }}">Download Program Report <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
                    </section>
                    <section class="institution-panel institution-report-card">
                        <h2>Outcomes Summary</h2>
                        <ul class="institution-report-outcomes">
                            @foreach ([
                                ['Average Recorded Engagement Score', $percent($current['impact']), 'circle-check', 'green'],
                                ['Average Student Participation', $percent($current['participation']), 'arrow-trend-up', 'blue'],
                                ['Sessions Completed', $current['sessions_completed'] === null ? '—' : number_format($current['sessions_completed']).' / '.number_format($current['sessions_planned']), 'star', 'orange'],
                                ['Programs Completed', number_format($current['completions']), 'calendar-check', 'purple'],
                            ] as [$label, $value, $icon, $tone])
                                <li><span class="institution-summary-icon {{ $tone }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span><div><small>{{ $label }}</small><strong>{{ $value }}</strong></div></li>
                            @endforeach
                        </ul>
                        <a class="institution-outline-button institution-report-action" href="{{ $exportUrl('outcomes') }}">Download Outcomes Report <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
                    </section>
                </div>
            </div>

            <aside class="institution-report-side" aria-label="Breakdowns and downloads">
                @include('account.partials.institution-report-breakdowns')
            </aside>
        </div>
        <p class="institution-report-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Impact scores come from recorded engagement scores. Generated {{ $generatedAt->format('j M Y, g:i A') }} EAT.</p>
    </div>
    <script src="{{ asset('js/institution-impact-charts.js') }}?v={{ filemtime(public_path('js/institution-impact-charts.js')) }}" defer></script>
@endsection
