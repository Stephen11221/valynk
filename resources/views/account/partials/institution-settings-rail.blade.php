<aside class="institution-settings-rail" aria-label="Account details and support">
    <section class="institution-panel institution-settings-card">
        <header><h2>Organization Information</h2><a class="institution-settings-text-link" href="{{ route('account.institution.settings.index', ['tab' => 'organization']) }}">Edit</a></header>
        <dl class="institution-settings-information">
            @foreach ([
                'Organization Name' => $user->name, 'Organization Type' => $organization['type'] ?? null,
                'Registration Number' => $organization['registration_number'] ?? null, 'Address' => $organization['address'] ?? $user->location,
                'Phone' => $user->phone, 'Email' => $organization['contact_email'] ?? $user->email, 'Website' => $organization['website'] ?? null,
            ] as $label => $value)
                <div><dt>{{ $label }}</dt><dd>{{ filled($value) ? $value : '—' }}</dd></div>
            @endforeach
        </dl>
    </section>
    <section class="institution-panel institution-settings-card">
        <div class="institution-settings-rail-heading"><span class="institution-summary-icon purple"><i class="fa-solid fa-crown" aria-hidden="true"></i></span><div><h2>Subscription Plan</h2><p>No subscription on record.</p></div></div>
        <a class="institution-outline-button institution-settings-rail-action" href="{{ route('account.institution.settings.index', ['tab' => 'billing']) }}">Billing Details <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </section>
    <section class="institution-panel institution-settings-card">
        <h2>System Information</h2>
        <dl class="institution-settings-information">
            <div><dt>Platform</dt><dd>VALYNK</dd></div>
            <div><dt>Portal Time Zone</dt><dd>East Africa Time (EAT)</dd></div>
            <div><dt>Account Type</dt><dd>{{ $user->account_type }}</dd></div>
        </dl>
        <a class="institution-settings-text-link institution-settings-rail-status" href="{{ url('/up') }}">View System Status <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </section>
    <section class="institution-panel institution-settings-card">
        <div class="institution-settings-rail-heading"><span class="institution-summary-icon purple"><i class="fa-solid fa-headset" aria-hidden="true"></i></span><div><h2>Need Assistance?</h2><p>Message the VALYNK support team.</p></div></div>
        <a class="institution-outline-button institution-settings-rail-action" href="{{ $supportUrl }}">Contact Support <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </section>
</aside>
