@extends('layouts.institution')

@php
    use App\Models\InstitutionAppointment;

    $title = $record->exists ? 'Edit Appointment' : 'New Appointment';
    $localStart = $record->starts_at->timezone('Africa/Nairobi');
    $back = route('account.institution.appointments.index', ['month' => $localStart->format('Y-m'), 'day' => $localStart->toDateString()]);
    $enteredStart = old('starts_at', $localStart->format('Y-m-d\TH:i'));
    $fields = [
        'title' => ['Appointment title', 'text', 180, true],
        'institution_program_id' => ['Program', 'select', $programs, false],
        'institution_student_id' => ['Student', 'select', $students, false],
        'provider' => ['Provider name', 'text', 180, false],
        'parent_name' => ['Parent name', 'text', 180, false],
        'status' => ['Status', 'select', array_combine(InstitutionAppointment::STATUSES, InstitutionAppointment::STATUSES), true],
        'attendance' => ['Attendance for completed appointments', 'select', array_combine(InstitutionAppointment::ATTENDANCE, InstitutionAppointment::ATTENDANCE), false],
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
            <a class="institution-outline-button" href="{{ $back }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Appointments</a>
        </header>
        <section class="institution-panel institution-record-editor">
            @if ($errors->any())<p role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">Review the highlighted fields.</p>@endif
            <form method="POST" action="{{ $record->exists ? route('account.institution.appointments.update', $record) : route('account.institution.appointments.store') }}">
                @csrf
                @if ($record->exists) @method('PUT') @endif
                <div class="institution-editor-fields">
                    <label class="institution-editor-field"><span>Appointment date and time (EAT)</span>
                        <input name="starts_at" type="datetime-local" required value="{{ is_string($enteredStart) ? $enteredStart : '' }}">
                        @error('starts_at')<small class="institution-field-error">{{ $message }}</small>@enderror
                    </label>
                    @foreach ($fields as $field => [$label, $type, $constraint, $required])
                        @include('account.partials.institution-record-field')
                    @endforeach
                </div>
                <div class="institution-editor-actions">
                    <button class="institution-primary-button" type="submit">{{ $record->exists ? 'Save Changes' : 'Schedule Appointment' }}</button>
                    <a class="institution-outline-button" href="{{ $back }}">Cancel</a>
                </div>
            </form>
        </section>
    </div>
@endsection
