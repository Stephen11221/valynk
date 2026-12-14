@extends('layouts.organisation')

@section('title', $record->exists ? 'Edit Draft' : 'Create Draft')
@section('workspace')
    <section class="school-panel school-form-panel">
        <a class="school-link" href="{{ route('organisations.modules.index', $module) }}">← {{ $settings['label'] }}</a>
        <h1>{{ $record->exists ? 'Edit' : 'New' }} {{ $settings['record'] }}</h1>
        <p>{{ $settings['description'] }}</p>
        <form class="school-form" method="POST" action="{{ $record->exists ? route('organisations.requests.update', $record) : route('organisations.modules.store', $module) }}">
            @csrf
            @if($record->exists) @method('PUT') @endif
            <label for="org-request-title">Title or reference</label>
            <input id="org-request-title" name="title" value="{{ old('title', $record->title) }}" maxlength="180" required>
            <label for="org-request-description">Request details</label>
            <textarea id="org-request-description" rows="6" name="description" maxlength="3000" aria-describedby="org-request-hint" required>{{ old('description', $record->description) }}</textarea>
            <small id="org-request-hint">Use group-level information. Leave out names, contact details and private assessment information about beneficiaries.</small>
            @isset($settings['quantity'])
                <label for="org-request-quantity">{{ $settings['quantity'] }} (optional)</label>
                <input id="org-request-quantity" type="number" name="quantity" min="1" max="100000" value="{{ old('quantity', $record->quantity) }}">
            @endisset
            <button class="school-button" type="submit">Save Draft</button>
        </form>
    </section>
@endsection
