<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', 'Explore trusted support across every area of your child’s development — in school, in life and in the opportunities ahead.') }}">
    <title>{{ data_get($page, 'title', 'Solutions | VALYNK') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}?v={{ filemtime(public_path('css/layout.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/solutions.css') }}?v={{ filemtime(public_path('css/solutions.css')) }}">
</head>
<body class="solutions-page">
    @include('partials.navbar')

    <main id="top">
        <section class="solutions-hero" aria-labelledby="solutions-title">
            <img class="solutions-hero-photo" src="{{ asset($copy['hero']['image_path']) }}" alt="{{ $copy['hero']['image_description'] }}" fetchpriority="high" width="2172" height="724">
            <div class="solutions-copy">
                <p class="solutions-badge">{{ data_get($page, 'content.eyebrow', 'Solutions') }}</p>
                <h1 id="solutions-title">
                    @if (data_get($page, 'content.heading') && data_get($page, 'content.heading') !== "Different Needs.\nOne Powerful Approach.")
                        {!! nl2br(e(data_get($page, 'content.heading'))) !!}
                    @else
                        Your Child’s<br><span>{{ $copy['hero']['brighter_future'] }}</span> Starts Here.
                    @endif
                </h1>
                <p>{{ data_get($page, 'content.intro') && data_get($page, 'content.intro') !== 'VALYNK offers a range of solutions designed to help individuals, institutions and organisations unlock potential, build capability and achieve lasting results.' ? data_get($page, 'content.intro') : 'Explore trusted support across every area of your child’s development — in school, in life and in the opportunities ahead.' }}</p>
                <div class="solutions-actions">
                    <a class="solutions-button" href="#solutions">{{ $copy['hero']['explore_all_solutions'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    <a class="solutions-guide-link" href="{{ route('development.landing') }}"><span>{{ $copy['hero']['not_sure_where_to_start'] }}<strong>{{ $copy['hero']['take_the_guide'] }}</strong></span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
            <p class="solutions-motto">{{ $copy['hero']['motto_line_1'] }}<br>{{ $copy['hero']['motto_line_2'] }}<br>{{ $copy['hero']['motto_line_3'] }}<br>{{ $copy['hero']['motto_line_4'] }}</p>
        </section>

        <section class="solutions-trust" aria-label="Our promise">
            @foreach ([['shield-halved', $copy['trust']['trusted_providers_title'], $copy['trust']['trusted_providers_description'], 'navy'], ['people-group', $copy['trust']['personalised_matching_title'], $copy['trust']['personalised_matching_description'], 'blue'], ['seedling', $copy['trust']['relevant_at_every_stage_title'], $copy['trust']['relevant_at_every_stage_description'], 'green'], ['star', $copy['trust']['a_brighter_future_title'], $copy['trust']['a_brighter_future_description'], 'gold']] as [$icon, $title, $description, $tone])
                <div class="trust-item tone-{{ $tone }}"><span class="solution-icon"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span><div><h2>{{ $title }}</h2><p>{{ $description }}</p></div></div>
            @endforeach
        </section>

        <div class="solutions-layout">
            <div class="solutions-primary">
                <section id="solutions" aria-labelledby="our-solutions-title">
                    <header class="solutions-heading"><h2 id="our-solutions-title">{{ $copy['solutions']['our_solutions'] }}</h2><p>{{ $copy['solutions']['our_solutions_description'] }}</p></header>
                    <div class="solutions-grid">
                        @foreach ($solutions as $key => $details)
                            <article id="solution-card-{{ $key }}" class="solution-card tone-{{ $details['tone'] }}">
                                @if($details['display_image_url'])
                                    <img class="solution-photo solution-custom-photo" src="{{ $details['display_image_url'] }}" alt="" loading="lazy" referrerpolicy="no-referrer">
                                @else
                                    <div class="solution-photo solution-photo-{{ $details['photo'] }}" aria-hidden="true"></div>
                                @endif
                                <div class="solution-card-copy">
                                    <span class="solution-icon"><i class="fa-solid fa-{{ $details['icon'] }}" aria-hidden="true"></i></span>
                                    <h3>{{ $details['title'] }}</h3><p>{{ $details['description'] }}</p>
                                    <button type="button" class="solution-explore" data-solution-open="solution-{{ $key }}" aria-haspopup="dialog" aria-controls="solution-{{ $key }}" aria-label="Explore {{ $details['title'] }}">{{ $copy['solutions']['explore'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section class="solutions-stages" aria-labelledby="stages-title">
                    <h2 id="stages-title">{{ $copy['age_stages']['relevant_at_every_stage'] }}</h2>
                    <p>{{ $copy['age_stages']['relevant_at_every_stage_description'] }}</p>
                    <ol class="stages-list">
                        @foreach ([['pink', 'seedling', $copy['age_stages']['early_years_title'], $copy['age_stages']['early_years_age'], $copy['age_stages']['early_years_grade'], $copy['age_stages']['early_years_description']], ['blue', 'child', $copy['age_stages']['lower_primary_title'], $copy['age_stages']['lower_primary_age'], $copy['age_stages']['lower_primary_grade'], $copy['age_stages']['lower_primary_description']], ['teal', 'people-group', $copy['age_stages']['upper_primary_title'], $copy['age_stages']['upper_primary_age'], $copy['age_stages']['upper_primary_grade'], $copy['age_stages']['upper_primary_description']], ['gold', 'person', $copy['age_stages']['lower_secondary_title'], $copy['age_stages']['lower_secondary_age'], $copy['age_stages']['lower_secondary_grade'], $copy['age_stages']['lower_secondary_description']], ['orange', 'person', $copy['age_stages']['upper_secondary_title'], $copy['age_stages']['upper_secondary_age'], $copy['age_stages']['upper_secondary_grade'], $copy['age_stages']['upper_secondary_description']], ['purple', 'graduation-cap', $copy['age_stages']['young_adulthood_title'], $copy['age_stages']['young_adulthood_age'], $copy['age_stages']['young_adulthood_grade'], $copy['age_stages']['young_adulthood_description']]] as [$tone, $icon, $title, $age, $grade, $description])
                            <li class="tone-{{ $tone }}"><div class="stage-label"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><div><h3>{{ $title }}</h3><span>({{ $age }})</span><span>{{ $grade }}</span></div></div><p>{{ $description }}</p></li>
                        @endforeach
                    </ol>
                </section>
            </div>

            <aside class="solutions-sidebar" aria-label="Help choosing support">
                <section class="solutions-why">
                    <h2>{{ $copy['why_valynk']['why_choose_valynk'] }}</h2>
                    @foreach ([['calendar-check', $copy['why_valynk']['verified_vetted_experts_title'], $copy['why_valynk']['verified_vetted_experts_description']], ['shield-halved', $copy['why_valynk']['evidence_based_matching_title'], $copy['why_valynk']['evidence_based_matching_description']], ['link', $copy['why_valynk']['age_sensitive_guidance_title'], $copy['why_valynk']['age_sensitive_guidance_description']], ['star', $copy['why_valynk']['whole_child_approach_title'], $copy['why_valynk']['whole_child_approach_description']], ['user', $copy['why_valynk']['track_progress_outcomes_title'], $copy['why_valynk']['track_progress_outcomes_description']]] as [$icon, $title, $description])
                        <div class="solutions-reason"><span><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div></div>
                    @endforeach
                </section>
                <section class="solutions-quick-guide"><div><h2>{{ $copy['guide']['not_sure_where_to_start'] }}</h2><p>{{ $copy['guide']['not_sure_where_to_start_description'] }}</p><a class="solutions-button" href="{{ route('development.landing') }}">{{ $copy['guide']['take_the_quick_guide'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div><i class="fa-solid fa-clipboard-check guide-illustration" aria-hidden="true"></i></section>
                <section class="solutions-help"><h2>{{ $copy['support']['need_help_choosing'] }}</h2><p>{{ $copy['support']['need_help_choosing_description'] }}</p><a href="{{ route('contact') }}"><i class="fa-regular fa-comment-dots" aria-hidden="true"></i> {{ $copy['support']['contact_our_team'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></section>
            </aside>
        </div>

        <section class="solutions-process" aria-labelledby="process-title">
            <h2 id="process-title">{{ $copy['matching_process']['heading'] }}</h2>
            <ol>
                @foreach ([['blue', 'magnifying-glass', $copy['matching_process']['explore_title'], $copy['matching_process']['explore_description']], ['purple', 'file-lines', $copy['matching_process']['tell_us_more_title'], $copy['matching_process']['tell_us_more_description']], ['green', 'people-group', $copy['matching_process']['get_matched_title'], $copy['matching_process']['get_matched_description']], ['gold', 'calendar-days', $copy['matching_process']['see_options_title'], $copy['matching_process']['see_options_description']], ['pink', 'link', $copy['matching_process']['connect_title'], $copy['matching_process']['connect_description']]] as [$tone, $icon, $title, $description])
                    <li class="tone-{{ $tone }}"><span class="process-number">{{ $loop->iteration }}</span><i class="fa-solid fa-{{ $icon }} process-icon" aria-hidden="true"></i><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div>@unless($loop->last)<i class="fa-solid fa-chevron-right process-arrow" aria-hidden="true"></i>@endunless</li>
                @endforeach
            </ol>
        </section>
    </main>

    @foreach($solutions as $key => $details)
        @include('partials.solution-dialog', ['key' => $key, 'details' => $details])
    @endforeach
    <script src="{{ asset('js/solutions.js') }}?v={{ filemtime(public_path('js/solutions.js')) }}" defer></script>
    @include('partials.footer')
@include('partials.authenticated-chat')
</body>
</html>
