@extends('layouts.account')

@section('title', 'Provider profile preview')

@section('content')
    <div class="provider-workspace provider-reference">
        <header class="provider-page-heading">
            <div><h1>Directory profile preview</h1><p>{{ $profile?->isVerified() && $profile->is_published && $profile->service_active ? 'Your profile can receive directory requests.' : 'Your profile is not available for directory requests.' }}</p></div>
            <a class="provider-action secondary" href="{{ route('account.provider.section', 'profile') }}">Back to Profile &amp; Services</a>
        </header>
        @include('account.partials.provider-public-card')
    </div>
@endsection
