@php
    $details = $profile?->learning_profile ?? [];
    $recover = old('profile_id') === (string) ($profile?->id ?? 'new');
    $value = fn (string $key, mixed $default = '') => $recover ? old($key) : ($details[$key] ?? $default);
@endphp
<form class="profile-edit" method="post" action="{{ $profile ? route('development.workspace.profile', $profile) : route('development.workspace.children.store') }}" data-learning-profile>
    @csrf
    @if ($profile) @method('PATCH') @endif
    <input type="hidden" name="profile_id" value="{{ $profile?->id ?? 'new' }}">
    @if ($profile)
        <strong>{{ $catalogue[$profile->solution]['title'] ?? 'Child development' }}</strong>
    @else
        <label>Preferred program
            <select name="solution" required>
                <option value="">Select a program</option>
                @foreach ($catalogue as $key => $program)
                    <option value="{{ $key }}" @selected($value('solution', $solution) === $key)>{{ $program['title'] }}</option>
                @endforeach
            </select>
        </label>
    @endif
    <div class="split">
        <label>Child’s preferred name<input name="name" required maxlength="120" value="{{ $value('name', $profile?->name) }}"></label>
        <label>Date of birth (ages 5–18)<input name="birth_date" type="date" required min="{{ today()->subYears(19)->addDay()->toDateString() }}" max="{{ today()->subYears(5)->toDateString() }}" value="{{ $value('birth_date') }}"></label>
        <label>Country of residence<input name="country" required maxlength="100" value="{{ $value('country', $user->location) }}"></label>
        @foreach ([
            'relationship' => ['Relationship to child', ['Parent', 'Legal guardian', 'Other authorised caregiver']],
            'education' => ['Education status', ['In formal education', 'Home education', 'Alternative education', 'Not currently enrolled']],
            'curriculum' => ['Curriculum / education system', array_keys(config('development.curricula'))],
        ] as $field => [$label, $options])
            <label>{{ $label }}
                <select name="{{ $field }}" required>
                    <option value="">Select an option</option>
                    @foreach ($options as $option)<option @selected($value($field) === $option)>{{ $option }}</option>@endforeach
                </select>
            </label>
        @endforeach
        <label>Grade / developmental stage
            <select name="grade" required>
                <option value="">Select a stage</option>
                @foreach (config('development.curricula') as $curriculum => $stages)
                    <optgroup label="{{ $curriculum }}">
                        @foreach ($stages as $stage)
                            <option @selected($value('curriculum') === $curriculum && $value('grade', $profile?->grade) === $stage)>{{ $stage }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </label>
        <label>School or institution (optional)<input name="school" maxlength="150" value="{{ $value('school', $profile?->school) }}"></label>
        <label>Preferred language<input name="language" required maxlength="80" value="{{ $value('language') }}"></label>
    </div>
    <label>Accessibility or learning support (optional)<textarea name="support_notes" maxlength="500">{{ $value('support_notes', $profile?->support_notes) }}</textarea></label>
    <label class="confirm"><input name="guardian" type="checkbox" value="1" required> I confirm I am authorised to manage this child’s profile.</label>
    <div class="row">
        <a href="{{ route('development.workspace', 'children') }}">Cancel</a>
        <button class="primary">Save child profile</button>
    </div>
</form>
