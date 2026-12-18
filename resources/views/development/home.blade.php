@extends(auth()->user()?->can('use-family-workspace') ? 'development.workspace.flow' : 'layouts.account')
@section('title', $showProgrammes ? 'Development Programmes' : 'My Children')
@section('body-class', 'development-flow')
@push('styles')
    @include('development.partials.flow-styles')
@endpush
@section('content')
<div class="development-screen">
    <div class="development-heading">
        <div><h1>{{ $showProgrammes ? 'Development Programmes' : 'My Children' }}</h1><p>{{ $showProgrammes ? 'Find recommended programmes and review saved enquiries for each child.' : 'Manage each child’s profile, assessment and programme enquiries.' }}</p></div>
        <a class="development-action" href="{{ $showProgrammes && $children->isNotEmpty() ? route('development.home') : route('development.child', ['flow' => 'development']) }}">{{ $showProgrammes && $children->isNotEmpty() ? 'Go to My Children' : '+ Add a Child' }}</a>
    </div>
    @can('use-family-workspace')
        <a class="development-action secondary" href="{{ route('development.workspace') }}">Open Family Workspace →</a>
    @endcan
    @if (session('status'))
        <p class="development-notice" role="status">{{ session('status') }}</p>
    @endif
    <div class="development-pair">
        @forelse ($children as $child)
            @php
                $latest = $child->assessments->sortByDesc('id')->first();
                $reviewed = $latest?->consented_at;
                $sectionAnswers = data_get($latest?->answers, 'development_sections');
                $enquiry = data_get($latest?->answers, 'programme_enquiry');
            @endphp
            <article class="development-card">
                <div class="development-profile"><div>@include('development.partials.profile-summary', ['child' => $child])</div></div>
                <p><strong>Assessment:</strong> {{ $reviewed ? 'Submitted' : (is_array($sectionAnswers) && count($sectionAnswers) ? count($sectionAnswers).' of 12 questions answered' : ($latest?->step > 1 ? 'In progress' : 'Ready to start')) }}</p>
                @if ($reviewed && $enquiry)
                    <p><strong>{{ data_get($enquiry, 'requested_at') ? 'Programme enquiry saved' : 'Programme enquiry in progress' }}</strong></p>
                @endif
                <div class="development-actions">
                    @if ($reviewed)
                        @unless($showProgrammes)
                            <a class="development-action" href="{{ route('development.report', $latest) }}">View Report →</a>
                        @endunless
                        <a class="development-action {{ $showProgrammes ? '' : 'secondary' }}" href="{{ route('development.matches', $latest) }}">Recommended Programmes</a>
                        @if ($enquiry)
                            <a class="development-action secondary" href="{{ route('development.enquiry', [$latest, data_get($enquiry, 'requested_at') ? 'confirmation' : 'selection']) }}">View Programme Enquiry</a>
                        @endif
                    @else
                        <a class="development-action" href="{{ route('development.journey', $child) }}">{{ $latest?->step > 1 || ! empty($sectionAnswers) ? 'Continue Assessment' : 'Start Assessment' }} →</a>
                    @endif
                </div>
            </article>
        @empty
            <section class="development-card"><h2>Your family journey starts here</h2><p>Add your child to begin an assessment.</p></section>
        @endforelse
    </div>
    <div class="development-actions">
        <a class="development-action secondary" href="{{ route('development.bookings') }}">Bookings &amp; Connections</a>
        <a class="development-action secondary" href="{{ route('development.sample') }}">View Sample Report</a>
    </div>
</div>
@endsection
