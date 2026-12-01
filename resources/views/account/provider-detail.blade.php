@extends('layouts.account')

@php
    $heading = match ($section) {
        'opportunity' => $opportunity->title,
        'engagement' => 'Engagement #'.$engagement->id,
        'appointment' => $record ? 'Appointment details' : 'Schedule a session',
        'invoice' => 'Invoice '.$record->reference,
    };
    $backUrl = match ($section) {
        'opportunity' => route('account.provider.opportunities'),
        'engagement' => route('account.provider.section', 'engagements'),
        'appointment' => route('account.provider.section', 'appointments'),
        'invoice' => route('account.provider.section', 'earnings'),
    };
    $storedValue = function (string $key, mixed $fallback = ''): mixed {
        $value = old($key, $fallback);

        return is_scalar($value) || is_null($value) ? $value : $fallback;
    };
@endphp

@section('title', $heading)

@section('content')
    <div class="provider-workspace provider-reference">
        <a class="provider-text-link" href="{{ $backUrl }}">← Back to {{ match ($section) {'opportunity' => 'Opportunities', 'engagement' => 'Engagements', 'appointment' => 'Appointments', 'invoice' => 'Earnings'} }}</a>
        @include('account.partials.status')
        @if ($errors->any())
            <div class="provider-feedback" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <header class="provider-page-heading provider-section-gap">
            <div><h1>{{ $heading }}</h1></div>
            @if ($section === 'invoice')
                <a class="provider-action" href="{{ route('account.provider.invoices.pdf', $record) }}">Download PDF</a>
            @endif
        </header>
        @switch($section)
            @case('opportunity')
                <div class="provider-content-grid">
                    <section class="provider-panel">
                        <h2>{{ $opportunity->organisation }}</h2>
                        <dl class="provider-details">
                            <div><dt>Category</dt><dd>{{ $opportunity->category }}</dd></div>
                            <div><dt>Delivery</dt><dd>{{ $opportunity->delivery_mode }} @if ($opportunity->location) · {{ $opportunity->location }} @endif</dd></div>
                            <div><dt>Age group</dt><dd>{{ $opportunity->age_group ?: 'To be confirmed' }}</dd></div>
                            <div><dt>Deadline</dt><dd>{{ $opportunity->deadline_at ? $opportunity->deadline_at->timezone('Africa/Nairobi')->format('j M Y, H:i').' EAT' : 'No listed deadline' }}</dd></div>
                        </dl>
                        <h3>Opportunity</h3><p class="provider-copy-block">{{ $opportunity->description }}</p>
                        <h3>Requirements</h3><p class="provider-copy-block">{{ $opportunity->requirements }}</p>
                    </section>
                    <section class="provider-panel">
                        <h2>Your application</h2>
                        @if ($application)
                            <p><span class="provider-status-pill {{ str($application->status)->slug() }}">{{ $application->status }}</span></p>
                            <p class="provider-copy-block">{{ $application->statement }}</p>
                            @if ($application->development_connection_id)
                                <a class="provider-action secondary" href="{{ route('account.provider.engagements.show', $application->development_connection_id) }}">Open linked engagement</a>
                            @endif
                        @elseif (!$opportunity->isOpen())
                            <p>Applications for this opportunity are closed.</p>
                        @elseif (!$user->providerProfile?->isVerified())
                            <p>Complete verification before applying.</p>
                            <a class="provider-text-link" href="{{ route('account.provider.section', 'verification') }}">View verification →</a>
                        @else
                            <form class="provider-form" method="POST" action="{{ route('account.provider.opportunities.apply', $opportunity) }}">
                                @csrf
                                <label>Explain how you meet the requirements<textarea required name="statement" rows="6" minlength="20" maxlength="3000">{{ $storedValue('statement') }}</textarea></label>
                                <button class="provider-action" type="submit">Submit application</button>
                            </form>
                        @endif
                    </section>
                </div>
                @break
            @case('engagement')
                <div class="provider-content-grid">
                    <section class="provider-panel">
                        <h2>{{ $engagement->client->name }}</h2>
                        <dl class="provider-details">
                            <div><dt>Status</dt><dd><span class="provider-status-pill {{ str($engagement->status)->slug() }}">{{ $engagement->status }}</span></dd></div>
                            <div><dt>Start date</dt><dd>{{ $engagement->engagement_started_at?->timezone('Africa/Nairobi')->format('j M Y') ?? 'Not recorded' }}</dd></div>
                            <div><dt>Progress</dt><dd>{{ $engagement->completed_sessions_count }} of {{ $engagement->planned_sessions_count }} recorded sessions completed</dd></div>
                        </dl>
                        <h3>Agreed scope</h3>
                        <p class="provider-copy-block">{{ $engagement->engagement_scope ?: 'Scope was not recorded for this engagement.' }}</p>
                        <div class="provider-page-actions">
                            <a class="provider-action secondary" href="{{ route('account.provider.evidence', $engagement) }}">View match evidence</a>
                            @foreach ($engagement->providerApplications as $application)
                                <a class="provider-action secondary" href="{{ route('account.provider.opportunities.show', $application->opportunity) }}">{{ $application->opportunity->title }}</a>
                            @endforeach
                            <form method="POST" action="{{ route('account.provider.engagements.conversation', $engagement) }}">@csrf
                                <button class="provider-action secondary" type="submit">Open client conversation</button>
                            </form>
                        </div>
                    </section>
                    <section class="provider-panel">
                        <h2>Manage engagement</h2>
                        @if (in_array($engagement->status, \App\Models\DevelopmentConnection::SCHEDULABLE_STATES, true))
                            <a class="provider-action" href="{{ route('account.provider.appointments.create', ['engagement' => $engagement->id]) }}">Schedule a session</a>
                        @endif
                        @php
                            $actions = match ($engagement->status) {
                                'Accepted', 'Upcoming' => ['active' => 'Start engagement', 'hold' => 'Put on hold', 'cancel' => 'Cancel engagement'],
                                'Active', 'In Progress' => ['complete' => 'Mark complete', 'hold' => 'Put on hold', 'cancel' => 'Cancel engagement'],
                                'On Hold' => ['active' => 'Resume engagement', 'cancel' => 'Cancel engagement'],
                                default => [],
                            };
                        @endphp
                        @if ($actions)
                            <form class="provider-page-actions" method="POST" action="{{ route('account.provider.matches.update', $engagement) }}">
                                @csrf @method('PATCH')
                                @foreach ($actions as $value => $label)<button class="provider-action secondary" type="submit" name="action" value="{{ $value }}">{{ $label }}</button>@endforeach
                            </form>
                        @else
                            <p>This engagement is closed.</p>
                        @endif
                    </section>
                </div>
                <section class="provider-panel provider-section-gap">
                    <h2>Related appointments</h2>
                    @forelse ($sessions as $session)
                        @include('account.partials.provider-appointment-row')
                    @empty
                        <p class="provider-empty-inline">No sessions have been scheduled for this engagement.</p>
                    @endforelse
                    {{ $sessions->links() }}
                </section>
                @break
            @case('appointment')
                <section class="provider-panel provider-narrow">
                    @if ($record)
                        <p><span class="provider-status-pill {{ str($record->status)->slug() }}">{{ $record->status }}</span> · <a class="provider-text-link" href="{{ route('account.provider.engagements.show', $record->development_connection_id) }}">Engagement #{{ $record->development_connection_id }}</a></p>
                    @endif
                    @if (!$record && $engagements->isEmpty())
                        <p class="provider-empty-inline">Accept a request and open its engagement to schedule sessions.</p>
                        <a class="provider-text-link" href="{{ route('account.provider.section', 'matches') }}">View matches →</a>
                    @elseif ($record && $record->status !== 'Scheduled')
                        <h2>{{ $record->title }}</h2>
                        <p>{{ $record->starts_at->timezone('Africa/Nairobi')->format('j M Y, H:i') }} EAT · {{ $record->venue }}</p>
                    @else
                        <form class="provider-form provider-section-gap" method="POST" action="{{ $record ? route('account.provider.appointments.update', $record) : route('account.provider.appointments.store') }}">
                            @csrf @if ($record) @method('PUT') @endif
                            @if (!$record)
                                <label>Engagement and participant<select name="development_connection_id" required><option value="">Select an engagement</option>
                                    @foreach ($engagements as $engagement)
                                        <option value="{{ $engagement->id }}" @selected((string) $storedValue('development_connection_id', request()->integer('engagement')) === (string) $engagement->id)>#{{ $engagement->id }} · {{ $engagement->client->name }}</option>
                                    @endforeach
                                </select></label>
                            @endif
                            <label>Session title<input name="title" maxlength="150" required value="{{ $storedValue('title', $record?->title) }}"></label>
                            <label>Service<select name="service"><option value="">Primary service</option>
                                @foreach ($services as $service)
                                    <option @selected($storedValue('service', $record?->service) === $service)>{{ $service }}</option>
                                @endforeach
                            </select></label>
                            <div class="provider-field-row">
                                <label>Starts (EAT)<input type="datetime-local" name="starts_at" required value="{{ $storedValue('starts_at', $record?->starts_at->timezone('Africa/Nairobi')->format('Y-m-d\TH:i')) }}"></label>
                                <label>Ends (EAT)<input type="datetime-local" name="ends_at" required value="{{ $storedValue('ends_at', $record?->ends_at->timezone('Africa/Nairobi')->format('Y-m-d\TH:i')) }}"></label>
                            </div>
                            <label>Delivery mode<select name="delivery_mode">@foreach (\App\Models\ProviderOpportunity::MODES as $mode)<option @selected($storedValue('delivery_mode', $record?->delivery_mode) === $mode)>{{ $mode }}</option>@endforeach</select></label>
                            <label>Location or HTTPS meeting link<input name="venue" maxlength="255" required value="{{ $storedValue('venue', $record?->venue) }}"></label>
                            <button class="provider-action" type="submit">{{ $record ? 'Save schedule' : 'Schedule session' }}</button>
                        </form>
                    @endif
                    @if ($record?->status === 'Scheduled')
                        <form class="provider-page-actions" method="POST" action="{{ route('account.provider.appointments.status', $record) }}">@csrf @method('PATCH')
                            @if ($record->ends_at->isPast())<button class="provider-action secondary" name="status" value="Completed">Mark delivered</button>@endif
                            <button class="provider-action secondary" name="status" value="Cancelled">Cancel session</button>
                        </form>
                    @endif
                </section>
                @break
            @case('invoice')
                <div class="provider-content-grid">
                    <section class="provider-panel">
                        <h2>{{ $record->client }}</h2>
                        <p class="provider-copy-block">{{ $record->description }}</p>
                        <dl class="provider-details">
                            <div><dt>Issued</dt><dd>{{ $record->issued_on->format('j M Y') }}</dd></div>
                            <div><dt>Due</dt><dd>{{ $record->due_on->format('j M Y') }}</dd></div>
                            <div><dt>Total</dt><dd>{{ \App\Services\ProviderPortalMetrics::money($record->amount_cents) }}</dd></div>
                            <div><dt>Paid</dt><dd>{{ \App\Services\ProviderPortalMetrics::money($record->paidCents()) }}</dd></div>
                            <div><dt>Balance</dt><dd>{{ \App\Services\ProviderPortalMetrics::money($record->balanceCents()) }}</dd></div>
                            <div><dt>Status</dt><dd><span class="provider-status-pill {{ str($record->paymentStatus())->slug() }}">{{ $record->paymentStatus() }}</span></dd></div>
                        </dl>
                    </section>
                    <section class="provider-panel">
                        <h2>Recorded payments</h2>
                        @forelse ($record->payments as $payment)
                            <article class="provider-record">
                                <div><h3>{{ $payment->reference }}</h3><p>{{ $payment->method }} · {{ $payment->received_at->timezone('Africa/Nairobi')->format('j M Y') }}</p></div>
                                <strong>{{ \App\Services\ProviderPortalMetrics::money($payment->amount_cents) }}</strong>
                            </article>
                        @empty
                            <p class="provider-empty-inline">No payments recorded against this invoice.</p>
                        @endforelse
                    </section>
                </div>
                @break
        @endswitch
    </div>
@endsection
