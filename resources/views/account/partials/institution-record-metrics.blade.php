<section class="institution-summary-grid institution-record-metrics" aria-label="{{ $title }} summary">
    @foreach ($metrics as [$label, $value, $icon, $tone, $detail])
        <article>
            <span class="institution-summary-icon {{ $tone }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span>
            <div><small>{{ $label }}</small><strong>{{ $value }} @if ($detail)<span>{{ $detail }}</span>@endif</strong></div>
        </article>
    @endforeach
</section>
