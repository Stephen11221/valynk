@extends('layouts.institution')

@section('title', $school ? 'School Profile' : 'Set Up Your School')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/schools.css') }}">
@endpush

@section('content')
    <div class="school-workspace">
        <section class="school-panel school-form-panel" aria-labelledby="school-profile-heading">
            @if($school) <a class="school-link" href="{{ route('account.institution.school.index') }}">← School Workspace</a> @endif
            <h1 id="school-profile-heading">{{ $school ? 'School Profile' : 'Set Up Your School' }}</h1>
            <p>Enter the school details VALYNK should use to coordinate programme requests.</p>
            @if(session('status')) <p class="school-notice" role="status">{{ session('status') }}</p> @endif
            <form class="school-form" method="POST" action="{{ route('account.institution.school.profile.update', ['pathway' => $pathway]) }}">
                @csrf
                @method('PUT')
                <label for="school-name">School name</label>
                <input id="school-name" name="name" value="{{ old('name', $school?->name) }}" maxlength="180" required>
                @error('name') <p class="school-error">{{ $message }}</p> @enderror

                <label for="school-county">County or region</label>
                <input id="school-county" name="county" value="{{ old('county', $school?->county ?? $user->location) }}" maxlength="100" required>
                @error('county') <p class="school-error">{{ $message }}</p> @enderror

                <label for="school-level">School level</label>
                <select id="school-level" name="level" required>
                    <option value="">Select level</option>
                    @foreach ($levels as $value => $label)
                        <option value="{{ $value }}" @selected(old('level', $school?->level) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('level') <p class="school-error">{{ $message }}</p> @enderror

                <label for="school-contact-role">Your role at the school</label>
                <input id="school-contact-role" name="contact_role" value="{{ old('contact_role', $school?->contact_role) }}" maxlength="100" placeholder="e.g. School Director" required>
                @error('contact_role') <p class="school-error">{{ $message }}</p> @enderror

                <button class="school-button" type="submit">Save School Profile</button>
            </form>
        </section>
    </div>
@endsection
