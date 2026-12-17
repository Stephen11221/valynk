@extends('layouts.organisation')

@section('title', 'Organisation Profile')
@section('workspace')
    <section class="school-panel school-form-panel">
        <p class="org-label">{{ $profile ? 'Profile & settings' : 'Organisation onboarding · Step 2 of 3' }}</p>
        <h1>{{ $profile ? 'Organisation Profile' : 'Set Up Your Organisation' }}</h1>
        <p>Enter the details VALYNK should use to contact your organisation about requests.</p>

        <form class="school-form" method="POST" action="{{ route('organisations.profile.update') }}">
            @csrf
            @method('PUT')
            <label for="org-name">Organisation name</label>
            <input id="org-name" name="name" value="{{ old('name', $profile?->name) }}" maxlength="180" required>
            <label for="org-type">Organisation type</label>
            <select id="org-type" name="type" required>
                <option value="">Select type</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" @selected(old('type', $profile?->type) === $type)>{{ $type }}</option>
                @endforeach
            </select>
            <label for="org-location">Location</label>
            <input id="org-location" name="location" value="{{ old('location', $profile?->location ?? auth()->user()->location) }}" maxlength="120" required>
            <label for="org-email">Organisation contact email</label>
            <input id="org-email" name="contact_email" type="email" value="{{ old('contact_email', $profile?->contact_email ?? auth()->user()->email) }}" maxlength="255" required>
            <button class="school-button" type="submit">Save Organisation Profile</button>
        </form>
    </section>
@endsection
