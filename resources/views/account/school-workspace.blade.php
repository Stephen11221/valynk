@extends('layouts.institution')

@section('title', 'School Workspace')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/schools.css') }}">
@endpush

@section('content')
    <div class="school-workspace">
        <header class="school-dashboard-hero">
            <div>
                <p class="school-eyebrow">School Workspace</p>
                <h1>{{ $school->name }}</h1>
                <p>{{ $school->county }} · {{ \App\Models\SchoolProfile::LEVELS[$school->level] }}</p>
            </div>
            <a class="school-button" href="{{ route('account.institution.school.profile.edit') }}">Edit School Profile</a>
        </header>

        @if (session('status')) <p class="school-notice" role="status">{{ session('status') }}</p> @endif

        <dl class="school-metrics" aria-label="All-time school totals">
            @foreach ($metrics as $label => $total)
                <div class="school-panel"><dt>{{ $label }}</dt><dd>{{ $total }}</dd></div>
            @endforeach
        </dl>

        <section class="school-section" aria-labelledby="school-request-programme">
            <h2 id="school-request-programme">Request a programme</h2>
            <div class="school-actions">
                @foreach ($pathways as $key => $item)
                    <a class="school-button school-button-secondary" href="{{ route('account.institution.school.requests.create', $key) }}">
                        <i class="fa-solid fa-{{ $item['icon'] }}" aria-hidden="true"></i> {{ $item['title'] }}
                    </a>
                @endforeach
            </div>
        </section>

        <section class="school-section" aria-labelledby="school-requests-heading">
            <h2 id="school-requests-heading">Programme requests</h2>
            <nav class="school-tabs" aria-label="Filter programme requests">
                <a href="{{ route('account.institution.school.index') }}" @if(!$pathway) aria-current="page" @endif>All</a>
                @foreach ($pathways as $key => $item)
                    <a href="{{ route('account.institution.school.index', ['pathway' => $key]) }}" @if($pathway === $key) aria-current="page" @endif>{{ $item['title'] }}</a>
                @endforeach
            </nav>

            <div class="school-list">
                @forelse ($programmeRequests as $record)
                    <article class="school-panel school-list-item">
                        <div>
                            <h3><a href="{{ route('account.institution.school.requests.show', $record) }}">{{ $record->title }}</a></h3>
                            <p>{{ $pathways[$record->pathway]['title'] }} · {{ $record->created_at->timezone('Africa/Nairobi')->format('j M Y') }}</p>
                        </div>
                        <span class="school-badge">{{ \App\Models\SchoolProgrammeRequest::STATUSES[$record->status] }}</span>
                    </article>
                @empty
                    <p class="school-panel">There are no requests for this selection.</p>
                @endforelse
            </div>
            {{ $programmeRequests->links() }}
        </section>

        <section class="school-section" aria-labelledby="school-tools-heading">
            <h2 id="school-tools-heading">School tools</h2>
            <div class="school-actions">
                @can('manage-admin')
                    <a class="school-link" href="{{ route('admin.school-requests.index') }}">Review School Requests</a>
                @else
                    <a class="school-link" href="{{ route('account.institution.engagements.index') }}">Engagements</a>
                    <a class="school-link" href="{{ route('account.institution.referrals.index') }}">Learner Referrals</a>
                    <a class="school-link" href="{{ route('account.institution.reports.index') }}">Development Reports</a>
                    <a class="school-link" href="{{ route('account.institution.notifications.index') }}">Notifications</a>
                    <a class="school-link" href="{{ route('account.institution.messages.index', ['thread' => 'support']) }}">Support</a>
                    <a class="school-link" href="{{ route('masterclasses.dashboard') }}">Group Impact Pass</a>
                @endcan
            </div>
        </section>
    </div>
@endsection
