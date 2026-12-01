@extends('layouts.institution')

@php
    use App\Models\InstitutionReferral;
    use App\Models\InstitutionStudent;

    $isStudent = $section === 'students';
    $title = $isStudent ? ($record->exists ? 'Edit Student' : 'Add Student') : ($record->exists ? 'Edit Referral' : 'New Referral');
    $routePrefix = 'account.institution.'.$section;
    $fields = $isStudent ? [
        'name' => ['Student name', 'text', 255],
        'student_number' => ['Student number', 'text', 50],
        'grade' => ['Grade', 'text', 30],
        'stage' => ['Stage', 'select', array_combine(InstitutionStudent::STAGES, InstitutionStudent::STAGES)],
        'age' => ['Age', 'number', 120],
        'gender' => ['Gender', 'select', array_combine(InstitutionStudent::GENDERS, InstitutionStudent::GENDERS)],
        'enrolled_on' => ['Enrolled on', 'date', null],
        'status' => ['Status', 'select', array_combine(InstitutionStudent::STATUSES, InstitutionStudent::STATUSES)],
    ] : [
        'institution_student_id' => ['Student', 'select', $studentOptions],
        'program' => ['Program interest', 'text', 255],
        'referred_on' => ['Referred on', 'date', null],
        'status' => ['Status', 'select', array_combine(InstitutionReferral::STATUSES, InstitutionReferral::STATUSES)],
        'stage' => ['Stage', 'select', array_combine(InstitutionReferral::STAGES, InstitutionReferral::STAGES)],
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
                <h1>{{ $title }}</h1>
            </div>
            <a class="institution-outline-button" href="{{ route($routePrefix.'.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ $isStudent ? 'Students' : 'Referrals & Matches' }}</a>
        </header>
        <section class="institution-panel institution-record-editor" aria-label="{{ $title }}">
            @if (!$isStudent && $studentOptions->isEmpty())
                <p class="mb-4">Add a student to your institution before creating a referral.</p>
                <a class="institution-primary-button" href="{{ route('account.institution.students.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add Student</a>
            @else
                @if($errors->any())
                    <p role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">Review the highlighted fields.</p>
                @endif
                <form method="POST" action="{{ $record->exists ? route($routePrefix.'.update', $record) : route($routePrefix.'.store') }}">
                    @csrf
                    @if ($record->exists) @method('PUT') @endif
                    <div class="institution-editor-fields">
                        @foreach ($fields as $field => [$label, $type, $constraint])
                            @include('account.partials.institution-record-field', ['required' => true])
                        @endforeach
                    </div>
                    @unless ($isStudent)
                        <fieldset class="institution-editor-match">
                            <legend>Match Details</legend>
                            <p>Enter the provider and match date when the status is Matched. The score is optional.</p>
                            <div class="institution-editor-fields">
                                @foreach (['matched_with' => ['Matched with', 'text', 255], 'matched_on' => ['Match date', 'date', null], 'score' => ['Score (%)', 'number', 100]] as $field => [$label, $type, $constraint])
                                    @include('account.partials.institution-record-field', ['required' => false])
                                @endforeach
                            </div>
                        </fieldset>
                    @endunless
                    <div class="institution-editor-actions">
                        <button class="institution-primary-button" type="submit">{{ $record->exists ? 'Save Changes' : ($isStudent ? 'Add Student' : 'Create Referral') }}</button>
                        <a class="institution-outline-button" href="{{ route($routePrefix.'.index') }}">Cancel</a>
                    </div>
                </form>
            @endif
        </section>
    </div>
@endsection
