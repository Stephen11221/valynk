@php
    $landing = $copy['performance_confidence_landing'];
    $panel = array_replace(
        $sharedCopy['child_support'],
        $copy['flagship'],
        array_diff_assoc($sharedCopy['child_support'], config('site-page-copy.home.child_support')),
    );
    $programArt = ['academic-learning', 'career-discovery', 'talent-ability', 'leadership-life', 'digital-skills', 'specialised-support'];
    $accountUrl = auth()->check()
        ? route(auth()->user()->can('use-family-workspace') ? 'development.workspace' : 'development.home')
        : (isset($solutions['performance-confidence']) ? route('development.family.access', 'performance-confidence') : route('register'));
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $landing['introduction'] }}">
    <title>{{ $landing['browser_title'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/solutions.css') }}?v={{ filemtime(public_path('css/solutions.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ filemtime(public_path('css/home.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/child-overview.css') }}?v={{ filemtime(public_path('css/child-overview.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/journey.css') }}?v={{ filemtime(public_path('css/journey.css')) }}">
</head>
<body class="marketing-page journey-page">
    @include('partials.navbar')

    <main id="top">
        @can('manage-admin')
            <nav class="child-overview-admin-actions" aria-label="Child Development content management">
                <a href="{{ route('admin.pages.edit', 'solutions') }}"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit page content</a>
                <a href="{{ route('admin.solutions.index') }}"><i class="fa-solid fa-list-check" aria-hidden="true"></i> Manage solutions</a>
                <a href="{{ route('admin.solutions.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add solution</a>
            </nav>
        @endcan
        <a class="program-skip" href="{{ route('development.landing') }}#solutions">Explore Child Development Support</a>
        <section class="journey" aria-labelledby="child-overview-title">
            <img src="{{ asset($landing['image_path']) }}" alt="{{ $landing['image_description'] }}" fetchpriority="high">
            <div class="journey-copy">
                <span class="age-label">{{ $landing['eyebrow'] }}</span>
                <h1 id="child-overview-title">{{ $landing['heading'] }} <span>{{ $landing['heading_accent'] }}</span></h1>
                <p>{{ $landing['introduction'] }}</p>
                <div class="journey-links">
                    <a class="gold-link" href="{{ isset($solutions['performance-confidence']) ? '#child-development' : '#solutions' }}">Explore This Program <span aria-hidden="true">↓</span></a>
                    <a href="{{ route('development.demo') }}">Try the family dashboard</a>
                    @guest
                        <a href="{{ isset($solutions['performance-confidence']) ? route('development.family.access', ['performance-confidence', 'step' => 'login']) : route('login') }}">Sign In to My Account</a>
                    @else
                        <a href="{{ $accountUrl }}">My Dashboard</a>
                    @endguest
                </div>
            </div>
        </section>

        <ul class="benefits home-frame">
            @foreach ([
                ['brain', 'Mindset & Self-Belief', 'Build confidence, motivation and a growth mindset.'],
                ['bullseye', 'Focus & Self-Discipline', 'Develop concentration, responsibility and productive habits.'],
                ['shield-halved', 'Emotional Resilience', 'Strengthen emotional intelligence and positive behaviour.'],
                ['chart-line', 'Lifelong Performance', 'Build the foundations for academic and lifelong success.'],
            ] as [$icon, $title, $description])
                <li><svg aria-hidden="true"><use href="{{ asset('images/development-icons.svg') }}#{{ $icon }}"/></svg><div><strong>{{ $title }}</strong>{{ $description }}</div></li>
            @endforeach
        </ul>

        @isset($solutions['performance-confidence'])
        <article id="solution-card-performance-confidence" class="solution-card flagship home-frame" aria-labelledby="flagship-title">
            <header id="child-development">
                <img src="{{ $solutions['performance-confidence']['display_image_url'] ?: asset('images/development-flagship.webp') }}" alt="Smiling student writing in a notebook">
                <span class="flagship-label">Our Flagship Program</span>
                <h2 id="flagship-title">{{ $panel['heading'] }} <span>{{ $panel['heading_accent'] }}</span></h2>
                <p>{{ $panel['description'] }}</p>
                <ul>
                    @foreach (['brain' => 'Mindset', 'people-group' => 'Behaviour', 'bullseye' => 'Focus', 'shield-halved' => 'Resilience', 'sun' => 'Motivation', 'chart-line' => 'Performance'] as $icon => $label)
                        <li><svg aria-hidden="true"><use href="{{ asset('images/development-icons.svg') }}#{{ $icon }}"/></svg>{{ $label }}</li>
                    @endforeach
                </ul>
            </header>
            <div class="concerns">
                <div class="concern-head">
                    <div>
                        <h3><span aria-hidden="true">?</span>{{ $panel['questions_heading'] }}</h3>
                        <small>{{ $landing['questions_intro'] }}</small>
                    </div>
                    <div>
                        <h3><svg aria-hidden="true"><use href="{{ asset('images/development-icons.svg') }}#bullseye"/></svg>{{ $panel['interventions_heading'] }}</h3>
                        <small>{{ $landing['interventions_intro'] }}</small>
                    </div>
                </div>
                @foreach ([
                    ['school', 'mindset', 'screens', 'emotions'],
                    ['focus', 'confidence', 'habits'],
                ] as $topics)
                    @if ($loop->last)
                        <details>
                            <summary><span>View More · {{ count($topics) }} additional concerns</span><span>Show fewer concerns</span></summary>
                    @endif
                    <dl>
                        @foreach ($topics as $topic)
                            <div>
                                <dt><span aria-hidden="true">?</span>{{ $panel['question_'.$topic] }}</dt>
                                <dd>{{ $panel['intervention_'.$topic] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    @if ($loop->last)
                        </details>
                    @endif
                @endforeach
                <button class="gold-link" type="button" data-solution-open="solution-performance-confidence" aria-haspopup="dialog" aria-controls="solution-performance-confidence">Explore This Flagship Program <span aria-hidden="true">→</span></button>
                @can('manage-admin')
                    <a class="child-overview-solution-edit" href="{{ route('admin.solutions.edit', 'performance-confidence') }}">Edit solution details</a>
                @endcan
            </div>
        </article>
        @endisset

        <section id="solutions" class="programs home-frame" aria-labelledby="program-title">
            <h2 id="program-title"><span>Complimentary</span> Child Programs</h2>
            <p>{{ $landing['other_support_intro'] }}</p>
            <div class="program-grid">
                @foreach ($solutions as $key => $details)
                    @continue(in_array($key, ['performance-confidence', 'wellbeing'], true))
                    <article id="solution-card-{{ $key }}" class="solution-card program-{{ $key }}">
                        @if ($details['display_image_url'] || in_array($key, $programArt, true))
                            <img src="{{ $details['display_image_url'] ?: asset('images/development-'.$key.'.webp') }}" alt="" loading="lazy" referrerpolicy="no-referrer">
                        @endif
                        <div class="program-copy">
                            @if (in_array($key, $programArt, true) && $details['icon'] === config('solutions.'.$key.'.icon'))
                                <svg aria-hidden="true"><use href="{{ asset('images/development-icons.svg') }}#{{ $key }}"/></svg>
                            @else
                                <i class="fa-solid fa-{{ $details['icon'] }}" aria-hidden="true"></i>
                            @endif
                            <h3>{{ $details['title'] }}</h3>
                            <p>{{ $copy['solutions']['card_descriptions'][$key] ?? $details['description'] }}</p>
                            <button type="button" data-solution-open="solution-{{ $key }}" aria-haspopup="dialog" aria-controls="solution-{{ $key }}" aria-label="Explore {{ $details['title'] }}">
                                {{ $copy['solutions']['explore'] === 'Explore' ? 'Explore Program' : $copy['solutions']['explore'] }} <span aria-hidden="true">→</span>
                            </button>
                            @can('manage-admin')
                                <a class="child-overview-solution-edit" href="{{ route('admin.solutions.edit', $key) }}">Edit solution details</a>
                            @endcan
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <aside class="account-strip home-frame">
            <div><strong>One account. Every child. Continuing development.</strong>
                <p>Manage your child’s learning, progress and development journeys in one place.</p>
            </div>
            <a class="home-support-action" href="{{ $accountUrl }}">{{ auth()->check() ? 'My Dashboard' : 'Create My Account' }} <span aria-hidden="true">→</span></a>
        </aside>

        <details class="child-overview-support-details home-frame">
            <summary>{{ $landing['support_heading'] }}</summary>
            @isset($solutions['wellbeing'])
                <article id="solution-card-wellbeing" class="solution-card wellbeing-support">
                    <h3>{{ $solutions['wellbeing']['title'] }}</h3>
                    <p>{{ $solutions['wellbeing']['description'] }}</p>
                    <button type="button" data-solution-open="solution-wellbeing" aria-haspopup="dialog" aria-controls="solution-wellbeing">
                        {{ $copy['solutions']['explore'] }} {{ $solutions['wellbeing']['title'] }} →
                    </button>
                    @can('manage-admin')
                        <a href="{{ route('admin.solutions.edit', 'wellbeing') }}">Edit solution details</a>
                    @endcan
                </article>
            @endisset
            <img src="{{ asset($landing['support_image_path']) }}" alt="{{ $landing['support_image_description'] }}" loading="lazy">
            <p>{{ $landing['support_description'] }}</p>
            <div class="child-overview-support-grid">
                @foreach ([
                    ['mindset', ['growth', 'identity', 'beliefs', 'confidence']],
                    ['habits', ['concentration', 'time', 'consistency', 'distractions']],
                    ['motivation', ['purpose', 'goals', 'persistence', 'action']],
                    ['relationships', ['communication', 'family', 'teamwork', 'confidence']],
                ] as [$focusArea, $points])
                    <div>
                        <h3>{{ $landing[$focusArea.'_title'] }}</h3>
                        <ul>
                            @foreach ($points as $point)
                                <li>{{ $landing[$focusArea.'_'.$point] }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('development.sample') }}">{{ $landing['view_sample'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </details>
    </main>

    @foreach ($solutions as $key => $details)
        @include('partials.solution-dialog', ['key' => $key, 'details' => $details, 'copy' => $copy, 'loop' => $loop, 'programArt' => $programArt])
    @endforeach
    <script src="{{ asset('js/solutions.js') }}?v={{ filemtime(public_path('js/solutions.js')) }}" defer></script>
    @include('partials.authenticated-chat')
    @include('partials.footer')
</body>
</html>
