@extends('layouts.institution')

@section('title', 'Settings')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    $title = 'Settings';
    $indexUrl = route('account.institution.settings.index');
    $supportUrl = route('account.institution.messages.index', ['thread' => 'support']);
@endphp

@section('content')
    <div class="institution-workspace institution-settings-workspace">
        @include('account.partials.institution-records-heading', [
            'description' => 'Manage your account, preferences, and system settings.',
            'searchLabel' => 'Search settings', 'showMonth' => false, 'searchAnchor' => 'settings-search-results',
        ])
        @include('account.partials.status')
        @if ($errors->hasAny(['q', 'tab']))<p role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">{{ $errors->first() }}</p>@endif
        <div class="institution-settings-layout">
            <div class="institution-settings-main" id="settings-tab">
                <nav class="institution-panel institution-program-tabs institution-settings-tabs" aria-label="Settings sections">
                    @foreach ($tabs as $key => $label)
                        <a href="{{ $key === 'account' ? $indexUrl : route('account.institution.settings.index', ['tab' => $key]) }}"
                            @if ($tab === $key) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
                @if ($query !== '')
                    <section class="institution-panel institution-settings-card" id="settings-search-results" aria-label="Settings search results">
                        <h2>Search Results</h2>
                        @forelse ($matches as [$label, $targetTab, $anchor])
                            <a class="institution-settings-search-result" href="{{ route('account.institution.settings.index', ['tab' => $targetTab]) }}#{{ $anchor }}">{{ $label }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        @empty
                            <p>No settings match “{{ $query }}”.</p>
                        @endforelse
                    </section>
                @endif
                @switch($tab)
                    @case('account')
                        <div class="institution-settings-cards">
                            @include('account.partials.institution-settings-profile')
                            @include('account.partials.institution-settings-password')
                            @include('account.partials.institution-settings-appearance')
                            @include('account.partials.institution-settings-two-factor')
                        </div>
                        @include('account.partials.institution-settings-sessions', ['showAllSessions' => false])
                        @break
                    @case('organization')
                        @include('account.partials.institution-settings-organization')
                        @break
                    @case('preferences')
                        <div class="institution-settings-cards">
                            @include('account.partials.institution-settings-appearance')
                            <section class="institution-panel institution-settings-card" id="notification-preferences">
                                <h2>Notification Preferences</h2>
                                <ul class="institution-settings-notifications">
                                    @foreach (\App\Notifications\InstitutionActivity::PREFERENCES as $category => $label)
                                        <li><span>{{ $label }}</span><strong>{{ $notificationPreferences[$category] ? 'On' : 'Off' }}</strong></li>
                                    @endforeach
                                </ul>
                                <a class="institution-outline-button" href="{{ route('account.institution.notifications.settings') }}">Manage Notifications <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            </section>
                        </div>
                        @break
                    @case('security')
                        <div class="institution-settings-cards">
                            @include('account.partials.institution-settings-password')
                            @include('account.partials.institution-settings-two-factor')
                        </div>
                        @include('account.partials.institution-settings-sessions', ['showAllSessions' => true])
                        @break
                    @case('roles')
                        <section class="institution-panel institution-settings-card">
                            <h2>Users &amp; Roles</h2>
                            <p>The institution portal is linked to one administrator account.</p>
                            <dl class="institution-settings-information"><div><dt>Account</dt><dd>{{ $user->name }}</dd></div><div><dt>Sign-in email</dt><dd>{{ $user->email }}</dd></div><div><dt>Role</dt><dd>Institution Administrator</dd></div></dl>
                            <a class="institution-outline-button" href="{{ route('account.profile.edit') }}">Edit Profile <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        </section>
                        @break
                    @case('integrations')
                        <section class="institution-panel institution-settings-card">
                            <h2>Integrations</h2>
                            <p>No external services are connected to this institution account.</p>
                            <a class="institution-outline-button mt-3" href="{{ $supportUrl }}">Contact Support <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        </section>
                        @break
                    @case('billing')
                        <section class="institution-panel institution-settings-card">
                            <h2>Billing</h2>
                            <p>No subscription or billing schedule is recorded for this institution.</p>
                            <div class="institution-editor-actions">
                                <a class="institution-outline-button" href="{{ route('account.institution.section', 'payments') }}">View Payments <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                                <a class="institution-outline-button" href="{{ $supportUrl }}">Contact Support</a>
                            </div>
                        </section>
                        @break
                @endswitch
            </div>
            @include('account.partials.institution-settings-rail')
        </div>
    </div>
    <script src="{{ asset('js/institution-settings.js') }}?v={{ filemtime(public_path('js/institution-settings.js')) }}" defer></script>
@endsection
