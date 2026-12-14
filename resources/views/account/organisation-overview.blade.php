@extends('layouts.organisation')

@section('title', 'Organisation Workspace')
@section('workspace')
    <header class="school-dashboard-hero">
        <div>
            <p class="school-eyebrow">Organisation Workspace</p>
            <h1>{{ $profile->name }}</h1>
            <p>{{ $profile->type }} · {{ $profile->location }}</p>
        </div>
        <a class="school-button" href="{{ route('organisations.modules.create', 'sponsorships') }}">New Sponsorship Request</a>
    </header>

    <dl class="school-metrics" aria-label="Request totals">
        @foreach (\App\Models\OrganisationRequest::STATUSES as $status => $label)
            <div class="school-panel"><dt>{{ $label }}</dt><dd><strong>{{ $totals[$status] ?? 0 }}</strong></dd></div>
        @endforeach
    </dl>

    <section class="school-section" aria-labelledby="org-recent-heading">
        <h2 id="org-recent-heading">Recent requests</h2>
        @include('account.partials.organisation-request-list', ['records' => $records])
    </section>
@endsection
