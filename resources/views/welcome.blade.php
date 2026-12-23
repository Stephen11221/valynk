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
    <link rel="stylesheet" href="{{ asset('css/home-gateway.css') }}?v={{ filemtime(public_path('css/home-gateway.css')) }}">
</head>
<body class="marketing-page home-page">
    @include('partials.navbar')

    <div class="home-sheet">
        <main id="main">
            @php
                $heroImage = $copy['hero']['image_path'];
                $heroImageDescription = $copy['hero']['image_description'];
                if ($heroImage === 'images/home-hero.webp' && $heroImageDescription === 'Professionals collaborating around a laptop') {
                    $heroImage = 'images/valynk-family-hero.webp';
                    $heroImageDescription = 'A family learning and growing together at home';
                }
            @endphp
            <section class="hero" id="home-hero" aria-labelledby="hero-title">
                <img class="hero-family-description" src="{{ asset($heroImage) }}" alt="{{ $heroImageDescription }}" fetchpriority="high" decoding="async">
                <div class="wrap hero-stage">
                    <div class="hero-copy">
                        @php
                            $eyebrow = data_get($page, 'content.eyebrow');
                            $heading = data_get($page, 'content.heading');
                            $intro = data_get($page, 'content.intro');
                        @endphp
                        <p class="hero-kicker">{{ $eyebrow && $eyebrow !== config('site-pages.home.content.eyebrow') ? $eyebrow : 'Connect · Empower · Transform' }}</p>
                        <h1 id="hero-title">
                            @if ($heading && $heading !== config('site-pages.home.content.heading'))
                                {!! nl2br(e($heading)) !!}
                            @else
                                The Right Connection.<br><em>Measurable {{ $copy['hero']['impact'] }}</em>
                            @endif
                        </h1>
                        <p class="hero-hook">Is your child’s performance reflecting their true potential?</p>
                        <p class="lead">{{ $intro && $intro !== config('site-pages.home.content.intro') ? $intro : 'A capable child can still struggle with focus, confidence, motivation or behaviour. VALYNK develops the mindset, habits and capabilities behind lasting performance, connects children to suitable opportunities through evidence-based matching, and empowers parents to nurture holistic growth—at school, at home and in life.' }}</p>
                        <div class="hero-actions">
                            <a class="button btn-yellow hero-action" href="#journeys">Explore Child Programs <span aria-hidden="true">↓</span></a>
                            <a class="button btn-header-outline hero-action hero-parent-action" href="{{ route('parent-support') }}">Explore Parent &amp; Adult Programs <span aria-hidden="true">→</span></a>
                            @can('manage-admin')
                                <a class="button btn-header-outline hero-action" href="{{ route('admin.pages.edit', 'home') }}">Edit homepage</a>
                            @endcan
                        </div>
                    </div>
                </div>
            </section>

            <section class="section" id="child-programs" aria-labelledby="journeys">
                <div class="wrap">
                    <h2 id="journeys" class="section-title" tabindex="-1">Child Development Programs</h2>
                    <div class="paths">
                        <article class="path child">
                            <div class="path-body">
                                <span class="path-label">Child Development</span>
                                <h3>Mindset, Behaviour &amp; <span class="accent">Performance Development</span></h3>
                                <p>Our flagship program builds the human foundation behind academic achievement and lifelong success.</p>
                                <div class="image-text">
                                    <div class="art-photo child-photo" role="img" aria-label="Two smiling school children"></div>
                                    <div><b>Our flagship development program</b><p>For children and teens aged 5–18, irrespective of school or family background.</p>
                                        <ul class="topic-list"><li>Mindset, confidence and resilience</li><li>Focus, discipline and study habits</li><li>Emotional intelligence and responsibility</li></ul>
                                    </div>
                                </div>
                                <p class="flagship-notice"><strong>More tuition. More punishment. Another school.</strong> These alone may not address the underlying mindset, behavioural and emotional challenges affecting your child’s performance.</p>
                                <div class="concerns">
                                    <h4>Does your child struggle with any of these?</h4>
                                    <dl class="pairs visible-pairs">
                                        <div class="pair"><dt>Underperformance despite potential</dt><dd>Address learning barriers and build effective study and academic habits.</dd></div>
                                        <div class="pair"><dt>Negative mindset and self-limiting attitude</dt><dd>Develop a growth mindset and a positive, can-do attitude.</dd></div>
                                        <div class="pair"><dt>Distraction and difficulty focusing</dt><dd>Build focus, self-discipline and concentration.</dd></div>
                                        <div class="pair"><dt>Low confidence and fear of failure</dt><dd>Build self-belief, resilience and courage.</dd></div>
                                    </dl>
                                    <details class="child-disclosure" id="child-more-concerns">
                                        <summary><span class="disclosure-open">View 4 more concerns and interventions</span><span class="disclosure-close">Show fewer concerns</span><span class="disclosure-icon" aria-hidden="true">+</span></summary>
                                        <dl class="pairs extra-pairs">
                                            <div class="pair"><dt>Emotional outbursts or difficulty managing emotions</dt><dd>Develop emotional intelligence and healthy emotion management.</dd></div>
                                            <div class="pair"><dt>Lack of responsibility and inconsistent habits</dt><dd>Build ownership, accountability and consistent routines.</dd></div>
                                            <div class="pair"><dt>Excessive screen time and digital distractions</dt><dd>Develop healthy digital habits and time management.</dd></div>
                                            <div class="pair"><dt>Low motivation or lack of clear goals</dt><dd>Build self-drive, goal-setting and a sense of purpose.</dd></div>
                                        </dl>
                                    </details>
                                </div>
                            </div>
                            <div class="path-action">
                                <a class="button btn-yellow integrated-cta" href="{{ route('development.landing') }}"><span class="cta-motto">Right support. Right age. Right time.</span><span class="cta-label">Explore for my Child <span class="cta-arrow" aria-hidden="true">→</span></span></a>
                            </div>
                        </article>

                        <article class="path complimentary-path">
                            <div class="path-body">
                                <span class="path-label">Complimentary Child Programs</span>
                                <h3>Discover More Ways to <span class="accent">Develop Your Child</span></h3>
                                <p>Strengthen your child’s learning, abilities and future readiness with the right specialist support.</p>
                                <div class="image-text">
                                    <div class="art-photo complimentary-photo" role="img" aria-label="Two school-age children learning through a hands-on technology project"></div>
                                    <div><b>Support beyond the flagship</b><p>Find programs suited to your child’s individual goals, strengths and specific needs.</p>
                                        <ul class="topic-list"><li>Discover strengths and interests</li><li>Build practical capabilities</li><li>Access specialist expertise</li></ul>
                                    </div>
                                </div>
                                <ul class="complimentary-list" aria-label="Six complimentary child development programs">
                                    @foreach ([
                                        ['academic', '▤', 'Close learning gaps, strengthen subject mastery and build confidence in learning.'],
                                        ['career', '◎', 'Discover strengths and interests; make purposeful education and career choices.'],
                                        ['talent', '★', 'Nurture natural talents and turn interests into meaningful abilities.'],
                                        ['leadership', '♟', 'Develop communication, sound judgement, responsibility and independence.'],
                                        ['digital', '▣', 'Build digital confidence, creativity and problem-solving for a changing world.'],
                                        ['specialised', '✚', 'Find qualified professionals for specific learning, behavioural and developmental needs.'],
                                    ] as [$category, $icon, $defaultDescription])
                                        @php
                                            $descriptionKey = $category.'_description';
                                            $description = $copy['child_categories'][$descriptionKey];
                                        @endphp
                                        <li class="complimentary-item">
                                            <div class="mini-program-heading"><span class="complimentary-icon" aria-hidden="true">{{ $icon }}</span><h4>{{ $copy['child_categories'][$category.'_title'] }}</h4></div>
                                            <p>{{ $description !== config('site-page-copy.home.child_categories.'.$descriptionKey) ? $description : $defaultDescription }}</p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="path-action">
                                <a class="button btn-teal integrated-cta" href="{{ route('complimentary-child-development') }}"><span class="cta-motto">Right expertise. Right opportunity. Right direction.</span><span class="cta-label">Explore Complimentary Child Programs <span class="cta-arrow" aria-hidden="true">→</span></span></a>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            @if ($solutions || auth()->user()?->can('manage-admin'))
                <section class="home-featured home-frame" id="featured-solutions" aria-labelledby="featured-solutions-title">
                    <header>
                        <h2 id="featured-solutions-title">{{ $copy['solutions']['featured'] }}</h2>
                        @can('manage-admin')
                            <div class="home-featured-admin">
                                <a href="{{ route('admin.solutions.index') }}">Manage solutions</a>
                                <a class="button" href="{{ route('admin.solutions.create', ['show_on_homepage' => 1]) }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Create a solution</a>
                            </div>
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
                                        @can('manage-admin')
                                            <a href="{{ route('admin.solutions.edit', $key) }}">Edit solution</a>
                                        @endcan
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif

            <section class="value-strip" aria-label="VALYNK approach">
                <div class="wrap values">
                    <div class="value"><span class="value-mark" aria-hidden="true">✓</span><div><strong>Trusted expertise</strong><small>Quality and reliability matter.</small></div></div>
                    <div class="value"><span class="value-mark" aria-hidden="true">◷</span><div><strong>Save time</strong><small>Discover relevant development options.</small></div></div>
                    <div class="value"><span class="value-mark" aria-hidden="true">↗</span><div><strong>Better outcomes</strong><small>Support aligned to development needs.</small></div></div>
                    <div class="value"><span class="value-mark" aria-hidden="true">◎</span><div><strong>Connected network</strong><small>Expertise across multiple areas.</small></div></div>
                    <div class="value"><span class="value-mark" aria-hidden="true">★</span><div><strong>Meaningful impact</strong><small>Development with a clear purpose.</small></div></div>
                </div>
            </section>
        </main>
    </div>
    @include('partials.authenticated-chat')
    @include('partials.footer')
</body>
</html>
