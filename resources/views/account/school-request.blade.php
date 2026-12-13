@extends('layouts.institution')

@section('title', 'Request '.$pathwayDetails['title'])

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/schools.css') }}">
@endpush

@section('content')
    <div class="school-workspace">
        <section class="school-panel school-form-panel" aria-labelledby="school-request-heading">
            <a class="school-link" href="{{ route('account.institution.school.index', ['pathway' => $pathway]) }}">← School Workspace</a>
            <h1 id="school-request-heading">Request {{ $pathwayDetails['title'] }}</h1>
            <p>{{ $pathwayDetails['description'] }}</p>
            @if(session('status')) <p class="school-notice" role="status">{{ session('status') }}</p> @endif
            <form class="school-form" method="POST" action="{{ route('account.institution.school.requests.store', $pathway) }}">
                @csrf
                <input type="hidden" name="submission_key" value="{{ $submissionKey }}">
                <label for="request-title">Topic or programme name</label>
                <input id="request-title" name="title" list="school-topics" value="{{ old('title') }}" maxlength="180" required>
                <datalist id="school-topics">
                    @foreach ($pathwayDetails['topics'] as $topic)
                        <option value="{{ $topic }}"></option>
                    @endforeach
                </datalist>
                @error('title') <p class="school-error">{{ $message }}</p> @enderror

                <label for="request-details">What would you like to achieve?</label>
                <textarea id="request-details" name="details" rows="5" maxlength="3000" required aria-describedby="request-hint">{{ old('details') }}</textarea>
                <small id="request-hint">Describe the goals and intended audience. Keep individual learner details in the referrals workspace.</small>
                @error('details') <p class="school-error">{{ $message }}</p> @enderror

                <label for="request-group">Estimated group size (optional)</label>
                <input id="request-group" name="group_size" type="number" min="1" max="100000" value="{{ old('group_size') }}">
                @error('group_size') <p class="school-error">{{ $message }}</p> @enderror

                <label for="request-date">Preferred date (optional)</label>
                <input id="request-date" name="preferred_date" type="date" value="{{ old('preferred_date') }}">
                @error('preferred_date') <p class="school-error">{{ $message }}</p> @enderror

                <p>VALYNK will review your request and reply in your school workspace. Dates and costs are agreed separately.</p>
                <button class="school-button" type="submit">Send Programme Request</button>
            </form>
        </section>
    </div>
@endsection
