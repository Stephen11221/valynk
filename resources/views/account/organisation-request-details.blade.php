@extends('layouts.organisation')

@section('title', $record->title)
@section('workspace')
    <article class="school-panel school-form-panel">
        <a class="school-link" href="{{ route('organisations.modules.index', $record->module) }}">← {{ $settings['label'] }}</a>
        <h1>{{ $record->title }}</h1>
        <span class="school-badge">{{ \App\Models\OrganisationRequest::STATUSES[$record->status] }}</span>
        <p class="school-long-text">{{ $record->description }}</p>
        @if($record->quantity && isset($settings['quantity']))
            <p>{{ $settings['quantity'] }} <strong>{{ $record->quantity }}</strong></p>
        @endif

        @if($record->status === 'draft')
            <div class="school-actions">
                <form method="POST" action="{{ route('organisations.requests.submit', $record) }}">
                    @csrf
                    <button class="school-button" type="submit">Submit for Review</button>
                </form>
                <a class="school-button school-button-secondary" href="{{ route('organisations.requests.edit', $record) }}">Edit Draft</a>
                <form method="POST" action="{{ route('organisations.requests.destroy', $record) }}" onsubmit="return confirm('Delete this draft?')">
                    @csrf
                    @method('DELETE')
                    <button class="school-button school-button-secondary" type="submit">Delete Draft</button>
                </form>
            </div>
        @elseif($record->status === 'reviewed')
            <h2>Response from VALYNK</h2>
            <p class="school-long-text">{{ $record->response }}</p>
            @if(!$record->response_read_at)
                <form method="POST" action="{{ route('organisations.requests.read', $record) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="school-button school-button-secondary">Mark as Read</button>
                </form>
            @endif
        @endif
    </article>
@endsection
