<dialog id="solution-{{ $key }}" class="solution-dialog solution-dialog--{{ $key }} tone-{{ $details['tone'] }}" aria-labelledby="solution-title-{{ $key }}">
    <button type="button" class="solution-dialog-close" data-solution-close aria-label="{{ $copy['solution_dialog']['close_label'] }}" autofocus><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    <section class="solution-dialog-hero">
        @if($details['display_image_url'])
            <img class="solution-dialog-image" src="{{ $details['display_image_url'] }}" alt="" loading="lazy" referrerpolicy="no-referrer">
        @elseif($key === 'performance-confidence')
            <img class="solution-dialog-image" src="{{ asset('images/development-flagship.webp') }}" alt="" loading="lazy">
        @elseif(in_array($key, $programArt, true))
            <img class="solution-dialog-image" src="{{ asset('images/development-'.$key.'.webp') }}" alt="" loading="lazy">
        @else
            <div class="solution-dialog-image solution-photo solution-photo-{{ $details['photo'] }}" aria-hidden="true"></div>
        @endif
        <div class="solution-dialog-intro">
            <div class="solution-dialog-label">
                <span class="solution-dialog-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <div><p>{{ $details['title'] }}</p>@if($key === 'performance-confidence')<span>SOL-PCPD</span>@endif</div>
            </div>
            <h2 id="solution-title-{{ $key }}">{{ $key === 'performance-confidence' && $details['title'] === config('solutions.performance-confidence.title') ? $copy['solution_dialog']['performance_title'] : $details['title'] }}</h2>
            <p>{{ $details['description'] }}</p>
        </div>
        @if($details['tagline'])<p class="solution-dialog-tagline">{{ $details['tagline'] }}</p>@endif
        <div class="solution-overview">
            <section class="solution-overview-item">
                <span class="solution-overview-icon"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span>
                <div><h3>{{ $copy['solution_dialog']['who_its_for'] }}</h3><p>{{ $details['age_range'] }}</p></div>
            </section>
            <section class="solution-overview-item">
                <span class="solution-overview-icon"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></span>
                <div><h3>{{ $copy['solution_dialog']['outcomes_heading'] }}</h3><p>{{ $key === 'performance-confidence' && $details['benefits'] === config('solutions.performance-confidence.benefits') ? $copy['solution_dialog']['performance_outcomes'] : implode(', ', $details['benefits']) }}</p></div>
            </section>
            <section class="solution-overview-item">
                <span class="solution-overview-icon"><i class="fa-regular fa-lightbulb" aria-hidden="true"></i></span>
                <div><h3>{{ $copy['solution_dialog']['how_it_helps'] }}</h3><p>{{ $copy['solution_dialog']['how_it_helps_description'] }}</p></div>
            </section>
        </div>
    </section>
    <div class="solution-dialog-body">
        <section class="solution-support">
            <h3>{{ $copy['solution_dialog']['areas_heading'] }}</h3><p>{{ $details['support_intro'] }}</p>
            <div class="solution-support-grid">
                @foreach($details['areas'] as $area)
                    <article class="solution-support-card">
                        <div class="solution-support-copy">
                            <div class="solution-support-marker"><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><i class="fa-solid fa-{{ $area['icon'] }}" aria-hidden="true"></i></div>
                            <h4>{{ $area['title'] }}</h4>
                            <ul>@foreach($area['points'] as $point)<li>{{ $point }}</li>@endforeach</ul>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
        <section class="solution-connect">
            <span class="solution-connect-icon"><i class="fa-regular fa-lightbulb" aria-hidden="true"></i></span>
            <div class="solution-connect-copy"><h3>{{ $copy['solution_dialog']['next_step_heading'] }}</h3><p>{{ $copy['solution_dialog']['next_step_description'] }}</p></div>
            @if (request()->routeIs('development.landing') && $key !== 'wellbeing' && $details['cta_route'] === 'register')
                <div class="solution-connect-action">
                    <a class="solutions-button" href="{{ route('development.family.access', $key) }}">{{ auth()->check() ? 'Continue to dashboard' : $details['cta_label'] }}</a>
                    @guest
                        <p><a href="{{ route('development.family.access', [$key, 'step' => 'login']) }}">Already have an account? Sign in</a></p>
                    @endguest
                </div>
            @else
            <div class="solution-connect-action"><a class="solutions-button" href="{{ route($details['cta_route'], $details['cta_route'] === 'get-connected' ? ['solution' => $key] : []) }}">{{ $details['cta_label'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a><p>{{ $copy['solution_dialog']['next_step_duration'] }}</p></div>
            @endif
        </section>
    </div>
</dialog>
