@php($business = $profile?->business ?? [])
<div class="provider-content-grid">
    <section class="provider-panel">
        <h2>Account and privacy</h2>
        <p>{{ $user->email }}</p>
        <a class="provider-text-link" href="{{ route('account.profile.edit') }}">Edit account details →</a>
        <form class="provider-form provider-section-gap" method="POST" action="{{ route('account.provider.settings.update') }}">
            @csrf @method('PUT')
            <label class="provider-checkbox"><input type="hidden" name="login_alerts" value="0"><input type="checkbox" name="login_alerts" value="1" @checked($business['login_alerts'] ?? false)> Notify me in VALYNK when I sign in</label>
            <label class="provider-checkbox"><input type="hidden" name="show_gallery" value="0"><input type="checkbox" name="show_gallery" value="1" @checked($business['show_gallery'] ?? true)> Show my gallery in the provider directory</label>
            <button class="provider-action" type="submit">Save preferences</button>
        </form>
    </section>
    <section class="provider-panel">
        <h2>Account security</h2>
        <form class="provider-form" method="POST" action="{{ route('account.provider.settings.password') }}">
            @csrf @method('PUT')
            <label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
            <label>New password<input type="password" name="password" autocomplete="new-password" minlength="12" required></label>
            <label>Confirm new password<input type="password" name="password_confirmation" autocomplete="new-password" minlength="12" required></label>
            <button class="provider-action secondary" type="submit">Change password</button>
        </form>
        <p class="provider-note">Two-factor authentication is unavailable in this installation.</p>
    </section>
</div>
<section class="provider-panel provider-section-gap">
    <h2>Active sessions</h2>
    @if (!$sessionsAvailable)<p class="provider-note">This installation shows your current session. Device management requires database-backed sessions.</p>@endif
    @foreach ($sessions as $session)
        <article class="provider-record">
            <div><h3>{{ $session['device'] }} · {{ $session['browser'] }}</h3><p>{{ $session['ip'] }} · {{ $session['last_activity']->format('j M Y, H:i') }} EAT</p></div>
            @if ($session['current'])
                <span class="provider-status-pill active">Current session</span>
            @elseif ($sessionsAvailable)
                <form method="POST" action="{{ route('account.provider.settings.sessions.revoke', $session['handle']) }}">@csrf @method('DELETE')<button class="provider-action secondary" type="submit">Sign out this device</button></form>
            @endif
        </article>
    @endforeach
    @if ($sessionsAvailable && $sessions->count() > 1)
        <form class="provider-section-gap" method="POST" action="{{ route('account.provider.settings.sessions.others') }}">@csrf @method('DELETE')<button class="provider-action secondary" type="submit">Sign out other devices</button></form>
    @endif
</section>
<section class="provider-panel provider-section-gap">
    <h2>Connected payout account</h2>
    <p>{{ isset($business['payout_last4']) ? 'Account ending in '.$business['payout_last4'] : 'No payout account on file.' }} Automated account linking is unavailable.</p>
    <a class="provider-text-link" href="{{ route('account.provider.section', 'earnings') }}">View earnings →</a>
</section>
