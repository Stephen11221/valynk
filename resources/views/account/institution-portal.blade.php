@extends('layouts.institution')

@section('title', 'Overview')

@section('content')
<div class="institution-workspace">
    <header class="institution-page-heading">
        <div><h1>Overview</h1><p>Your organisation’s account and VALYNK activity.</p></div>
        <a class="institution-primary-button" href="{{ route('schools') }}">Explore school programmes <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </header>

    @include('account.partials.status')

    <section class="institution-summary-grid" aria-label="Institution account summary">
        <article><span class="institution-summary-icon purple"><i class="fa-solid fa-building-columns" aria-hidden="true"></i></span><div><small>Organisation account</small><strong>Active</strong><p>{{ $user->account_type }} account</p></div></article>
        <article><span class="institution-summary-icon green"><i class="fa-solid fa-address-card" aria-hidden="true"></i></span><div><small>Contact details</small><strong>{{ $user->phone && $user->location ? 'Complete' : 'Incomplete' }}</strong><p>Phone and location</p></div></article>
        <article><span class="institution-summary-icon blue"><i class="fa-regular fa-comments" aria-hidden="true"></i></span><div><small>Support messages</small><strong>{{ number_format($supportMessageCount) }}</strong><p>Messages on your account</p></div></article>
        <article><span class="institution-summary-icon orange"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span><div><small>Student records</small><strong>{{ number_format($studentCount) }}</strong><p>Students in your roster</p></div></article>
    </section>

    <div class="institution-overview-grid">
        <section class="institution-panel institution-organization-card">
            <div class="institution-panel-heading"><div><h2>Organization Information</h2><p>Details saved on your institution account.</p></div><a href="{{ route('account.profile.edit') }}">Edit</a></div>
            <dl><div><dt>Organization name</dt><dd>{{ $user->name }}</dd></div><div><dt>Organization type</dt><dd>{{ $user->account_type }}</dd></div><div><dt>Phone</dt><dd>{{ $user->phone ?: 'Not added yet' }}</dd></div><div><dt>Email</dt><dd>{{ $user->email }}</dd></div><div><dt>Location</dt><dd>{{ $user->location ?: 'Not added yet' }}</dd></div></dl>
            <a class="institution-outline-button" href="{{ route('account.profile.edit') }}">Review account details <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </section>
        <section class="institution-panel">
            <div class="institution-panel-heading"><div><h2>Get started</h2><p>Complete these account steps to prepare your institution.</p></div></div>
            <ol class="institution-checklist"><li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span><strong>Institution account created</strong><small>Your account is ready to use.</small></span><b>Complete</b></li><li><i class="{{ $user->phone && $user->location ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}" aria-hidden="true"></i><span><strong>Add contact details</strong><small>Add a phone number and location for your organisation.</small></span><a href="{{ route('account.profile.edit') }}">{{ $user->phone && $user->location ? 'Complete' : 'Update' }}</a></li><li><i class="fa-regular fa-circle" aria-hidden="true"></i><span><strong>Manage your institution roster</strong><small>Add students and track their referrals.</small></span><a href="{{ route('account.institution.students.index') }}">Open roster</a></li></ol>
        </section>
        <section class="institution-panel institution-recent-messages">
            <div class="institution-panel-heading"><div><h2>Recent Support Messages</h2><p>Messages sent from your institution account.</p></div><a href="{{ route('account.institution.messages.index', ['thread' => 'support']) }}">Open messages</a></div>
            @forelse($supportMessages as $message)
                <article><span><i class="fa-regular fa-message" aria-hidden="true"></i></span><div><strong>{{ $message->sender?->is_admin ? 'VALYNK Support' : 'You' }}</strong><p>{{ \Illuminate\Support\Str::limit($message->body, 130) }}</p><small>{{ $message->created_at->format('d M Y, g:i A') }}</small></div></article>
            @empty
                <p class="institution-empty-inline">No support messages yet. Contact the VALYNK team if you need help setting up your institution.</p>
            @endforelse
            <a class="institution-primary-button" href="{{ route('account.institution.messages.index') }}">Open messages <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </section>
        <section class="institution-panel institution-quick-links">
            <div class="institution-panel-heading"><div><h2>Institution tools</h2><p>Open a section in your portal.</p></div></div>
            <a href="{{ route('account.institution.students.index') }}"><i class="fa-solid fa-people-group" aria-hidden="true"></i><span><strong>Student records</strong><small>Institution roster</small></span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a href="{{ route('account.institution.programs.index') }}"><i class="fa-solid fa-book-open" aria-hidden="true"></i><span><strong>Programs</strong><small>Support initiatives</small></span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a href="{{ route('account.institution.reports.index') }}"><i class="fa-solid fa-chart-line" aria-hidden="true"></i><span><strong>Reports &amp; Impact</strong><small>Organisation outcomes</small></span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </section>
    </div>
</div>
@endsection
