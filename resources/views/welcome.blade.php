<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', 'Evidence-backed matching that delivers.') }}">
    <title>{{ data_get($page, 'title', 'VALYNK | The link that delivers') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ filemtime(public_path('css/home.css')) }}">
</head>
<body class="marketing-page home-page">
    @include('partials.navbar')

    <main id="top">
        <section class="hero">
            <div class="shell hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow">{{ data_get($page, 'content.eyebrow', 'Evidence-backed matching that delivers') }}</p>
                    <h1>
                        @if (data_get($page, 'content.heading', "The Right Connection.\nMeasurable Impact.") === "The Right Connection.\nMeasurable Impact.")
                            The Right Connection.<br>Measurable <span class="accent">{{ $copy['hero']['impact'] }}</span>
                        @else
                            {!! nl2br(e(data_get($page, 'content.heading'))) !!}
                        @endif
                    </h1>
                    <p>
                        {{ data_get($page, 'content.intro', 'VALYNK connects people and organisations to the right expertise and opportunities through evidence-based matching, so every connection creates meaningful outcomes.') }}
                    </p>
                </div>

                <div class="hero-art" role="img" aria-label="{{ $copy['hero']['image_description'] }}" style="--page-image: url('{{ asset($copy['hero']['image_path']) }}')"></div>
            </div>
        </section>

        <div class="home-support-grid">
            @include('partials.home-support', [
                'panel' => $copy['child_support'],
                'panelId' => 'child-development',
                'questionIcon' => 'circle-xmark',
                'summaryIcon' => 'bullseye',
                'actionUrl' => auth()->check() ? route('development.landing') : route('development.register', ['flow' => 'development']),
                'showAssessmentIntro' => auth()->check(),
            ])
            @include('partials.home-support', [
                'panel' => $copy['adult_support'],
                'panelId' => 'parent-adult-support',
                'questionIcon' => 'circle-question',
                'summaryIcon' => 'seedling',
                'actionUrl' => auth()->check() ? route('contact') : route('register', ['account_type' => 'Individual']),
            ])
        </div>

        @auth
            <dialog class="home-development-dialog" id="development-intro" aria-labelledby="development-intro-title">
                <div class="home-development-preview">
                    <img src="{{ asset($copy['child_support']['image_path']) }}" alt="{{ $copy['child_support']['image_description'] }}" loading="lazy">
                    <div>
                        <form method="dialog"><button class="home-dialog-close" aria-label="Close assessment introduction">&times;</button></form>
                        <p class="eyebrow">Child Development Support</p>
                        <h2 id="development-intro-title">{{ $copy['child_support']['heading'] }} <span>{{ $copy['child_support']['heading_accent'] }}</span></h2>
                        <p>The free 12-question assessment helps you identify strengths, choose development priorities and review practical next steps.</p>
                        <div class="home-dialog-actions">
                            <a class="home-support-action" href="{{ route('development.access') }}">Start My Child’s Free Assessment <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            <a href="{{ route('development.landing') }}">Learn About Child Development</a>
                        </div>
                    </div>
                </div>
            </dialog>
        @endauth

        <section class="home-category-strip" id="other-child-development" aria-labelledby="home-category-title">
            <h2 id="home-category-title"><i class="fa-solid fa-layer-group" aria-hidden="true"></i>{{ $copy['child_categories']['heading'] }}</h2>
            <ul class="home-category-list">
                @foreach ([
                    ['academic', 'graduation-cap'],
                    ['career', 'compass'],
                    ['talent', 'trophy'],
                    ['leadership', 'people-group'],
                    ['digital', 'laptop'],
                    ['specialised', 'heart-pulse'],
                ] as [$category, $icon])
                    <li class="home-category home-category-{{ $category }}">
                        <i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>
                        <h3>{{ $copy['child_categories'][$category.'_title'] }}</h3>
                        <p>{{ $copy['child_categories'][$category.'_description'] }}</p>
                    </li>
                @endforeach
            </ul>
            <a class="home-support-action" href="{{ route('solutions') }}#solutions">
                {{ $copy['child_categories']['action'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </section>

        <section class="trust-strip" aria-label="Why choose VALYNK">
            <div class="shell trust-grid">
                <div class="trust">
                    <div class="trust-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div>
                        <strong>{{ $copy['trust']['trusted_verified'] }}</strong>
                        <span>{{ $copy['trust']['trusted_verified_description'] }}</span>
                    </div>
                </div>

                <div class="trust">
                    <div class="trust-icon"><i class="fa-regular fa-clock"></i></div>
                    <div>
                        <strong>{{ $copy['trust']['save_time'] }}</strong>
                        <span>{{ $copy['trust']['save_time_description'] }}</span>
                    </div>
                </div>

                <div class="trust">
                    <div class="trust-icon"><i class="fa-solid fa-people-group"></i></div>
                    <div>
                        <strong>{{ $copy['trust']['better_outcomes'] }}</strong>
                        <span>{{ $copy['trust']['better_outcomes_description'] }}</span>
                    </div>
                </div>

                <div class="trust">
                    <div class="trust-icon"><i class="fa-solid fa-globe"></i></div>
                    <div>
                        <strong>{{ $copy['trust']['wide_network'] }}</strong>
                        <span>{{ $copy['trust']['wide_network_description'] }}</span>
                    </div>
                </div>

                <div class="trust">
                    <div class="trust-icon"><i class="fa-solid fa-award"></i></div>
                    <div>
                        <strong>{{ $copy['trust']['proven_impact'] }}</strong>
                        <span>{{ $copy['trust']['proven_impact_description'] }}</span>
                    </div>
                </div>
            </div>
        </section>

        @if ($solutions || auth()->user()?->can('manage-admin'))
            <section class="home-featured" id="featured-solutions" aria-labelledby="featured-solutions-title">
                <header>
                    <h2 id="featured-solutions-title">{{ $copy['solutions']['featured'] }}</h2>
                    @can('manage-admin')
                        <a class="button" href="{{ route('admin.solutions.create', ['show_on_homepage' => 1]) }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Create a solution</a>
                    @endcan
                </header>
                @if ($solutions)
                    <div class="home-featured-grid">
                        @foreach ($solutions as $key => $details)
                            <article class="home-featured-card">
                                @if (!empty($details['display_image_url']))
                                    <img src="{{ $details['display_image_url'] }}" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
                                @endif
                                <div class="home-featured-copy">
                                    <h3>{{ $details['title'] }}</h3>
                                    <p>{{ $details['description'] }}</p>
                                    <a href="{{ route('solutions') }}#solution-card-{{ $key }}" aria-label="{{ $copy['solutions']['explore'] }} {{ $details['title'] }}">{{ $copy['solutions']['explore'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <section class="shell impact">
            <div class="impact-grid">
                <div class="metric">
                    <span class="symbol"><i class="fa-solid fa-building"></i></span>
                    <div>
                         <b>{{ $copy['impact']['successful_matches'] }}</b>
                        <small>{{ $copy['impact']['successful'] }}<br>{{ $copy['impact']['matches'] }}</small>
                    </div>
                </div>

                <div class="metric">
                    <span class="symbol"><i class="fa-solid fa-people-group"></i></span>
                    <div>
                         <b>{{ $copy['impact']['verified_providers'] }}</b>
                        <small>{{ $copy['impact']['verified'] }}<br>{{ $copy['impact']['providers'] }}</small>
                    </div>
                </div>

                <div class="metric">
                    <span class="symbol"><i class="fa-solid fa-building-columns"></i></span>
                    <div>
                         <b>{{ $copy['impact']['institutions_connected'] }}</b>
                        <small>{{ $copy['impact']['institutions'] }}<br>{{ $copy['impact']['connected'] }}</small>
                    </div>
                </div>

                <div class="metric">
                    <span class="symbol"><i class="fa-solid fa-globe"></i></span>
                    <div>
                         <b>{{ $copy['impact']['sectors_served'] }}</b>
                        <small>{{ $copy['impact']['sectors'] }}<br>{{ $copy['impact']['served'] }}</small>
                    </div>
                </div>

                <div class="metric">
                    <span class="symbol"><i class="fa-solid fa-handshake"></i></span>
                    <div>
                         <b>{{ $copy['impact']['client_satisfaction_rate'] }}</b>
                        <small>{{ $copy['impact']['client_satisfaction'] }}<br>{{ $copy['impact']['rate'] }}</small>
                    </div>
                </div>

                <div class="metric">
                    <span class="symbol"><i class="fa-solid fa-chart-line"></i></span>
                    <b class="outcome">
                        {{ $copy['impact']['stronger'] }} <em>{{ $copy['impact']['outcomes'] }}</em><br>
                        <em>{{ $copy['impact']['together'] }}</em>
                    </b>
                </div>
            </div>
        </section>

        <section class="shell process" id="how-it-works">
            <div class="process-intro">
                <p class="section-label">{{ $copy['matching_process']['how_it_works'] }}</p>
                <h2><a href="{{ route('how-it-works') }}">{{ $copy['matching_process']['simple_smart_seamless'] }}</a></h2>
            </div>

            <ol class="steps">
                @foreach ([
                    ['clipboard-list', $copy['matching_process']['tell_us_your_need_title'], $copy['matching_process']['tell_us_your_need_description']],
                    ['chart-pie', $copy['matching_process']['we_match_title'], $copy['matching_process']['we_match_description']],
                    ['clipboard-check', $copy['matching_process']['review_connect_title'], $copy['matching_process']['review_connect_description']],
                    ['chart-line', $copy['matching_process']['deliver_impact_title'], $copy['matching_process']['deliver_impact_description']],
                ] as [$icon, $title, $description])
                    <li class="step">
                        <div class="home-step-icon"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><span class="step-number">{{ $loop->iteration }}</span></div>
                        <div><strong>{{ $title }}</strong><p>{{ $description }}</p></div>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="shell solutions" id="solutions">
            <p class="section-label">{{ $copy['solutions']['solutions'] }}</p>

            <div class="solution-grid">
                <article class="solution" id="families">
                    <div class="solution-icon"><i class="fa-solid fa-people-roof"></i></div>
                    <h3>{{ $copy['solutions']['for_families'] }}</h3>
                    <p>{{ $copy['solutions']['for_families_description'] }}</p>
                    <a href="{{ route('families') }}">{{ $copy['solutions']['explore'] }} <i class="fa-solid fa-arrow-right"></i></a>
                </article>

                <article class="solution" id="providers">
                    <div class="solution-icon"><i class="fa-solid fa-user-tie"></i></div>
                    <h3>{{ $copy['solutions']['for_providers'] }}</h3>
                    <p>{{ $copy['solutions']['for_providers_description'] }}</p>
                    <a href="{{ route('providers') }}">{{ $copy['solutions']['explore'] }} <i class="fa-solid fa-arrow-right"></i></a>
                </article>

                <article class="solution" id="institutions">
                    <div class="solution-icon"><i class="fa-solid fa-building-columns"></i></div>
                    <h3>{{ $copy['solutions']['for_institutions'] }}</h3>
                    <p>{{ $copy['solutions']['for_institutions_description'] }}</p>
                    <a href="{{ route('institutions') }}">{{ $copy['solutions']['explore'] }} <i class="fa-solid fa-arrow-right"></i></a>
                </article>

                <article class="solution">
                    <div class="solution-icon"><i class="fa-solid fa-briefcase"></i></div>
                    <h3>{{ $copy['solutions']['corporate_solutions'] }}</h3>
                    <p>{{ $copy['solutions']['corporate_solutions_description'] }}</p>
                    <a href="{{ route('contact') }}">{{ $copy['solutions']['explore'] }} <i class="fa-solid fa-arrow-right"></i></a>
                </article>

                <article class="solution">
                    <div class="solution-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                    <h3>{{ $copy['solutions']['community_impact'] }}</h3>
                    <p>{{ $copy['solutions']['community_impact_description'] }}</p>
                    <a href="{{ route('contact') }}">{{ $copy['solutions']['explore'] }} <i class="fa-solid fa-arrow-right"></i></a>
                </article>
            </div>
        </section>
    </main>

    @include('partials.footer')
@include('partials.authenticated-chat')
</body>
</html>
