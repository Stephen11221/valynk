<article class="institution-appointment-row" style="--appointment-color: {{ $statusColors[$appointment->status] }}">
    @php($localStart = $appointment->starts_at->timezone('Africa/Nairobi'))
    <time datetime="{{ $localStart->toAtomString() }}">{{ $localStart->format('g:i A') }} @unless($selectedDay)<small>{{ $localStart->format('j M') }}</small>@endunless</time>
    <div>
        <h3>{{ $appointment->title }}</h3>
        @if ($appointment->provider || $appointment->program?->provider)<small>{{ $appointment->provider ?: $appointment->program->provider }}</small>@endif
        @if ($appointment->student || $appointment->parent_name)
            <small><i class="fa-regular fa-user" aria-hidden="true"></i> {{ $appointment->student?->name ?? $appointment->parent_name }} @if($appointment->student) (Grade {{ $appointment->student->grade }}) @else (Parent) @endif</small>
        @endif
    </div>
    <span class="institution-record-badge" data-value="{{ str($appointment->status)->slug() }}">{{ $appointment->status }}</span>
    <a class="institution-row-action" href="{{ route('account.institution.appointments.edit', $appointment) }}" aria-label="Edit {{ $appointment->title }}"><i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i></a>
</article>
