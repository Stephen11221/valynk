@extends(auth()->user()?->can('use-family-workspace') ? 'development.workspace.flow' : 'layouts.account')
@section('title', 'Personalised Development Starter Plan')
@section('body-class', 'development-flow')
@push('styles')
    @include('development.partials.flow-styles')
@endpush
@section('content')
<div class="development-screen">
    <div class="development-plan-top">
        <nav class="development-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Homepage</a><a href="{{ (auth()->user()?->can('use-family-workspace') ? route('development.workspace', 'children') : route('development.home')) }}">My Children</a><a href="{{ route('development.report', $assessment) }}">Development Report</a><span>Starter Plan</span></nav>
        <div class="development-heading">
            <div><p class="development-eyebrow">Suggested 12-week plan</p><h1>{{ $assessment->child->name }}’s Personalised Development Starter Plan</h1></div>
            <div class="development-actions">
                <a class="development-action secondary" href="{{ route('development.report.download', [$assessment, 'plan']) }}">Download PDF</a>
                <button class="development-action secondary development-print" type="button" onclick="window.print()">Print</button>
            </div>
        </div>
    </div>
    <div class="development-profile"><div>@include('development.partials.profile-summary', ['child' => $assessment->child])</div><div><strong>Review progress</strong><p>At weeks 6 and 12 after you start</p></div></div>
    <section class="development-card development-warm"><h2>Plan Goal</h2><p>Practise small, repeatable actions in the areas you and your child want to develop. Choose a starting point you can sustain together.</p></section>
    <div class="development-pair">
        <section class="development-card"><h2>Development Focus &amp; Actions at Home</h2>
            <dl class="development-details">
                @forelse ($report['actions'] as [$focus, $action])
                    <div><dt>{{ $focus }}</dt><dd>{{ $action }}</dd></div>
                @empty
                    <div><dt>Choose a starting point</dt><dd>Discuss a skill to practise together or select priorities in the assessment review.</dd></div>
                @endforelse
            </dl>
        </section>
        <section class="development-card development-tint"><h2>Progress &amp; Evaluation</h2><p>At week 6, discuss what is becoming easier and adjust the routine. At week 12, revisit the original priorities and choose the next step together.</p><h2>Your Role as a Parent</h2><p>Set aside time for practice, check in regularly and recognise progress. Discuss additional help with a verified provider if needed.</p></section>
    </div>
    <div class="development-actions"><a class="development-action secondary" href="{{ route('development.report', $assessment) }}">Back to Report</a><a class="development-action" href="{{ route('development.matches', $assessment) }}">Explore Recommended Programmes →</a></div>
</div>
@endsection
