@extends('layouts.institution')

@section('title', $record->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/schools.css') }}">
@endpush

@section('content')
    <div class="school-workspace">
        <section class="school-panel school-form-panel">
            <a class="school-link" href="{{ route('account.institution.school.index', ['pathway' => $record->pathway]) }}">← Programme Requests</a>
            <h1>{{ $record->title }}</h1>
            <span class="school-badge">{{ $statusLabel }}</span>
            <p class="school-long-text">{{ $record->details }}</p>
            @if($record->group_size) <p>Estimated group size {{ $record->group_size }}</p> @endif
            @if($record->preferred_date) <p>Preferred date {{ $record->preferred_date->format('j M Y') }}</p> @endif

            @if($record->response)
                <h2>Response from VALYNK</h2>
                <p class="school-long-text">{{ $record->response }}</p>
            @endif

            @if($record->status === 'submitted')
                <form method="POST" action="{{ route('account.institution.school.requests.withdraw', $record) }}">
                    @csrf
                    @method('PATCH')
                    <button class="school-button school-button-secondary" type="submit">Withdraw Request</button>
                </form>
            @endif
        </section>
    </div>
@endsection
