@extends('layouts.institution')

@section('title', 'Engagements')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    use App\Models\InstitutionEngagement;
    use Illuminate\Support\Arr;

    $title = 'Engagements';
    $indexRoute = 'account.institution.engagements.index';
    $indexUrl = route($indexRoute);
    $activeTotal = $statusCounts->only(InstitutionEngagement::ACTIVE_STATUSES)->sum();
    $tabs = ['' => 'All Engagements', 'Active' => 'Active', 'Completed' => 'Completed', 'On Hold' => 'On Hold', 'Cancelled' => 'Cancelled'];
    $metrics = [
        ['Active Engagements', number_format($activeTotal), 'wave-square', 'purple', null],
        ['Completed', number_format($statusCounts->get('Completed', 0)), 'circle-check', 'green', null],
        ['On Hold', number_format($statusCounts->get('On Hold', 0)), 'clock', 'orange', null],
        ['Cancelled', number_format($statusCounts->get('Cancelled', 0)), 'circle-xmark', 'blue', null],
        ['Total Students Involved', number_format($studentTotal), 'users', 'purple', null],
    ];
@endphp

@section('content')
    <div class="institution-workspace">
        @include('account.partials.institution-records-heading', ['description' => 'Monitor active and past engagements with providers.', 'searchLabel' => 'Search engagements'])
        @include('account.partials.status')

        @include('account.partials.institution-record-metrics')

        <div class="institution-program-grid institution-engagement-grid">
            <section class="institution-panel institution-record-panel institution-program-list" aria-label="Engagement records">
                <nav class="institution-program-tabs" aria-label="Engagement status">
                    @foreach ($tabs as $tab => $label)
                        <a href="{{ route($indexRoute, Arr::except($filters, ['tab', 'status']) + ($tab === '' ? [] : ['tab' => $tab])) }}"
                            @if (($filters['tab'] ?? '') === $tab) aria-current="page" @endif>
                            {{ $label }} @if ($tab !== '') ({{ $tab === 'Active' ? $activeTotal : $statusCounts->get($tab, 0) }}) @endif
                        </a>
                    @endforeach
                </nav>
                @include('account.partials.institution-record-filters', [
                    'searchPlaceholder' => 'Search engagements…',
                    'preservedFilters' => ['month', 'per_page', 'tab'],
                    'clearUrl' => route($indexRoute, Arr::only($filters, ['month', 'per_page', 'tab'])),
                    'createUrl' => route('account.institution.engagements.create'),
                    'createLabel' => 'Track Engagement',
                    'filterOptions' => [
                        'program_name' => ['All Programs', $programs],
                        'provider' => ['All Providers', $providers],
                        'status' => ['All Statuses', InstitutionEngagement::STATUSES],
                    ],
                ])
                <div class="institution-table-scroll" role="region" aria-label="Engagement table" tabindex="0">
                    <table class="institution-record-table institution-engagement-table">
                        <thead><tr>
                            @foreach (['Engagement ID', 'Program', 'Provider', 'Start Date', 'Next Session', 'Status', 'Students', 'Actions'] as $heading)
                                <th scope="col">{{ $heading }}</th>
                            @endforeach
                        </tr></thead>
                        <tbody>
                            @forelse ($engagements as $engagement)
                                @php($program = $engagement->program)
                                @php($editUrl = route('account.institution.engagements.edit', $engagement))
                                <tr>
                                    <th scope="row"><a href="{{ $editUrl }}" class="institution-engagement-reference">{{ $engagement->reference() }}</a></th>
                                    <td><strong>{{ $program->name }}</strong>@if ($program->format)<small>{{ $program->format }}</small>@endif</td>
                                    <td>
                                        @if ($program->provider)
                                            <span class="institution-program-provider"><span aria-hidden="true">{{ mb_strtoupper(mb_substr($program->provider, 0, 1)) }}</span>{{ $program->provider }}</span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $engagement->starts_on->format('d M Y') }}</td>
                                    <td>{{ $engagement->next_session_on?->format('d M Y') ?? '—' }}</td>
                                    <td><span class="institution-record-badge" data-value="{{ str($engagement->status)->slug() }}">{{ $engagement->status }}</span></td>
                                    <td>{{ number_format($program->students_count) }}</td>
                                    <td><a class="institution-row-action" href="{{ $editUrl }}" aria-label="Edit {{ $engagement->reference() }}"><i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="institution-table-empty"><i class="fa-solid fa-handshake" aria-hidden="true"></i><strong>No engagements to display</strong><span>Track an engagement or adjust the current filters.</span></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('account.partials.institution-record-pagination', ['records' => $engagements, 'recordLabel' => 'engagements'])
            </section>
            @include('account.partials.institution-engagement-insights')
        </div>
    </div>
@endsection
