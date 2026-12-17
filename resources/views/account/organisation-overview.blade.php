@extends('layouts.organisation')

@section('title', 'Organisation Workspace')
@section('workspace')
    <p class="org-label">Executive overview</p>
    <h1 class="org-title">Partnership overview</h1>
    <header class="school-dashboard-hero">
        <div>
            <p class="school-eyebrow">Development partnership</p>
            <h2>{{ $profile->name }}</h2>
            <p>{{ $profile->type }} · {{ $profile->location }}</p>
        </div>
        <div class="school-actions">
            <a class="school-button" href="{{ route('organisations.modules.create', 'sponsorships') }}">New Sponsorship Request</a>
            <a class="school-button school-button-light" href="{{ route('organisations.pages.show', 'impact') }}">Impact reporting</a>
        </div>
    </header>

    <dl class="school-metrics" aria-label="Request totals">
        @foreach (\App\Models\OrganisationRequest::STATUSES as $status => $label)
            <div class="school-panel"><dt>{{ $label }}</dt><dd><strong>{{ $totals[$status] ?? 0 }}</strong></dd></div>
        @endforeach
    </dl>

    <div class="school-pathways">
        <article class="school-panel">
            <i class="fa-solid fa-hand-holding-heart school-icon" aria-hidden="true"></i>
            <h3>Sponsorship workspace</h3>
            <p>Review your funding proposals and finish saved drafts.</p>
            <a class="school-link" href="{{ route('organisations.modules.index', 'sponsorships') }}">View sponsorships</a>
        </article>
        <article class="school-panel">
            <i class="fa-solid fa-bell school-icon" aria-hidden="true"></i>
            <h3>Responses from VALYNK</h3>
            <p>Check feedback and next steps for reviewed requests.</p>
            <a class="school-link" href="{{ route('organisations.pages.show', 'notifications') }}">View notifications</a>
        </article>
    </div>

    <section class="school-section" aria-labelledby="org-recent-heading">
        <h2 id="org-recent-heading">Recent requests</h2>
        @include('account.partials.organisation-request-list', ['records' => $records])
    </section>
@endsection
