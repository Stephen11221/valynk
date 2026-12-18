@if ($section === 'programs')
    @php($discover = request('view') === 'catalogue')
    <div class="tabs">
        <a class="btn {{ $discover ? '' : 'primary' }}" href="{{ route('development.workspace', ['programs', 'child' => request()->integer('child') ?: null]) }}">My enrolments</a>
        <a class="btn {{ $discover ? 'primary' : '' }}" href="{{ route('development.workspace', ['programs', 'view' => 'catalogue', 'child' => request()->integer('child') ?: null]) }}">Program catalogue</a>
    </div>
@endif
@if ($section === 'programs' && $discover)
    <div class="program-grid">
        @forelse ($catalogue as $key => $program)
            <article class="card program">
                <h2>{{ $program['title'] }}</h2>
                <p>{{ $program['description'] }}</p>
                <button type="button" data-open-dialog="program-{{ $key }}">Explore program</button>
                <details>
                    <summary>View program</summary>
                    <p>{{ $program['age_range'] ?? '' }}</p>
                    <ul>
                        @foreach ($program['highlights'] ?? [] as $highlight)
                            <li>{{ $highlight }}</li>
                        @endforeach
                    </ul>
                    @foreach ($children as $child)
                        @if (($child->solution ?? 'performance-confidence') === $key)
                            <a class="btn" href="{{ route('development.journey', $child) }}">Review {{ $child->name }}’s journey</a>
                        @endif
                    @endforeach
                    <a class="btn primary" href="{{ route('development.workspace', ['children', 'add' => 1, 'solution' => $key]) }}">Add a child &amp; start assessment</a>
                </details>
                <dialog id="program-{{ $key }}" aria-labelledby="program-title-{{ $key }}">
                    <h2 id="program-title-{{ $key }}">{{ $program['title'] }}</h2>
                    <p>{{ $program['description'] }}</p>
                    @if (!empty($program['age_range']))
                        <p>{{ $program['age_range'] }}</p>
                    @endif
                    @if (!empty($program['highlights']))
                        <ul>
                            @foreach ($program['highlights'] as $highlight)
                                <li>{{ $highlight }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <p>Assessment and eligibility review precede booking. No confirmed dates or fees are shown.</p>
                    <div class="dialog-actions">
                        <button type="button" data-close-dialog>Close</button>
                        <a class="btn primary" href="{{ route('development.workspace', ['assessments', 'child' => request()->integer('child') ?: null, 'solution' => $key]) }}">Start assessment</a>
                    </div>
                </dialog>
            </article>
        @empty
            <p>No published programs available.</p>
        @endforelse
    </div>
@elseif ($section === 'reports')
    <div class="summary-counts"><span>Submitted {{ $reports->count() }}</span><span>Children {{ $reports->pluck('development_child_id')->unique()->count() }}</span></div>
    <div class="row"><p>Only submitted assessments with recorded consent appear here.</p><a class="btn" href="{{ route('development.sample') }}">View sample report</a></div>
    @forelse ($reports as $report)
        <article class="card">
            <h2>{{ $children->find($report->development_child_id)->name }}</h2>
            <p>Submitted {{ $report->consented_at->format('j M Y') }}</p>
            <a class="btn primary" href="{{ route('development.report', $report) }}">View report</a>
            @if (is_array(data_get($report->answers, 'development_sections')))
                <a class="btn" href="{{ route('development.report.download', [$report, 'report']) }}">Download PDF</a>
                <a class="btn" href="{{ route('development.report.plan', $report) }}">Development plan</a>
            @endif
            <a class="btn" href="{{ route('development.matches', $report) }}">Recommendations</a>
        </article>
    @empty
        <section class="card"><h2>No submitted reports yet</h2><p>Complete an assessment and review consent to generate a report.</p><a class="btn primary" href="{{ route('development.workspace', 'assessments') }}">Go to assessments</a></section>
    @endforelse
@else
    @if ($section === 'programs')
        <section class="hero row">
            <div><h2>Discover programs</h2><p>Choose support based on your child’s needs and interests.</p></div>
            <a class="btn primary" href="{{ route('development.workspace', ['programs', 'view' => 'catalogue', 'child' => request()->integer('child') ?: null]) }}">Explore programs</a>
        </section>
    @endif
    @forelse ($children as $child)
        @php($assessment = $child->assessments->first())
        <article class="card">
            <div class="row">
                <div>
                    <h2>{{ $child->name }}</h2>
                    <p>{{ $catalogue[$child->solution ?? 'performance-confidence']['title'] ?? 'Child development' }}</p>
                    <p>{{ $assessment?->consented_at ? 'Assessment submitted' : ($assessment ? 'Assessment in progress' : 'Ready to start') }}</p>
                </div>
                @if ($assessment?->consented_at)
                    <a class="btn primary" href="{{ $section === 'assessments' ? route('development.report', $assessment) : route('development.matches', $assessment) }}">{{ $section === 'assessments' ? 'View report' : 'Recommended programs' }}</a>
                @else
                    <a class="btn primary" href="{{ route('development.journey', $child) }}">{{ $assessment ? 'Continue' : 'Start' }} assessment</a>
                @endif
            </div>
            @if ($section === 'programs')
                @foreach ($connections->where('development_child_id', $child->id) as $record)
                    <div class="line"><span>{{ $record->provider->service }} · {{ $record->status }}</span><a href="{{ route('development.workspace', 'participation') }}#connection-{{ $record->id }}">View participation →</a></div>
                @endforeach
            @elseif (is_array($answers = data_get($assessment?->answers, 'development_sections')))
                <label>{{ count($answers) }} of 12 questions answered <progress value="{{ count($answers) }}" max="12"></progress></label>
            @endif
        </article>
    @empty
        <section class="card"><h2>Start with a child profile</h2><p>Your child’s profile connects their assessment, report and recommendations.</p><a class="btn primary" href="{{ route('development.workspace', ['children', 'add' => 1]) }}">Add a child</a></section>
    @endforelse
@endif
