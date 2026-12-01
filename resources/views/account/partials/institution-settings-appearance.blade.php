<section class="institution-panel institution-settings-card" id="appearance">
    <h2>Account Preferences</h2>
    <div class="institution-settings-preference-row">
        <span class="institution-summary-icon purple"><i class="fa-regular fa-bell" aria-hidden="true"></i></span>
        <div><strong>In-app Notifications</strong><p>Choose which activity appears in your feed.</p></div>
        <a class="institution-settings-text-link" href="{{ route('account.institution.settings.index', ['tab' => 'preferences']) }}#notification-preferences">Manage</a>
    </div>
    <div class="institution-settings-preference-row">
        <span class="institution-summary-icon orange"><i class="fa-solid fa-globe" aria-hidden="true"></i></span>
        <div><strong>Language</strong><p>Dashboard language</p></div><span>{{ app()->getLocale() === 'en' ? 'English' : app()->getLocale() }}</span>
    </div>
    <form method="POST" action="{{ route('account.institution.settings.appearance') }}" class="institution-settings-theme-form">
        @csrf @method('PUT')
        <fieldset class="institution-settings-preference-row">
            <legend class="sr-only">Theme</legend>
            <span class="institution-summary-icon green"><i class="fa-regular fa-moon" aria-hidden="true"></i></span>
            <div><strong>Theme</strong><p>Choose your preferred appearance.</p></div>
            <div class="institution-theme-options">
                @foreach (['light' => ['Light', 'sun'], 'dark' => ['Dark', 'moon'], 'system' => ['System', 'desktop']] as $value => [$label, $icon])
                    <label><input type="radio" name="theme" value="{{ $value }}" @checked($theme === $value) required><span><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>{{ $label }}</span></label>
                @endforeach
            </div>
        </fieldset>
        @if ($errors->appearance->has('theme'))<p class="institution-field-error" role="alert">{{ $errors->appearance->first('theme') }}</p>@endif
        <button type="submit" class="institution-outline-button">Save Appearance</button>
    </form>
</section>
