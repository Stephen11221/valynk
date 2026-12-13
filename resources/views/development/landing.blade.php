@php
    $landing = $copy['performance_confidence_landing'];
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
</head>
<body class="marketing-page child-overview">
    @include('partials.navbar')

    <main id="top">
        @can('manage-admin')
            <nav class="child-overview-admin-actions" aria-label="Child Development content management">
                <a href="{{ route('admin.pages.edit', 'solutions') }}"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit page content</a>
                <a href="{{ route('admin.solutions.index') }}"><i class="fa-solid fa-list-check" aria-hidden="true"></i> Manage solutions</a>
                <a href="{{ route('admin.solutions.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add solution</a>
            </nav>
        @endcan
        <section class="solutions-hero" aria-labelledby="child-overview-title">
            <img class="solutions-hero-photo" src="{{ asset($landing['image_path']) }}" alt="{{ $landing['image_description'] }}" fetchpriority="high">
            <div class="solutions-copy">
                <p class="solutions-badge">{{ $landing['eyebrow'] }}</p>
                <h1 id="child-overview-title">{{ $landing['heading'] }}<br><span>{{ $landing['heading_accent'] }}</span></h1>
                <p class="child-overview-tagline">{{ $landing['hero_tagline'] }}</p>
                <p>{{ $landing['introduction'] }}</p>
                <p class="child-overview-motto"><i class="fa-solid fa-bullseye" aria-hidden="true"></i> {{ $landing['hero_motto'] }}</p>
            </div>
        </section>

        @include('partials.child-development-trust', ['trust' => $copy['trust']])

        <div class="child-overview-content">
            @include('partials.home-support', [
                'panel' => array_replace($sharedCopy['child_support'], [
                    'label' => $landing['eyebrow'],
                    'action' => $landing['find_support'],
                    'image_path' => $landing['support_image_path'],
                    'image_description' => $landing['support_image_description'],
                ]),
                'comparisonCopy' => $landing,
                'panelId' => 'child-development',
                'summaryIcon' => 'bullseye',
                'actionUrl' => auth()->check() ? route('development.home') : route('development.register', ['flow' => 'development']),
            ])

            <section id="solutions" class="child-overview-categories" aria-labelledby="other-support-title">
                <h2 id="other-support-title">Explore Child Development Support</h2>
                <p>{{ $landing['other_support_intro'] }}</p>
                <div class="solutions-grid">
                    @foreach ($solutions as $key => $details)
                        <article id="solution-card-{{ $key }}" class="solution-card tone-{{ $details['tone'] }}">
                            @if ($details['display_image_url'])
                                <img class="solution-photo solution-custom-photo" src="{{ $details['display_image_url'] }}" alt="" loading="lazy" referrerpolicy="no-referrer">
                            @else
                                <div class="solution-photo solution-photo-{{ $details['photo'] }}" aria-hidden="true"></div>
                            @endif
                            <div class="solution-card-copy">
                                <span class="solution-icon"><i class="fa-solid fa-{{ $details['icon'] }}" aria-hidden="true"></i></span>
                                <h3>{{ $details['title'] }}</h3>
                                <p>{{ $copy['solutions']['card_descriptions'][$key] ?? $details['description'] }}</p>
                                <button type="button" class="solution-explore" data-solution-open="solution-{{ $key }}" aria-haspopup="dialog" aria-controls="solution-{{ $key }}" aria-label="Explore {{ $details['title'] }}">
                                    {{ $copy['solutions']['explore'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </button>
                                @can('manage-admin')
                                    <a class="child-overview-solution-edit" href="{{ route('admin.solutions.edit', $key) }}">Edit solution details</a>
                                @endcan
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <details class="child-overview-support-details">
                <summary>{{ $landing['support_heading'] }}</summary>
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
        </div>
    </main>

    @foreach ($solutions as $key => $details)
        @include('partials.solution-dialog', ['key' => $key, 'details' => $details, 'copy' => $copy, 'loop' => $loop])
    @endforeach
    <script src="{{ asset('js/solutions.js') }}?v={{ filemtime(public_path('js/solutions.js')) }}" defer></script>
    @include('partials.footer')
    @include('partials.authenticated-chat')
</body>
</html>
