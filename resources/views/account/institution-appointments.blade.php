@extends('layouts.institution')

@section('title', 'Appointments')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    use Illuminate\Support\Arr;
    use Illuminate\Support\Carbon;

    $title = 'Appointments';
    $route = 'account.institution.appointments.index';
    $indexUrl = route($route);
    $monthFilters = ['month' => $month->format('Y-m')] + Arr::only($filters, ['q', 'view']);
    $statusColors = ['Upcoming' => '#f9a216', 'Completed' => '#258c4d', 'On Hold' => '#3979f7', 'Cancelled' => '#e7464f'];
    $total = $statusCounts->sum();
    $metrics = [
        ['Total Appointments', number_format($total), 'calendar-check', 'purple', null],
        ['Completed', number_format($statusCounts->get('Completed', 0)), 'circle-check', 'green', null],
        ['Upcoming', number_format($statusCounts->get('Upcoming', 0)), 'clock', 'orange', null],
        ['Cancelled', number_format($statusCounts->get('Cancelled', 0)), 'circle-xmark', 'pink', null],
        ['Attendance Rate', $attendance->sum() ? round(100 * $attendance->get('Attended', 0) / $attendance->sum()).'%' : '—', 'users', 'blue', null],
    ];
@endphp

@section('content')
    <div class="institution-workspace">
        @include('account.partials.institution-records-heading', ['description' => 'Manage and schedule appointments with providers, programs, and parents.', 'searchLabel' => 'Search appointments', 'defaultMonthLabel' => 'Current month'])
        @include('account.partials.status')
        <div class="institution-program-summary">
            @include('account.partials.institution-record-metrics')
            <a class="institution-primary-button" href="{{ route('account.institution.appointments.create', array_filter(['day' => $selectedDay])) }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> New Appointment</a>
        </div>

        <div class="institution-program-grid institution-appointment-grid">
            <div class="institution-panel institution-calendar-workspace">
                <section class="institution-calendar-section" aria-label="Appointment calendar">
                    <header class="institution-calendar-header">
                        <h2>{{ $month->format('F Y') }}</h2>
                        <div>
                            <a href="{{ route($route, ['month' => $month->subMonth()->format('Y-m')] + $monthFilters) }}" aria-label="Previous month"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a>
                            <a href="{{ route($route, ['month' => $month->addMonth()->format('Y-m')] + $monthFilters) }}" aria-label="Next month"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
                            <a href="{{ route($route, ['month' => $today->format('Y-m'), 'day' => $today->toDateString()] + $monthFilters) }}">Today</a>
                        </div>
                    </header>
                    <div class="institution-calendar-weekdays" aria-hidden="true">
                        @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $weekday)<span>{{ $weekday }}</span>@endforeach
                    </div>
                    <div class="institution-appointment-days">
                        @foreach ($calendarDays as $date)
                            @php($key = $date->toDateString())
                            @php($statuses = $calendarStatuses->get($key, collect()))
                            @php($isHighlighted = $key === $selectedDay || (!$selectedDay && $date->isSameMonth($month) && $key === $today->toDateString()))
                            <a href="{{ route($route, ['day' => $key, 'month' => $date->format('Y-m')] + $monthFilters) }}"
                                @class(['outside-month' => !$date->isSameMonth($month), 'selected-day' => $isHighlighted])
                                @if ($isHighlighted) aria-current="date" @endif
                                aria-label="{{ $date->format('l, j F Y') }}{{ $statuses->isNotEmpty() ? ', '.$statuses->implode(', ') : '' }}">
                                <span>{{ $date->day }}</span>
                                <span class="institution-calendar-dots" aria-hidden="true">
                                    @foreach ($statuses as $status)<i style="background: {{ $statusColors[$status] }}"></i>@endforeach
                                </span>
                            </a>
                        @endforeach
                    </div>
                    <ul class="institution-calendar-legend">
                        @foreach ($statusColors as $label => $color)<li><span class="institution-status-dot" style="background: {{ $color }}"></span>{{ $label }}</li>@endforeach
                    </ul>
                    <p class="institution-calendar-hint"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Select a date to see its appointments. Times are shown in EAT.</p>
                </section>
                <section class="institution-appointment-list" aria-label="Appointments">
                    <header class="institution-calendar-header">
                        <h2>{{ $selectedDay ? Carbon::parse($selectedDay)->format('j F Y') : (($filters['view'] ?? null) === 'all' ? 'All Appointments' : (filled($filters['q'] ?? null) ? 'Search Results' : 'Upcoming Appointments')) }}</h2>
                        <a href="{{ route($route, ['view' => 'all'] + $monthFilters) }}">View All</a>
                    </header>
                    @forelse ($appointments as $appointment)
                        @include('account.partials.institution-appointment-row')
                    @empty
                        <p class="institution-calendar-hint">No appointments match this view.</p>
                    @endforelse
                    @if ($appointments->hasPages())<div class="mt-3">{{ $appointments->links() }}</div>@endif
                    @if ($selectedDay || ($filters['view'] ?? null) === 'all' || filled($filters['q'] ?? null))
                        <a class="institution-program-reports" href="{{ route($route, ['month' => $month->format('Y-m')]) }}">View Upcoming Appointments <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    @endif
                </section>
            </div>
            @include('account.partials.institution-appointment-insights')
        </div>
    </div>
@endsection
