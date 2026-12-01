<section class="provider-panel">
    <header class="provider-panel-heading">
        <div><h2>Request #{{ $match->id }}</h2><p>{{ $match->provider_saved_at ? 'Saved to your matches' : 'Connection request' }}</p></div>
        <a href="{{ route('account.provider.section', 'matches') }}">Back to Matches →</a>
    </header>
    <div class="provider-evidence-grid">
        @foreach ($evidence as $label => $lines)
            <section class="provider-evidence-card">
                <h3>{{ $label }}</h3>
                <ul>@foreach ($lines as $line)<li>{{ $line }}</li>@endforeach</ul>
            </section>
        @endforeach
    </div>
    <div class="provider-page-actions">
        <form method="POST" action="{{ route('account.provider.matches.update', $match) }}">
            @csrf @method('PATCH')
            <button class="provider-action secondary" name="action" value="{{ $match->provider_saved_at ? 'unsave' : 'save' }}">{{ $match->provider_saved_at ? 'Remove from Saved' : 'Save match' }}</button>
        </form>
        @if ($match->status === 'Requested')
            <form method="POST" action="{{ route('account.provider.matches.update', $match) }}">
                @csrf @method('PATCH')
                <button class="provider-action secondary" name="action" value="decline">Decline request</button>
            </form>
        @elseif (in_array($match->status, \App\Models\DevelopmentConnection::ENGAGEMENT_STATES, true))
            <a class="provider-action" href="{{ route('account.provider.engagements.show', $match) }}">Open engagement</a>
        @endif
    </div>
    @if ($match->status === 'Requested' && $profile->isVerified())
        <form class="provider-form provider-section-gap" method="POST" action="{{ route('account.provider.matches.update', $match) }}">
            @csrf @method('PATCH')
            <label>Scope agreed with the client<textarea name="scope" maxlength="2000" required rows="4">{{ is_string(old('scope')) ? old('scope') : '' }}</textarea></label>
            <button class="provider-action" name="action" value="accept">Accept &amp; open engagement</button>
        </form>
    @elseif ($match->status === 'Requested')
        <p class="provider-note">Verification is required before accepting a request.</p>
    @endif
</section>
