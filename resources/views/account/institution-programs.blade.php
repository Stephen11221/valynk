@extends('layouts.institution')

@section('title', 'Programs')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    use App\Models\InstitutionStudent;
    use Illuminate\Support\Arr;

    $title = 'Programs';
    $indexRoute = 'account.institution.programs.index';
    $indexUrl = route($indexRoute);
    $tabs = ['' => 'All Programs', 'Active' => 'Active', 'Upcoming' => 'Upcoming', 'Completed' => 'Completed', 'Draft' => 'Drafts', 'Archived' => 'Archived'];
    $metrics = [
        ['Active Programs', number_format($statusCounts->get('Active', 0)), 'clipboard-list', 'purple', null],
        ['Upcoming', number_format($statusCounts->get('Upcoming', 0)), 'calendar-days', 'orange', null],
        ['Completed', number_format($statusCounts->get('Completed', 0)), 'circle-check', 'green', null],
        ['Drafts', number_format($statusCounts->get('Draft', 0)), 'file-lines', 'blue', null],
        ['Total Students Enrolled', number_format($studentTotal), 'users', 'orange', null],
    ];
    $stageIcons = ['Understand' => 'book-open', 'Direct' => 'compass', 'Strengthen' => 'graduation-cap', 'Develop' => 'pen', 'Thrive' => 'seedling'];
@endphp

@section('content')
    <div class="institution-workspace">
        @include('account.partials.institution-records-heading', ['description' => 'View and manage programs available to your students.', 'searchLabel' => 'Search programs'])
        @include('account.partials.status')

        <div class="institution-program-summary">
            @include('account.partials.institution-record-metrics')
            <a class="institution-primary-button" href="{{ route('account.institution.programs.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add Program</a>
        </div>

        <div class="institution-program-grid">
            <section class="institution-panel institution-record-panel institution-program-list" aria-label="Program catalog">
                <nav class="institution-program-tabs" aria-label="Program status">
                    @foreach ($tabs as $status => $label)
                        <a href="{{ route($indexRoute, array_replace(Arr::except($filters, 'status'), $status === '' ? [] : ['status' => $status])) }}"
                            @if (($filters['status'] ?? '') === $status) aria-current="page" @endif>
                            {{ $label }} @if ($status !== '') ({{ $statusCounts->get($status, 0) }}) @endif
                        </a>
                    @endforeach
                </nav>
                @include('account.partials.institution-record-filters', [
                    'searchPlaceholder' => 'Search programs…',
                    'preservedFilters' => ['month', 'per_page', 'status'],
                    'clearUrl' => route($indexRoute, Arr::only($filters, ['month', 'per_page', 'status'])),
                    'filterOptions' => [
                        'stage' => ['All Stages', InstitutionStudent::STAGES],
                        'category' => ['All Categories', $categories],
                        'provider' => ['All Providers', $providers],
                    ],
                ])
                <div class="institution-table-scroll" role="region" aria-label="Program table" tabindex="0">
                    <table class="institution-record-table institution-program-table">
                        <thead><tr>
                            @foreach (['Program', 'Category', 'Provider', 'Target Stage', 'Start Date', 'End Date', 'Students', 'Status', 'Actions'] as $heading)
                                <th scope="col">{{ $heading }}</th>
                            @endforeach
                        </tr></thead>
                        <tbody>
                            @forelse ($programs as $program)
                                <tr>
                                    <th scope="row"><span class="institution-record-person">
                                        <span class="institution-program-icon" data-value="{{ str($program->stage)->slug() }}"><i class="fa-solid fa-{{ $stageIcons[$program->stage] }}" aria-hidden="true"></i></span>
                                        <span><strong>{{ $program->name }}</strong>@if ($program->format)<small>{{ $program->format }}</small>@endif</span>
                                    </span></th>
                                    <td>{{ $program->category }}</td>
                                    <td>
                                        @if ($program->provider)
                                            <span class="institution-program-provider"><span aria-hidden="true">{{ mb_strtoupper(mb_substr($program->provider, 0, 1)) }}</span>{{ $program->provider }}</span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td><span class="institution-record-badge" data-value="{{ str($program->stage)->slug() }}">{{ $program->stage }}</span></td>
                                    <td>{{ $program->starts_on->format('d M Y') }}</td>
                                    <td>{{ $program->ends_on?->format('d M Y') ?? '—' }}</td>
                                    <td>{{ number_format($program->students_count) }}</td>
                                    <td><span class="institution-record-badge" data-value="{{ str($program->status)->slug() }}">{{ $program->status }}</span></td>
                                    <td><a class="institution-row-action" href="{{ route('account.institution.programs.edit', $program) }}" aria-label="Edit {{ $program->name }}"><i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="institution-table-empty"><i class="fa-solid fa-book-open" aria-hidden="true"></i><strong>No programs to display</strong><span>Add a program or adjust the current filters.</span></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('account.partials.institution-record-pagination', ['records' => $programs, 'recordLabel' => 'programs'])
            </section>
            @include('account.partials.institution-program-insights')
        </div>
    </div>
@endsection
