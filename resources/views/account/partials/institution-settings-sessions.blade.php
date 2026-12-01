<section class="institution-panel institution-settings-card" id="sessions">
    <h2>Session Management</h2>
    <p>{{ $sessionManagement ? 'Manage the devices signed in to your account.' : 'This device is the only session visible in the current setup.' }}</p>
    @if ($errors->sessions->any())<p class="institution-field-error" role="alert">{{ $errors->sessions->first() }}</p>@endif
    <div class="institution-table-scroll" role="region" aria-label="Active sessions" tabindex="0">
        <table class="institution-record-table institution-settings-session-table">
            <thead><tr><th scope="col">Device</th><th scope="col">IP Address</th><th scope="col">Last Active</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead>
            <tbody>
                @foreach ($showAllSessions ? $activeSessions : $activeSessions->take(3) as $session)
                    <tr>
                        <th scope="row">
                            <span class="institution-settings-session-device"><span class="institution-summary-icon blue"><i class="fa-solid fa-{{ $session['icon'] }}" aria-hidden="true"></i></span>
                                <span>{{ $session['device'] }} · {{ $session['browser'] }} @if($session['current'])<small>This Device</small>@endif</span></span>
                        </th>
                        <td>{{ $session['ip'] }}</td>
                        <td>@if($session['current']) Active now @else <time datetime="{{ $session['last_activity']->toAtomString() }}">{{ $session['last_activity']->diffForHumans() }}</time> @endif</td>
                        <td><span class="institution-record-badge" data-value="active">{{ $session['current'] ? 'Current Session' : 'Active' }}</span></td>
                        <td>
                            @if ($session['handle'])
                                <details class="institution-settings-session-action">
                                    <summary class="institution-outline-button">Log Out</summary>
                                    <form action="{{ route('account.institution.settings.sessions.revoke', $session['handle']) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <label>Current password<input type="password" name="current_password" required autocomplete="current-password"></label>
                                        <button class="institution-primary-button" type="submit">Confirm Log Out</button>
                                    </form>
                                </details>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($sessionManagement && $activeSessions->count() > 1)
        <div class="institution-settings-session-controls">
            <details class="institution-settings-session-action">
                <summary class="institution-outline-button"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Log Out All Other Sessions</summary>
                <form action="{{ route('account.institution.settings.sessions.others') }}" method="POST">
                    @csrf @method('DELETE')
                    <label>Current password<input type="password" name="current_password" required autocomplete="current-password"></label>
                    <button class="institution-primary-button" type="submit">Confirm Log Out</button>
                </form>
            </details>
            @unless ($showAllSessions)
                <a class="institution-settings-text-link" href="{{ route('account.institution.settings.index', ['tab' => 'security']) }}#sessions">View All Sessions <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            @endunless
        </div>
    @endif
</section>
