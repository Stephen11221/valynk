@php
    $calendarUrl = fn (string $mode, $day) => route('account.provider.section', ['section' => 'appointments', 'view' => $mode, 'date' => $day->toDateString()]);
    $perDay = $sessions->groupBy(fn ($session) => $session->starts_at->timezone('Africa/Nairobi')->toDateString());
@endphp
<nav class="provider-tabs provider-tab-strip" aria-label="Calendar view">
    @foreach (['month' => 'Month', 'week' => 'Week', 'agenda' => 'Agenda'] as $mode => $label)
        <a href="{{ $calendarUrl($mode, $date) }}" @if ($view === $mode) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
<div class="provider-content-grid">
    <section class="provider-panel">
        <div class="provider-calendar-heading">
            <a href="{{ $calendarUrl($view, $previous) }}" aria-label="Previous {{ $view }}">‹</a>
            <h2>{{ $view === 'month' ? $from->format('F Y') : $from->format('j M').' – '.$until->subDay()->format('j M Y') }}</h2>
            <a href="{{ $calendarUrl($view, $until) }}" aria-label="Next {{ $view }}">›</a>
        </div>
        @if ($view === 'month')
            <table class="provider-calendar">
                <thead><tr>@foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)<th scope="col">{{ $day }}</th>@endforeach</tr></thead>
                <tbody>
                    @for ($week = $from->startOfWeek(\Carbon\CarbonInterface::MONDAY); $week->lt($until); $week = $week->addWeek())
                        <tr>
                            @for ($day = $week; $day->lt($week->addWeek()); $day = $day->addDay())
                                @php($dayCount = $perDay->get($day->toDateString())?->count() ?? 0)
                                <td>
                                    @if ($day->gte($from) && $day->lt($until))
                                        <time datetime="{{ $day->toDateString() }}" @if ($day->isToday()) aria-current="date" @endif>{{ $day->day }}</time>
                                        @if ($dayCount)
                                            <a class="provider-calendar-count" href="{{ $calendarUrl('agenda', $day) }}" aria-label="{{ $dayCount }} sessions on {{ $day->format('j F') }}">{{ $dayCount }}</a>
                                        @endif
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endfor
                </tbody>
            </table>
        @elseif ($view === 'week')
            @for ($day = $from; $day->lt($until); $day = $day->addDay())
                <section class="provider-day">
                    <h3>{{ $day->format('l, j M') }}</h3>
                    @forelse ($perDay->get($day->toDateString(), collect()) as $session)
                        @include('account.partials.provider-appointment-row')
                    @empty
                        <p>No sessions</p>
                    @endforelse
                </section>
            @endfor
        @else
            @forelse ($sessions as $session)
                @include('account.partials.provider-appointment-row')
            @empty
                <p class="provider-empty-inline">No sessions scheduled for this period.</p>
            @endforelse
        @endif
    </section>
    <aside class="provider-panel">
        <h2>Upcoming sessions</h2>
        @forelse ($upcoming as $session)
            @include('account.partials.provider-appointment-row', ['compact' => true])
        @empty
            <p class="provider-empty-inline">No upcoming sessions.</p>
        @endforelse
    </aside>
</div>
