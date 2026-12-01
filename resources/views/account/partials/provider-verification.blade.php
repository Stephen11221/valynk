@php($steps = $profile?->verification_steps ?? [])
<ol class="provider-verification-steps" aria-label="Application progress">
    @foreach (\App\Models\ProviderProfile::VERIFICATION_STEPS as $stage => $label)
        <li @class(['complete' => isset($steps[$stage]) || ($stage === 'approved' && $profile?->isVerified())])>
            <span class="provider-step-icon" aria-hidden="true">{{ $loop->iteration }}</span>
            <strong>{{ $label }}</strong>
            <span>{{ isset($steps[$stage]) ? \Carbon\CarbonImmutable::parse($steps[$stage])->timezone('Africa/Nairobi')->format('j M Y') : ($stage === 'approved' && $profile?->isVerified() ? 'Verified' : 'Awaiting completion') }}</span>
        </li>
    @endforeach
</ol>
<div class="provider-content-grid">
    <section class="provider-panel">
        <h2>{{ $profile?->isVerified() ? 'You are an approved and verified provider' : 'Verification summary' }}</h2>
        <dl class="provider-details">
            <div><dt>Review status</dt><dd>{{ $profile?->verification ?? 'Not Verified' }}</dd></div>
            <div><dt>Approval</dt><dd>{{ $profile?->status ?? 'Pending' }}</dd></div>
            <div><dt>Category</dt><dd>{{ $profile?->category ?: 'Not set' }}</dd></div>
        </dl>
        @if ($profile?->verification_feedback)<p class="provider-copy-block">{{ $profile->verification_feedback }}</p>@endif
        @if ($profile?->isVerified())
            @if ($certificate = $documents->get('certificate')?->firstWhere('review_status', 'Approved'))
                <a class="provider-action" href="{{ route('account.provider.documents.download', $certificate) }}">Download certificate</a>
            @else
                <p class="provider-note">Your certificate will appear here after VALYNK issues it.</p>
            @endif
        @elseif ($profile?->verification === 'Under Review' && isset($steps['submitted']))
            <p class="provider-note">VALYNK is reviewing your submission. Check Documents for review feedback.</p>
        @else
            <form method="POST" action="{{ route('account.provider.verification.submit') }}">
                @csrf
                <button class="provider-action" type="submit">Submit verification</button>
            </form>
        @endif
    </section>
    <section class="provider-panel">
        <h2>Required for review</h2>
        <dl class="provider-details">
            <div><dt>Required profile information</dt><dd>{{ $completion['percent'] }}% complete</dd></div>
            @foreach (\App\Models\ProviderProfile::REQUIRED_DOCUMENTS as $type)
                <div><dt>{{ \App\Models\ProviderDocument::TYPES[$type] }}</dt><dd>{{ $documents->get($type)?->first()?->review_status ?? 'Upload needed' }}</dd></div>
            @endforeach
        </dl>
        <div class="provider-page-actions">
            <a class="provider-action secondary" href="{{ route('account.provider.section', 'profile') }}">Update profile</a>
            <a class="provider-action secondary" href="{{ route('account.provider.section', 'documents') }}">Manage documents</a>
        </div>
    </section>
</div>
