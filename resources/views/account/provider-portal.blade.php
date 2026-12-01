@extends('layouts.account')

@php
    [$heading, $description] = match ($section) {
        'verification' => ['Application & Verification', 'Track your application and see what VALYNK needs next.'],
        'profile' => ['Profile & Services', 'Manage the business details, services and prices families see.'],
        'opportunities' => ['All Opportunities', 'Discover eligible opportunities and track your applications.'],
        'matches' => ['Matches Dashboard', 'Review requests and see the matching evidence that was recorded.'],
        'evidence' => ['Match Evidence Report', 'Review the information recorded when this connection was submitted.'],
        'engagements' => ['Active Engagements', 'Track delivery, review your agreed scope and schedule sessions.'],
        'appointments' => ['Appointments', 'Manage sessions with clients. All times are in East Africa Time.'],
        'earnings' => ['Earnings & Invoices', 'Review recorded invoices and incoming payments in Kenyan shillings.'],
        'documents' => ['Documents & Compliance', 'Manage private documents, review feedback and expiry dates.'],
        'notifications' => ['Notifications', 'Review updates for your provider account.'],
        'settings' => ['Settings & Security', 'Manage your account, privacy and sign-in.'],
        'reports' => ['Reports & Impact', 'Review delivery and client outcomes over time.'],
    };
@endphp

@section('title', $heading)

@section('content')
    <div class="provider-workspace provider-reference">
        @include('account.partials.status')
        @if ($errors->any())
            <div class="provider-feedback" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <header class="provider-page-heading">
            <div><h1>{{ $heading }}</h1><p>{{ $description }}</p></div>
            @if ($section === 'profile')
                <a class="provider-action secondary" href="{{ route('account.provider.profile.preview') }}">Preview directory profile</a>
            @elseif ($section === 'evidence')
                <a class="provider-action" href="{{ route('account.provider.evidence.download', $match) }}"><i class="fa-solid fa-download" aria-hidden="true"></i> Download PDF</a>
            @elseif ($section === 'appointments')
                <a class="provider-action" href="{{ route('account.provider.appointments.create') }}">Schedule a session</a>
            @elseif (in_array($section, ['earnings', 'reports'], true))
                @include('account.partials.provider-period')
            @endif
        </header>

        @if (in_array($section, ['matches', 'engagements'], true))
            @include('account.partials.provider-requests')
        @else
            @include('account.partials.provider-'.$section)
        @endif
    </div>
@endsection
