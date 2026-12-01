<section class="institution-panel institution-settings-card" id="change-password">
    <h2>Change Password</h2>
    <form method="POST" action="{{ route('account.institution.settings.password') }}" class="institution-settings-password-form">
        @csrf @method('PUT')
        @foreach ([
            ['current_password', 'Current Password', 'current-password'],
            ['password', 'New Password', 'new-password'],
            ['password_confirmation', 'Confirm New Password', 'new-password'],
        ] as [$field, $label, $autocomplete])
            <div class="institution-settings-password-field">
                <label for="institution-password-{{ $field }}">{{ $label }}</label>
                <div>
                    <input id="institution-password-{{ $field }}" type="password" name="{{ $field }}" required autocomplete="{{ $autocomplete }}"
                        @if ($field !== 'current_password') minlength="12" @endif
                        @if ($errors->changePassword->has($field)) aria-invalid="true" aria-describedby="institution-error-{{ $field }}" @endif>
                    <button type="button" data-password-visibility aria-controls="institution-password-{{ $field }}" aria-label="Show {{ strtolower($label) }}" aria-pressed="false"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
                </div>
                @if ($errors->changePassword->has($field))<p id="institution-error-{{ $field }}" class="institution-field-error">{{ $errors->changePassword->first($field) }}</p>@endif
            </div>
        @endforeach
        <button class="institution-primary-button" type="submit"><i class="fa-solid fa-lock" aria-hidden="true"></i> Update Password</button>
    </form>
</section>
