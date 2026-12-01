@extends('layouts.institution')

@section('title', 'Students')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    use App\Models\InstitutionStudent;

    $title = 'Students';
    $indexUrl = route('account.institution.students.index');
    $total = (int) $summary->total;
    $percentage = static fn ($count) => $total ? round(100 * $count / $total).'%' : null;
    $metrics = [
        ['Total Students', number_format($total), 'users', 'purple', null],
        ['Male Students', number_format((int) $summary->male), 'user', 'blue', $percentage((int) $summary->male)],
        ['Female Students', number_format((int) $summary->female), 'user', 'pink', $percentage((int) $summary->female)],
        ['Active Students', number_format((int) $summary->active), 'user-group', 'green', $percentage((int) $summary->active)],
        ['Average Age', $summary->average_age !== null ? number_format($summary->average_age, 1) : '—', 'graduation-cap', 'orange', $total ? 'years' : null],
    ];
@endphp

@section('content')
    <div class="institution-workspace">
        @include('account.partials.institution-records-heading', ['description' => 'Manage and track all students in your institution.', 'searchLabel' => 'Search students'])
        @include('account.partials.status')
        @include('account.partials.institution-record-metrics')

        <section class="institution-panel institution-record-panel" aria-label="Student roster">
            @include('account.partials.institution-record-filters', [
                'searchPlaceholder' => 'Search students…',
                'createUrl' => route('account.institution.students.create'),
                'createLabel' => 'Add Student',
                'filterOptions' => [
                    'stage' => ['All Stages', InstitutionStudent::STAGES],
                    'grade' => ['All Grades', $grades],
                    'gender' => ['All Genders', InstitutionStudent::GENDERS],
                    'status' => ['All Statuses', InstitutionStudent::STATUSES],
                ],
            ])
            <div class="institution-table-scroll" role="region" aria-label="Student table" tabindex="0">
                <table class="institution-record-table institution-student-table">
                    <thead><tr>
                        <th scope="col">Student</th><th scope="col">Grade</th><th scope="col">Stage</th><th scope="col">Age</th><th scope="col">Enrolled On</th><th scope="col">Referred On</th><th scope="col">Status</th><th scope="col">Engagements</th><th scope="col">Actions</th>
                    </tr></thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <th scope="row">@include('account.partials.institution-record-person', ['person' => $student, 'detail' => $student->student_number])</th>
                                <td>{{ $student->grade }}</td>
                                <td><span class="institution-record-badge" data-value="{{ str($student->stage)->slug() }}">{{ $student->stage }}</span></td>
                                <td>{{ $student->age }}</td>
                                <td>{{ $student->enrolled_on->format('d M Y') }}</td>
                                <td>
                                    @if ($student->latestReferral)
                                        {{ $student->latestReferral->referred_on->format('d M Y') }}
                                        <small>{{ $student->latestReferral->matched_with ?? $student->latestReferral->program }}</small>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td><span class="institution-record-badge" data-value="{{ str($student->status)->slug() }}">{{ $student->status }}</span></td>
                                <td>{{ $student->engagements_count }}</td>
                                <td><a class="institution-row-action" href="{{ route('account.institution.students.edit', $student) }}" aria-label="View or edit {{ $student->name }}"><i class="fa-regular fa-eye" aria-hidden="true"></i></a></td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="institution-table-empty"><i class="fa-solid fa-users" aria-hidden="true"></i><strong>No students to display</strong><span>Add a student or adjust the current filters.</span></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('account.partials.institution-record-pagination', ['records' => $students, 'recordLabel' => 'students'])
        </section>
    </div>
@endsection
