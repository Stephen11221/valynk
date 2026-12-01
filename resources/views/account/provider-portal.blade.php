@extends('layouts.account')

@php
    [$heading, $description] = match ($section) {
        'verification' => ['Application & Verification', 'Track the review and verification status of your provider account.'],
        'profile' => ['Profile & Services', 'Manage the business details and services families see.'],
        'opportunities' => ['All Opportunities', 'Review incoming connection requests for your services.'],
        'matches' => ['Matches Dashboard', 'Track your connection requests and see the evidence recorded for each one.'],
        'evidence' => ['Match Evidence Report', 'Review the information VALYNK recorded for this connection request.'],
        'engagements' => ['Active Engagements', 'Track connections that have progressed to an engagement.'],
        'appointments' => ['Appointments', 'Check your provider calendar. All dates follow East Africa Time.'],
        'messages' => ['Messages', 'Read and reply to conversations with the VALYNK support team.'],
        'earnings' => ['Earnings & Invoices', 'Review your provider earnings, invoices and payment history in KES.'],
        'documents' => ['Documents & Compliance', 'Upload and manage your provider documents.'],
        'notifications' => ['Notifications', 'See recent match requests and replies from VALYNK support.'],
        'settings' => ['Settings & Security', 'Manage your account, password and sign-in.'],
        'reports' => ['Reports & Impact', 'Review activity recorded for your provider profile.'],
    };
    $approval = $profile?->status ?? 'Pending';
    $verification = $profile?->verification ?? 'Not Verified';
    $isApproved = $approval === 'Approved';
    $isVerified = $verification === 'Verified';
@endphp

@section('title', $heading)

@if ($section === 'messages')
    @section('hide-floating-chat', 'true')
@endif

@section('content')
    <div class="provider-workspace provider-reference">
        @include('account.partials.status')
        <header class="provider-page-heading">
            <div><h1>{{ $heading }}</h1><p>{{ $description }}</p></div>
            @if ($section === 'profile')
                <a class="provider-action" href="{{ route('account.profile.edit') }}"><i class="fa-solid fa-pen" aria-hidden="true"></i> Edit Profile</a>
            @elseif ($section === 'evidence')
                <a class="provider-action" href="{{ route('account.provider.evidence.download', $match) }}"><i class="fa-solid fa-download" aria-hidden="true"></i> Download Report</a>
            @endif
        </header>

        @switch($section)
            @case('opportunities')
            @case('matches')
            @case('engagements')
                @include('account.partials.provider-requests')
                @break

            @case('verification')
                <ol class="provider-verification-steps" aria-label="Application progress">
                    @foreach ([
                        ['address-card', 'Provider profile', $profile ? 'Profile created' : 'Details needed', (bool) $profile],
                        ['clipboard-check', 'Application review', $approval, $isApproved],
                        ['shield-halved', 'Verification', $verification, $isVerified],
                    ] as [$icon, $label, $value, $complete])
                        <li @class(['complete' => $complete])>
                            <span class="provider-step-icon"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span>
                            <strong>{{ $label }}</strong><span>{{ $value }}</span>
                        </li>
                    @endforeach
                </ol>
                <div class="provider-content-grid">
                    <section class="provider-panel">
                        <h2>{{ $isApproved && $isVerified ? 'You are an approved and verified provider' : 'Your current review status' }}</h2>
                        <p>VALYNK manages application approval and verification. Check this page for your current status.</p>
                        <div class="provider-page-actions">
                            <a class="provider-action" href="{{ route('account.provider.section', 'profile') }}">View Profile</a>
                            <a class="provider-action secondary" href="{{ route('account.provider.opportunities') }}">Go to Opportunities</a>
                        </div>
                    </section>
                    <section class="provider-panel">
                        <h2>Verification summary</h2>
                        <dl class="provider-details">
                            <div><dt>Provider name</dt><dd>{{ $user->name }}</dd></div>
                            <div><dt>Category</dt><dd>{{ $profile?->category ?: 'Unspecified' }}</dd></div>
                            <div><dt>Approval</dt><dd>{{ $approval }}</dd></div>
                            <div><dt>Verification</dt><dd>{{ $verification }}</dd></div>
                        </dl>
                        <a class="provider-text-link" href="{{ route('account.provider.section', 'documents') }}">View compliance documents →</a>
                    </section>
                </div>
                @break

            @case('profile')
                @php
                    $profileFields = [
                        'Provider name' => $user->name, 'Email' => $user->email, 'Phone' => $user->phone,
                        'Location' => $user->location, 'Service' => $profile?->service, 'Category' => $profile?->category,
                    ];
                    $profilePercent = (int) round(100 * count(array_filter($profileFields, fn ($field) => filled($field))) / count($profileFields));
                @endphp
                <nav class="provider-tabs" aria-label="Profile sections">
                    <a href="#business-profile">Business Profile</a>
                    <a href="#services-offered">Services Offered</a>
                    <a href="{{ route('account.provider.section', 'documents') }}">Credentials</a>
                </nav>
                <div class="provider-content-grid">
                    <div class="provider-main-column">
                        <section class="provider-panel" id="business-profile">
                            <div class="provider-profile-card">
                                <span class="provider-avatar">{{ mb_substr($user->name, 0, 1) }}</span>
                                <div class="provider-profile-copy"><h2>{{ $user->name }}</h2><p>{{ $profile?->category ?: 'Category not set' }}</p><p>{{ $user->location ?: 'Location not set' }}</p></div>
                                <span class="provider-status-pill {{ $isVerified ? 'verified' : 'not-verified' }}">{{ $verification }}</span>
                            </div>
                            <dl class="provider-details">
                                @foreach (array_slice($profileFields, 1, 3) as $label => $value)
                                    <div><dt>{{ $label }}</dt><dd>{{ $value ?: 'Not set' }}</dd></div>
                                @endforeach
                            </dl>
                        </section>
                        <section class="provider-panel" id="services-offered">
                            <h2>Services offered</h2>
                            @if ($profile?->service)
                                <p>{{ $profile->service }}</p>
                            @else
                                <p>Add a service to help families understand what you offer.</p>
                            @endif
                            <a class="provider-text-link" href="{{ route('account.profile.edit') }}">Update service details →</a>
                        </section>
                    </div>
                    <section class="provider-panel">
                        <h2>Profile completion</h2>
                        <strong class="provider-large-number">{{ $profilePercent }}%</strong>
                        <progress class="provider-meter" max="100" value="{{ $profilePercent }}" aria-label="Profile completion"></progress>
                        <ul class="provider-checklist">
                            @foreach ($profileFields as $label => $value)
                                <li><i class="fa-{{ filled($value) ? 'solid fa-circle-check' : 'regular fa-circle' }}" aria-hidden="true"></i>{{ $label }} <small>{{ filled($value) ? 'Added' : 'Missing' }}</small></li>
                            @endforeach
                        </ul>
                    </section>
                </div>
                @break

            @case('evidence')
                <a class="provider-text-link provider-back-link" href="{{ route('account.provider.section', 'matches') }}">← Back to Matches</a>
                <div class="provider-content-grid">
                    <section class="provider-panel">
                        <h2>Request #{{ $match->id }}</h2>
                        <dl class="provider-details">
                            <div><dt>Status</dt><dd>{{ $match->status }}</dd></div>
                            <div><dt>Received</dt><dd>{{ $match->created_at->timezone('Africa/Nairobi')->format('j M Y, H:i') }} EAT</dd></div>
                            <div><dt>Current service</dt><dd>{{ $profile?->service ?: 'Unspecified' }}</dd></div>
                            <div><dt>Current category</dt><dd>{{ $profile?->category ?: 'Unspecified' }}</dd></div>
                        </dl>
                    </section>
                    <section class="provider-panel">
                        <h2>How this request was created</h2>
                        <p>A family selected your provider profile and submitted a connection request. This record does not include an automated compatibility score.</p>
                        <p>Family and child details are private.</p>
                    </section>
                </div>
                @break

            @case('appointments')
                <div class="provider-content-grid">
                    <section class="provider-panel">
                        <header class="provider-panel-heading"><div><h2>Upcoming Appointments</h2></div></header>
                        <div class="provider-empty-inline"><i class="fa-regular fa-calendar" aria-hidden="true"></i><div><strong>No appointments scheduled</strong><p>Use Messages if you need help coordinating with VALYNK.</p></div></div>
                        <a class="provider-text-link" href="{{ route('account.provider.section', 'messages') }}">Open Messages →</a>
                    </section>
                    <section class="provider-panel">
                        <div class="provider-calendar-heading">
                            <a href="{{ route('account.provider.section', ['section' => 'appointments', 'month' => $month->subMonth()->format('Y-m')]) }}" aria-label="Previous month">‹</a>
                            <h2>{{ $month->format('F Y') }}</h2>
                            <a href="{{ route('account.provider.section', ['section' => 'appointments', 'month' => $month->addMonth()->format('Y-m')]) }}" aria-label="Next month">›</a>
                        </div>
                        <table class="provider-calendar">
                            <thead><tr>@foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)<th scope="col">{{ $day }}</th>@endforeach</tr></thead>
                            <tbody>
                                @foreach (array_chunk(range(1 - ($month->dayOfWeekIso - 1), 7 * (int) ceil(($month->daysInMonth + $month->dayOfWeekIso - 1) / 7) - $month->dayOfWeekIso + 1), 7) as $week)
                                    <tr>@foreach ($week as $day)<td>@if ($day >= 1 && $day <= $month->daysInMonth)<time datetime="{{ $month->day($day)->toDateString() }}" @if ($month->day($day)->isToday()) aria-current="date" @endif>{{ $day }}</time>@endif</td>@endforeach</tr>
                                @endforeach
                            </tbody>
                        </table>
                    </section>
                </div>
                @break

            @case('messages')
                @include('account.partials.support-chat', ['floating' => false, 'feedUrl' => route('account.chat.index'), 'sendUrl' => route('account.chat.store'), 'chatTitle' => 'VALYNK Support', 'isSupport' => false])
                @break

            @case('earnings')
                <div class="provider-stat-grid provider-finance">
                    @foreach (['Total earnings', 'Paid', 'Pending', 'Invoices'] as $label)
                        <article><div><small>{{ $label }}</small><strong>—</strong></div></article>
                    @endforeach
                </div>
                <section class="provider-panel">
                    <h2>Recent invoices</h2>
                    <div class="provider-empty-inline"><i class="fa-solid fa-file-invoice" aria-hidden="true"></i><div><strong>No invoices on file</strong><p>Ask VALYNK Support about a payment or invoice.</p></div></div>
                    <a class="provider-text-link" href="{{ route('account.provider.section', 'messages') }}">Contact VALYNK Support →</a>
                </section>
                @break

            @case('documents')
                <div class="provider-content-grid">
                    <section class="provider-panel">
                        <h2>Uploaded documents</h2>
                        @forelse ($documents as $document)
                            <article class="provider-record">
                                <span class="provider-request-icon"><i class="fa-regular fa-file" aria-hidden="true"></i></span>
                                <div><h3>{{ $documentTypes[$document->type] ?? 'Other' }}</h3><p>{{ $document->name }}</p><small>Uploaded {{ $document->created_at->format('j M Y') }}</small></div>
                                <a class="provider-action secondary" href="{{ route('account.provider.documents.download', $document) }}">Download</a>
                            </article>
                        @empty
                            <div class="provider-empty-inline"><i class="fa-regular fa-folder-open" aria-hidden="true"></i><div><strong>No documents uploaded</strong><p>Upload documents for your provider account here.</p></div></div>
                        @endforelse
                        {{ $documents->links() }}
                    </section>
                    <section class="provider-panel provider-upload">
                        <h2>Upload Document</h2>
                        <p>PDF, JPG or PNG, up to {{ round($uploadLimitKb / 1024, 1) }} MB.</p>
                        <form class="provider-form" action="{{ route('account.provider.documents.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label>Document type<select name="type" required><option value="">Select a type</option>@foreach ($documentTypes as $key => $label)<option value="{{ $key }}" @selected(old('type') === $key)>{{ $label }}</option>@endforeach</select></label>
                            @error('type')<p class="provider-error" role="alert">{{ $message }}</p>@enderror
                            <label>File<input name="document" type="file" accept=".pdf,.jpg,.jpeg,.png" required></label>
                            @error('document')<p class="provider-error" role="alert">{{ $message }}</p>@enderror
                            <button class="provider-action" type="submit"><i class="fa-solid fa-upload" aria-hidden="true"></i> Upload</button>
                        </form>
                    </section>
                </div>
                @break

            @case('notifications')
                <section class="provider-panel">
                    <h2>Recent activity</h2>
                    @forelse ($notifications as $notification)
                        <a class="provider-record provider-activity" href="{{ $notification['url'] }}">
                            <span class="provider-request-icon"><i class="fa-solid fa-{{ $notification['icon'] }}" aria-hidden="true"></i></span>
                            <div><h3>{{ $notification['label'] }}</h3><small>{{ $notification['time']->timezone('Africa/Nairobi')->format('j M Y, H:i') }} EAT</small></div>
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </a>
                    @empty
                        <div class="provider-empty-inline"><i class="fa-regular fa-bell" aria-hidden="true"></i><strong>No recent activity</strong></div>
                    @endforelse
                </section>
                @break

            @case('settings')
                <section class="provider-panel">
                    <h2>Account and security</h2>
                    <div class="provider-record"><span class="provider-request-icon"><i class="fa-regular fa-user" aria-hidden="true"></i></span><div><h3>Account details</h3><p>{{ $user->email }}</p></div><a class="provider-action secondary" href="{{ route('account.profile.edit') }}">Edit Account</a></div>
                    <div class="provider-record"><span class="provider-request-icon"><i class="fa-solid fa-lock" aria-hidden="true"></i></span><div><h3>Change password</h3><p>Confirm your current password to update it.</p></div><a class="provider-action secondary" href="{{ route('account.profile.edit') }}#account-security">Update Password</a></div>
                    <div class="provider-record"><span class="provider-request-icon"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i></span><div><h3>Current session</h3><p>Sign out on this device.</p></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="provider-action secondary" type="submit">Sign Out</button></form></div>
                </section>
                @break

            @case('reports')
                <div class="provider-stat-grid">
                    @foreach (['Match requests' => $statusCounts->sum(), 'Awaiting follow-up' => $statusCounts->get('Requested', 0), 'Completed engagements' => $statusCounts->get('Completed', 0)] as $label => $count)
                        <article><span class="provider-stat-icon purple"><i class="fa-solid fa-chart-column" aria-hidden="true"></i></span><div><small>{{ $label }}</small><strong>{{ $count }}</strong></div></article>
                    @endforeach
                </div>
                <section class="provider-panel">
                    <h2>Match activity by status</h2>
                    @forelse ($statusCounts as $label => $count)
                        <div class="provider-report-row"><span>{{ $label }}</span><progress class="provider-meter" max="{{ $statusCounts->max() }}" value="{{ $count }}" aria-label="{{ $label }}"></progress><strong>{{ $count }}</strong></div>
                    @empty
                        <div class="provider-empty-inline"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><strong>No match activity to report yet</strong></div>
                    @endforelse
                </section>
                @break
        @endswitch
    </div>
@endsection
