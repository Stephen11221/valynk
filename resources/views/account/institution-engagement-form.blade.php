@extends('layouts.institution')

@php
    use App\Models\InstitutionEngagement;

    $title = $record->exists ? 'Edit Engagement' : 'Track Engagement';
    $indexUrl = route('account.institution.engagements.index');
    $fields = [
        'institution_program_id' => ['Program', 'select', $programOptions, true],
        'status' => ['Status', 'select', array_combine(InstitutionEngagement::STATUSES, InstitutionEngagement::STATUSES), true],
        'starts_on' => ['Start date', 'date', null, true],
        'next_session_on' => ['Next session', 'date', null, false],
        'health' => ['Engagement health', 'select', array_combine(InstitutionEngagement::HEALTH, InstitutionEngagement::HEALTH), false],
    ];
    $insightFields = [
        'score' => ['Engagement score (%)', 'number', 100],
        'participation_rate' => ['Student participation (%)', 'number', 100],
        'sessions_completed' => ['Sessions completed', 'number', 10000],
        'sessions_planned' => ['Sessions planned', 'number', 10000],
    ];
@endphp

@section('title', $title)
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@section('content')
    <div class="institution-workspace">
        <header class="institution-page-heading institution-records-heading">
            <div class="institution-heading-label">
                <button class="institution-menu-toggle" type="button" aria-label="Open institution navigation" aria-expanded="false" aria-controls="institution-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
                <div><h1>{{ $title }}</h1>@if ($record->exists)<p>{{ $record->reference() }}</p>@endif</div>
            </div>
            <a class="institution-outline-button" href="{{ $indexUrl }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Engagements</a>
        </header>
        <section class="institution-panel institution-record-editor" aria-label="{{ $title }}">
            @if ($programOptions->isEmpty())
                <p class="mb-4">Add a program before tracking its engagement.</p>
                <a class="institution-primary-button" href="{{ route('account.institution.programs.create') }}">Add Program</a>
            @else
                @if ($errors->any())
                    <p role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">Review the highlighted fields.</p>
                @endif
                <form method="POST" action="{{ $record->exists ? route('account.institution.engagements.update', $record) : route('account.institution.engagements.store') }}">
                    @csrf
                    @if ($record->exists) @method('PUT') @endif
                    <div class="institution-editor-fields">
                        @foreach ($fields as $field => [$label, $type, $constraint, $required])
                            @include('account.partials.institution-record-field')
                        @endforeach
                    </div>
                    <fieldset class="institution-editor-match">
                        <legend>Engagement Insights</legend>
                        <p>Enter progress measures when available. Enter both session counts together.</p>
                        <div class="institution-editor-fields">
                            @foreach ($insightFields as $field => [$label, $type, $constraint])
                                @include('account.partials.institution-record-field', ['required' => false])
                            @endforeach
                        </div>
                    </fieldset>
                    <div class="institution-editor-actions">
                        <button class="institution-primary-button" type="submit">{{ $record->exists ? 'Save Changes' : 'Track Engagement' }}</button>
                        <a class="institution-outline-button" href="{{ $indexUrl }}">Cancel</a>
                    </div>
                </form>
            @endif
        </section>
    </div>
@endsection
