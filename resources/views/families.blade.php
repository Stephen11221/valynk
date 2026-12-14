<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', 'Find trusted child development support with VALYNK.') }}">
    <title>{{ data_get($page, 'title', 'For Families | VALYNK') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/families.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
</head>
<body class="marketing-page">
    @include('partials.navbar')

    <main id="top">
        <section class="family-hero">
            <div class="family-copy">
                <p class="family-badge">{{ $copy['hero']['supporting_children_aged_5_18'] }}</p>
                <h1>
                    @if (data_get($page, 'content.heading', "The right support.\nThe right time. The right impact.") === "The right support.\nThe right time. The right impact.")
                        The right support.<br>The right time. <span>{{ $copy['hero']['the_right_impact'] }}</span>
                    @else
                        {!! nl2br(e(data_get($page, 'content.heading'))) !!}
                    @endif
                </h1>
                <p>{{ data_get($page, 'content.intro', 'VALYNK helps families find the right specialist support for your child, at every stage of growth and development.') }}</p>
                <div class="family-actions">
                    @if (auth()->user()?->account_type === 'Family' && ! auth()->user()->is_admin)
                        <a class="button" href="{{ route('account.family.documents') }}">{{ $copy['hero']['my_family_documents'] }} <i class="fa-regular fa-folder" aria-hidden="true"></i></a>
                    @endif
                    <a class="button" href="#family-solutions">{{ $copy['hero']['find_support_for_my_child'] }} <i class="fa-solid fa-arrow-right"></i></a>
                    <a class="family-guide" href="{{ route('development.landing') }}">{{ $copy['hero']['not_sure_where_to_start'] }}<strong>{{ $copy['hero']['take_the_guide'] }} <i class="fa-solid fa-arrow-right"></i></strong></a>
                </div>
            </div>
            <div class="family-hero-image" role="img" aria-label="{{ $copy['hero']['image_description'] }}" style="--page-image: url('{{ asset($copy['hero']['image_path']) }}')"></div>
        </section>
        <section class="family-layout container-fluid">
            <div class="family-main">
                <div class="journey-heading">
                    <div>
                        <h2>{{ $copy['journey']['the_valynk_child_development_journey'] }}</h2>
                        <p>{{ $copy['journey']['the_valynk_child_development_journey_description'] }}</p>
                    </div>
                    <a href="{{ route('development.landing') }}">{{ $copy['journey']['learn_more_about_the_journey'] }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="journey">
                    <article>
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <h3>{{ $copy['journey']['1_understand'] }}</h3>
                        <strong>{{ $copy['journey']['know_your_child'] }}</strong>
                        <p>{{ $copy['journey']['know_your_child_description'] }}</p>
                    </article>
                    <article>
                        <i class="fa-solid fa-dumbbell"></i>
                        <h3>{{ $copy['journey']['2_strengthen'] }}</h3>
                        <strong>{{ $copy['journey']['build_the_foundation'] }}</strong>
                        <p>{{ $copy['journey']['build_the_foundation_description'] }}</p>
                    </article>
                    <article>
                        <i class="fa-solid fa-compass"></i>
                        <h3>{{ $copy['journey']['3_direct'] }}</h3>
                        <strong>{{ $copy['journey']['discover_direction'] }}</strong>
                        <p>{{ $copy['journey']['discover_direction_description'] }}</p>
                    </article>
                    <article>
                        <i class="fa-solid fa-chart-line active-icon"></i>
                        <h3>{{ $copy['journey']['4_develop'] }}</h3>
                        <strong>{{ $copy['journey']['build_capabilities'] }}</strong>
                        <p>{{ $copy['journey']['build_capabilities_description'] }}</p>
                    </article>
                    <article>
                        <i class="fa-solid fa-seedling active-icon"></i>
                        <h3>{{ $copy['journey']['5_thrive'] }}</h3>
                        <strong>{{ $copy['journey']['progress_evolve'] }}</strong>
                        <p>{{ $copy['journey']['progress_evolve_description'] }}</p>
                    </article>
                </div>

                <div class="solutions-heading">
                    <div>
                        <h2>{{ $copy['journey']['explore_all_family_solutions'] }}</h2>
                        <p>{{ $copy['journey']['explore_all_family_solutions_description'] }}</p>
                    </div>
                    <a href="{{ route('development.landing') }}#solutions">{{ $copy['journey']['view_all_solutions'] }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="family-solutions" id="family-solutions">
                    @foreach ([
                        ['performance-confidence', 'user', 'purple', $copy['solutions']['performance_potential_title'], $copy['solutions']['performance_potential_description']],
                        ['career-discovery', 'compass', 'blue', $copy['solutions']['career_discovery_future_direction_title'], $copy['solutions']['career_discovery_future_direction_description']],
                        ['academic-learning', 'book-open', 'green', $copy['solutions']['academic_learning_support_title'], $copy['solutions']['academic_learning_support_description']],
                        ['talent-ability', 'star', 'red', $copy['solutions']['talent_ability_development_title'], $copy['solutions']['talent_ability_development_description']],
                        ['leadership-life', 'people-group', 'pink', $copy['solutions']['leadership_life_capabilities_title'], $copy['solutions']['leadership_life_capabilities_description']],
                        ['wellbeing', 'heart', 'teal', $copy['solutions']['emotional_wellbeing_support_title'], $copy['solutions']['emotional_wellbeing_support_description']],
                        ['wellbeing', 'person-running', 'orange', $copy['solutions']['health_physical_wellbeing_title'], $copy['solutions']['health_physical_wellbeing_description']],
                        ['digital-skills', 'desktop', 'pink', $copy['solutions']['digital_future_skills_title'], $copy['solutions']['digital_future_skills_description']],
                        ['academic-learning', 'graduation-cap', 'blue', $copy['solutions']['exam_school_success_title'], $copy['solutions']['exam_school_success_description']],
                        ['specialised-support', 'ellipsis', 'slate', $copy['solutions']['specialised_child_services_title'], $copy['solutions']['specialised_child_services_description']],
                    ] as [$key, $icon, $tone, $title, $description])
                        @if (isset($solutions[$key]))
                            <article class="family-solution tone-{{ $tone }}">
                                <i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>
                                <div>
                                    <h3>{{ $title }}</h3>
                                    <p>{{ $description }}</p>
                                </div>
                                <a class="family-solution-explore" href="{{ route('development.landing') }}#solution-card-{{ $key }}" aria-label="Explore {{ $title }}">{{ $copy['solutions']['explore_solutions'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            </article>
                        @endif
                    @endforeach
                </div>

                <section class="family-assurances" aria-label="Family support highlights">
                    <article><i class="fa-solid fa-people-group" aria-hidden="true"></i><span><strong>{{ $copy['highlights']['supporting_children_aged_518'] }}</strong>{{ $copy['highlights']['from_early_years_to_young_adulthood'] }}</span></article>
                    <article><i class="fa-regular fa-star" aria-hidden="true"></i><span><strong>{{ $copy['highlights']['across_all_key_development_areas'] }}</strong>{{ $copy['highlights']['academic_personal_social_future_ready'] }}</span></article>
                    <article><i class="fa-solid fa-seedling" aria-hidden="true"></i><span><strong>{{ $copy['highlights']['flexible_journey_your_pace'] }}</strong>{{ $copy['highlights']['start_where_you_are_grow_from'] }}</span></article>
                    <article><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span><strong>{{ $copy['highlights']['one_trusted_platform'] }}</strong>{{ $copy['highlights']['all_the_support_your_family_needs'] }}</span></article>
                </section>
            </div>

            <aside class="family-aside" aria-label="Family guidance and support">
                <section class="family-reasons">
                    <h2>{{ $copy['why_families_choose_valynk']['why_families_choose_valynk'] }}</h2>
                    <article><i class="fa-solid fa-calendar-check" aria-hidden="true"></i><span><strong>{{ $copy['why_families_choose_valynk']['verified_vetted_experts'] }}</strong>{{ $copy['why_families_choose_valynk']['only_qualified_trusted_professionals'] }}</span></article>
                    <article><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span><strong>{{ $copy['why_families_choose_valynk']['evidence_based_matching'] }}</strong>{{ $copy['why_families_choose_valynk']['matches_based_on_your_child_s'] }}</span></article>
                    <article><i class="fa-solid fa-link" aria-hidden="true"></i><span><strong>{{ $copy['why_families_choose_valynk']['age_sensitive_guidance'] }}</strong>{{ $copy['why_families_choose_valynk']['support_that_fits_your_child_s'] }}</span></article>
                    <article><i class="fa-regular fa-star" aria-hidden="true"></i><span><strong>{{ $copy['why_families_choose_valynk']['whole_child_approach'] }}</strong>{{ $copy['why_families_choose_valynk']['mind_skills_direction_and_wellbeingall_connected'] }}</span></article>
                    <article><i class="fa-solid fa-user" aria-hidden="true"></i><span><strong>{{ $copy['why_families_choose_valynk']['track_progress_outcomes'] }}</strong>{{ $copy['why_families_choose_valynk']['see_what_s_working_and_plan'] }}</span></article>
                </section>
                <section class="family-guide-card" id="quick-guide">
                    <h2>{{ $copy['guide']['not_sure_where_to_start'] }}</h2>
                    <p>{{ $copy['guide']['not_sure_where_to_start_description'] }}</p>
                    <i class="fa-solid fa-clipboard-check family-guide-icon" aria-hidden="true"></i>
                    <a class="button" href="{{ route('development.landing') }}">{{ $copy['guide']['take_the_quick_guide'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </section>
                <section class="family-help-card">
                    <h2>{{ $copy['support']['need_help_choosing'] }}</h2>
                    <p>{{ $copy['support']['need_help_choosing_description'] }}</p>
                    <a href="{{ route('contact') }}"><i class="fa-regular fa-message" aria-hidden="true"></i> {{ $copy['support']['contact_us'] }}</a>
                    <a href="tel:+254784422325"><i class="fa-solid fa-phone" aria-hidden="true"></i> +254 784 422 325</a>
                </section>
            </aside>
        </section>
    </main>
@include('partials.authenticated-chat')
@include('partials.footer')
</body></html>
