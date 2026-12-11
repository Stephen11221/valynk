<div class="mc-event-time">
    <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <time datetime="{{ $event['start']->toDateString() }}">{{ $event['start']->format('D, j M Y') }}</time></span>
    <span><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $event['start']->format('g:i a') }} – {{ $event['end']->format('g:i a') }} EAT</span>
    <span><i class="fa-solid fa-video" aria-hidden="true"></i> Live + Recording</span>
</div>
