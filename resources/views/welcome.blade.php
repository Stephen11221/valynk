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

    <div class="home-sheet">
        <main id="top">
            <section id="home-intro" class="home-intro home-frame" aria-labelledby="home-title">
                <div class="home-intro-copy">
                    <p class="eyebrow">{{ data_get($page, 'content.eyebrow', 'Evidence-backed matching that delivers') }}</p>
                    <h1 id="home-title">
                        @if (data_get($page, 'content.heading', "The Right Connection.\nMeasurable Impact.") === "The Right Connection.\nMeasurable Impact.")
                            The Right Connection.<br> Measurable <span class="accent">{{ $copy['hero']['impact'] }}</span>
                        @else
                            {!! nl2br(e(data_get($page, 'content.heading'))) !!}
                        @endif
                    </h1>
                    <p>
                        {{ data_get($page, 'content.intro', 'VALYNK connects people and organisations to the right expertise and opportunities through evidence-based matching, so every connection creates meaningful outcomes.') }}
                    </p>
                    <div class="home-intro-links">
                        <a href="#child-development" class="home-intro-primary">{{ $copy['child_support']['label'] }} <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
                        <a href="#parent-adult-support" class="home-intro-secondary">{{ $copy['adult_support']['label'] }} <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
                    </div>
                </div>
                <img class="home-intro-image" src="{{ asset($copy['hero']['image_path']) }}" alt="{{ $copy['hero']['image_description'] }}" fetchpriority="high" decoding="async">
            </section>

            <section id="home-support" class="home-support-section home-frame" aria-labelledby="home-support-title">
                <h2 id="home-support-title">Find the Right Support</h2>
                <div class="home-support-layout">
                    @include('partials.home-support', [
                        'panel' => $copy['child_support'],
                        'panelId' => 'child-development',
                        'summaryIcon' => 'bullseye',
                        'actionUrl' => route('development.landing'),
                    ])
                    @include('partials.home-support', [
                        'panel' => $copy['adult_support'],
                        'panelId' => 'parent-adult-support',
                        'summaryIcon' => 'seedling',
                        'actionUrl' => route('parent-support'),
                    ])
                </div>
            </section>

            <div class="home-information home-frame">
                <section class="home-category-strip" id="other-child-development" aria-labelledby="home-category-title">
                    <h2 id="home-category-title">{{ $copy['child_categories']['heading'] }}</h2>
                    @include('partials.child-support-categories', ['categories' => $copy['child_categories']])
                    <a class="home-support-action" href="{{ route('development.landing') }}#solutions">
                        {{ $copy['child_categories']['action'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </section>

                <section id="home-process" class="home-process" aria-labelledby="home-process-title">
                    <div class="home-section-heading">
                        <h2 id="home-process-title">{{ $copy['matching_process']['how_it_works'] }}</h2>
                    </div>
                    <ol class="home-process-steps">
                        @foreach (['tell_us_your_need', 'we_match', 'review_connect', 'deliver_impact'] as $step)
                            <li>
                                <span aria-hidden="true">{{ $loop->iteration }}</span>
                                <h3>{{ $copy['matching_process'][$step.'_title'] }}</h3>
                                <p>{{ $copy['matching_process'][$step.'_description'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </section>

                <section id="home-trust" class="home-trust" aria-labelledby="home-trust-title">
                    <h2 id="home-trust-title">Why Choose VALYNK?</h2>
                    <ul class="home-trust-list">
                        @foreach (['trusted_verified' => 'shield-halved', 'save_time' => 'clock', 'better_outcomes' => 'people-group', 'wide_network' => 'globe', 'proven_impact' => 'award'] as $point => $icon)
                            <li>
                                <i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>
                                <div>
                                    <h3>{{ $copy['trust'][$point] }}</h3>
                                    <p>{{ $copy['trust'][$point.'_description'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>

            @if ($solutions || auth()->user()?->can('manage-admin'))
                <section class="home-featured home-frame" id="featured-solutions" aria-labelledby="featured-solutions-title">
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
                                        <a href="{{ route('development.landing') }}#solution-card-{{ $key }}" aria-label="{{ $copy['solutions']['explore'] }} {{ $details['title'] }}">{{ $copy['solutions']['explore'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif

            <section id="home-impact" class="home-impact home-frame" aria-labelledby="home-impact-title">
                <h2 id="home-impact-title">{{ $copy['impact']['stronger'] }} {{ $copy['impact']['outcomes'] }} {{ $copy['impact']['together'] }}</h2>
                <dl class="home-impact-list">
                    @foreach ([
                        'successful_matches' => ['successful', 'matches'],
                        'verified_providers' => ['verified', 'providers'],
                        'institutions_connected' => ['institutions', 'connected'],
                        'sectors_served' => ['sectors', 'served'],
                        'client_satisfaction_rate' => ['client_satisfaction', 'rate'],
                    ] as $metric => [$first, $second])
                        <div>
                            <dt>{{ $copy['impact'][$first] }} {{ $copy['impact'][$second] }}</dt>
                            <dd><strong>{{ $copy['impact'][$metric] }}</strong></dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </main>

        @include('partials.footer')
    </div>
    @include('partials.authenticated-chat')
</body>
</html>
