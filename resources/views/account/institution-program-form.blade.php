@extends('layouts.institution')

@php
    use App\Models\InstitutionProgram;
    use App\Models\InstitutionStudent;

    $title = $record->exists ? 'Edit Program' : 'Add Program';
    $indexUrl = route('account.institution.programs.index');
    $fields = [
        'name' => ['Program name', 'text', 180, true],
        'format' => ['Format or duration', 'text', 100, false],
        'category' => ['Category', 'text', 100, true],
        'provider' => ['Provider name', 'text', 180, false],
        'stage' => ['Target stage', 'select', array_combine(InstitutionStudent::STAGES, InstitutionStudent::STAGES), true],
        'status' => ['Status', 'select', array_combine(InstitutionProgram::STATUSES, InstitutionProgram::STATUSES), true],
        'starts_on' => ['Start date', 'date', null, true],
        'ends_on' => ['End date', 'date', null, false],
    ];
    $selectedStudents = session()->hasOldInput()
        ? array_filter((array) old('student_ids', []), 'is_scalar')
        : $enrolledIds;
    $selectedStudents = array_fill_keys($selectedStudents, true);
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
            <div class="flex flex-wrap gap-3">
                <a class="institution-outline-button" href="{{ $indexUrl }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Programs</a>
                @if ($record->exists)
                    <a class="institution-primary-button" href="{{ route('account.institution.engagements.create', ['program' => $record->id]) }}">Track Engagement</a>
                @endif
            </div>
        </header>
        <section class="institution-panel institution-record-editor" aria-label="{{ $title }}">
            @if ($errors->any())
                <p role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">Review the highlighted fields.</p>
            @endif
            <form method="POST" action="{{ $record->exists ? route('account.institution.programs.update', $record) : route('account.institution.programs.store') }}">
                @csrf
                @if ($record->exists) @method('PUT') @endif
                <div class="institution-editor-fields">
                    @foreach ($fields as $field => [$label, $type, $constraint, $required])
                        @include('account.partials.institution-record-field')
                    @endforeach
                </div>
                <fieldset class="institution-editor-match">
                    <legend>Student Enrollment</legend>
                    @if ($students->isEmpty())
                        <p>Add students to the institution roster before enrolling them in a program.</p>
                        <a href="{{ route('account.institution.students.create') }}" class="institution-clear-filters">Add a student</a>
                    @else
                        <p>Select the students enrolled in this program.</p>
                        <div class="institution-program-student-options">
                            @foreach ($students as $student)
                                <label><input type="checkbox" name="student_ids[]" value="{{ $student->id }}" @checked(isset($selectedStudents[$student->id]))> <span>{{ $student->name }} <small>{{ $student->student_number }}</small></span></label>
                            @endforeach
                        </div>
                    @endif
                    @error('student_ids')<p role="alert" class="institution-field-error">{{ $message }}</p>@enderror
                    @error('student_ids.*')<p role="alert" class="institution-field-error">{{ $message }}</p>@enderror
                </fieldset>
                <div class="institution-editor-actions">
                    <button class="institution-primary-button" type="submit">{{ $record->exists ? 'Save Changes' : 'Add Program' }}</button>
                    <a class="institution-outline-button" href="{{ $indexUrl }}">Cancel</a>
                </div>
            </form>
        </section>
    </div>
@endsection
