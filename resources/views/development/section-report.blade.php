@extends(auth()->user()?->can('use-family-workspace') ? 'development.workspace.flow' : 'layouts.account')
@section('title', 'Development Report')
@section('body-class', 'development-flow')
@push('styles')
    @include('development.partials.flow-styles')
@endpush
@section('content')
<div class="development-screen">
    <nav class="development-breadcrumb" aria-label="Breadcrumb"><a href="{{ (auth()->user()?->can('use-family-workspace') ? route('development.workspace', 'children') : route('development.home')) }}">My Children</a><span>{{ $assessment->child->name }}</span><span>Development Report</span></nav>
    <div class="development-heading">
        <div><p class="development-eyebrow">Complimentary Summary</p><h1>{{ $assessment->child->name }}’s Development Report</h1></div>
        <div class="development-actions">
            <a class="development-action secondary" href="{{ route('development.report.download', [$assessment, 'report']) }}">Download PDF</a>
            <button class="development-action secondary development-print" type="button" onclick="window.print()">Print</button>
        </div>
    </div>
    <p>A snapshot of your observations across mindset, behaviour and learning habits.</p>
    <div class="development-profile">
        <div>@include('development.partials.profile-summary', ['child' => $assessment->child])</div>
        <div><strong>Assessment submitted</strong><time datetime="{{ $assessment->consented_at->toDateString() }}">{{ $assessment->consented_at->timezone('Africa/Nairobi')->format('j F Y') }}</time></div>
    </div>

    <div class="development-pair">
        <section class="development-card development-tint">
            <h2>What’s Working Well</h2>
            <ul class="development-observations">
                @forelse ($report['strengths'] as $item)
                    <li><strong>{{ $item['answer'] }}</strong> {{ $item['question'] }}</li>
                @empty
                    <li>Keep observing everyday situations to identify strengths.</li>
                @endforelse
            </ul>
        </section>
        <section class="development-card development-warm">
            <h2>Key Development Areas</h2>
            <ul class="development-observations">
                @forelse ($report['focus'] as $item)
                    <li><strong>{{ $item['answer'] }}</strong> {{ $item['question'] }}</li>
                @empty
                    <li>There were no lower-frequency responses in the areas you observed.</li>
                @endforelse
            </ul>
        </section>
        <section class="development-card">
            <h2>Assessment Breakdown by Area</h2>
            <div class="development-score-list">
                @foreach ($report['areas'] as $area)
                    <div><strong>{{ $area['title'] }}</strong>
                        @if ($area['observed'])
                            <progress value="{{ $area['score'] }}" max="5" aria-label="{{ $area['title'] }}"></progress>
                            <span>{{ number_format($area['score'], 1) }} / 5 · {{ $area['observed'] }} observed</span>
                        @else
                            <p>No observations yet.</p>
                        @endif
                    </div>
                @endforeach
            </div>
            <p>Scores indicate how often you observed the behaviours. This summary is based on your responses and is not a clinical assessment.</p>
        </section>
        <section class="development-card">
            <h2>Recommended Next Steps</h2>
            <ul class="development-observations">
                @forelse ($report['actions'] as [$focus, $action])
                    <li><strong>{{ $focus }}</strong> {{ $action }}</li>
                @empty
                    <li>Choose one skill to observe and support during the coming weeks.</li>
                @endforelse
            </ul>
        </section>
    </div>
    <div class="development-actions">
        <a class="development-action secondary" href="{{ route('development.sections', [$assessment->child, 4]) }}">Review Responses</a>
        <a class="development-action secondary" href="{{ route('development.report.plan', $assessment) }}">View Starter Plan</a>
        <a class="development-action secondary" href="{{ route('development.plans', ['assessment' => $assessment->id]) }}">Preview Report Packages</a>
        <a class="development-action" href="{{ route('development.matches', $assessment) }}">Explore Recommended Programmes →</a>
    </div>
</div>
@endsection
