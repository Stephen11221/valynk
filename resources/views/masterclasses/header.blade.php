<header class="mc-top">
    <a class="mc-back" href="{{ $backUrl }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ $backLabel }}</a>
    <a href="{{ route('home') }}" aria-label="VALYNK home"><x-valynk-logo class="mc-logo" /></a>
    <a class="mc-close" href="{{ $closeUrl ?? route('masterclasses.index') }}" aria-label="Close and return"><i class="fa-solid fa-xmark" aria-hidden="true"></i></a>
</header>
@if (isset($step))
    <ol class="mc-steps" aria-label="Booking progress">
        @foreach (['Choose Package', 'Enter Details', 'Confirm & Pay', 'Booking Complete'] as $label)
            <li @class(['current' => $loop->iteration === $step, 'done' => $loop->iteration < $step]) @if ($loop->iteration === $step) aria-current="step" @endif>
                <span>{{ $loop->iteration < $step ? '✓' : $loop->iteration }}</span>{{ $label }}
            </li>
        @endforeach
    </ol>
@endif
