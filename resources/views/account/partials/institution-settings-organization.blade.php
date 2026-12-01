<section class="institution-panel institution-settings-card" id="organization-form">
    <h2>Organization Information</h2>
    <p>Edit organization details. Use your profile to update the account name and phone.</p>
    <form method="POST" action="{{ route('account.institution.settings.organization') }}" class="mt-4">
        @csrf @method('PUT')
        <div class="institution-editor-fields">
            @foreach ([
                'type' => ['Organization type', 'text', 100], 'registration_number' => ['Registration number', 'text', 100],
                'address' => ['Address', 'text', 255], 'contact_email' => ['Contact email', 'email', 255],
                'website' => ['Website', 'url', 255],
            ] as $field => [$label, $type, $maximum])
                @php($value = old($field, $organization[$field] ?? ''))
                <label class="institution-editor-field"><span>{{ $label }}</span>
                    <input type="{{ $type }}" name="{{ $field }}" maxlength="{{ $maximum }}" value="{{ is_string($value) ? $value : '' }}">
                    @if ($errors->organization->has($field))<small class="institution-field-error">{{ $errors->organization->first($field) }}</small>@endif
                </label>
            @endforeach
        </div>
        <div class="institution-editor-actions">
            <button type="submit" class="institution-primary-button">Save Organization</button>
            <a class="institution-outline-button" href="{{ route('account.profile.edit') }}">Edit Profile</a>
        </div>
    </form>
</section>
