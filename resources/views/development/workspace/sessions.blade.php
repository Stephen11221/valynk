@forelse ($record->appointments->sortBy('starts_at') as $appointment)
    <div class="line">
        <div>
            <strong>{{ $appointment->title }} · {{ $appointment->status }}</strong>
            <p>{{ $appointment->starts_at->timezone('Africa/Nairobi')->format('D j M Y, H:i') }} EAT · {{ $appointment->delivery_mode }}</p>
        </div>
        @if ($appointment->status === 'Scheduled')
            @if ($appointment->delivery_mode === 'Online' && str_starts_with($appointment->venue ?? '', 'https://'))
                <a class="btn primary" href="{{ $appointment->venue }}" rel="noopener noreferrer">Join session</a>
            @else
                <span>{{ $appointment->venue }}</span>
            @endif
        @endif
    </div>
@empty
    <p>No sessions recorded for this connection.</p>
@endforelse
