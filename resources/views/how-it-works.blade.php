<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', "Discover VALYNK's evidence-backed six-step matching process.") }}">
    <title>{{ data_get($page, 'title', 'How It Works | VALYNK') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}?v={{ filemtime(public_path('css/layout.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/how-it-works.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
</head>
<body class="marketing-page">
    @include('partials.navbar')

    <main id="top">
        <section class="how-hero">
            <div class="how-copy">
                <p class="eyebrow">{{ data_get($page, 'content.eyebrow', 'How it works') }}</p>
                <h1>{{ data_get($page, 'content.heading', 'Simple. Smart. Seamless.') }}</h1>
                <div class="rule"></div>
                <p>{{ data_get($page, 'content.intro', 'VALYNK makes it easy to find the right support. Our evidence-backed matching process connects you with trusted experts and organisations so you can focus on what matters most.') }}</p>
                <div class="promises">
                    <div class="promise"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><div><strong>{{ $copy['hero']['evidence_backed'] }}</strong>{{ $copy['hero']['verified_data_and_trusted_practices'] }}</div></div>
                    <div class="promise"><i class="fa-solid fa-lock" aria-hidden="true"></i><div><strong>{{ $copy['hero']['safe_confidential'] }}</strong>{{ $copy['hero']['your_privacy_and_data_security_are'] }}</div></div>
                    <div class="promise"><i class="fa-solid fa-people-group" aria-hidden="true"></i><div><strong>{{ $copy['hero']['people_centred'] }}</strong>{{ $copy['hero']['real_people_real_connections_real_impact'] }}</div></div>
                    <div class="promise"><i class="fa-solid fa-bullseye" aria-hidden="true"></i><div><strong>{{ $copy['hero']['outcome_focused'] }}</strong>{{ $copy['hero']['we_connect_for_impact_that_lasts'] }}</div></div>
                </div>
            </div>
            <div class="how-image" role="img" aria-label="{{ $copy['hero']['image_description'] }}" style="--page-image: url('{{ asset($copy['hero']['image_path']) }}')"></div>
        </section>

        <section class="process-wrap">
            <h2>{{ $copy['matching_process']['our_6_step_matching_process'] }}</h2>
            <div class="rule"></div>
            <div class="matching-steps">
                <article class="matching-step">
                    <div class="step-count">1</div>
                    <div class="step-icon"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i></div>
                    <h3>{{ $copy['matching_process']['tell_us_your_need'] }}</h3>
                    <p>{{ $copy['matching_process']['tell_us_your_need_description'] }}</p>
                </article>
                <article class="matching-step">
                    <div class="step-count">2</div>
                    <div class="step-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></div>
                    <h3>{{ $copy['matching_process']['we_search_match'] }}</h3>
                    <p>{{ $copy['matching_process']['we_search_match_description'] }}</p>
                </article>
                <article class="matching-step">
                    <div class="step-count">3</div>
                    <div class="step-icon"><i class="fa-solid fa-people-group" aria-hidden="true"></i></div>
                    <h3>{{ $copy['matching_process']['review_matches'] }}</h3>
                    <p>{{ $copy['matching_process']['review_matches_description'] }}</p>
                </article>
                <article class="matching-step">
                    <div class="step-count">4</div>
                    <div class="step-icon"><i class="fa-solid fa-handshake" aria-hidden="true"></i></div>
                    <h3>{{ $copy['matching_process']['connect_engage'] }}</h3>
                    <p>{{ $copy['matching_process']['connect_engage_description'] }}</p>
                </article>
                <article class="matching-step">
                    <div class="step-count">5</div>
                    <div class="step-icon"><i class="fa-regular fa-comments" aria-hidden="true"></i></div>
                    <h3>{{ $copy['matching_process']['receive_support'] }}</h3>
                    <p>{{ $copy['matching_process']['receive_support_description'] }}</p>
                </article>
                <article class="matching-step">
                    <div class="step-count">6</div>
                    <div class="step-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></div>
                    <h3>{{ $copy['matching_process']['achieve_better_outcomes'] }}</h3>
                    <p>{{ $copy['matching_process']['achieve_better_outcomes_description'] }}</p>
                </article>
            </div>
        </section>

        <section class="why">
            <h2>{{ $copy['why_it_works']['why_it_works'] }}</h2>
            <article class="why-item">
                <div class="why-icon"><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i></div>
                <div>
                    <strong>{{ $copy['why_it_works']['smart_matching'] }}</strong>
                    <p>{{ $copy['why_it_works']['smart_matching_description'] }}</p>
                </div>
            </article>
            <article class="why-item">
                <div class="why-icon"><i class="fa-solid fa-medal" aria-hidden="true"></i></div>
                <div>
                    <strong>{{ $copy['why_it_works']['trusted_network'] }}</strong>
                    <p>{{ $copy['why_it_works']['trusted_network_description'] }}</p>
                </div>
            </article>
            <article class="why-item">
                <div class="why-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></div>
                <div>
                    <strong>{{ $copy['why_it_works']['end_to_end_support'] }}</strong>
                    <p>{{ $copy['why_it_works']['end_to_end_support_description'] }}</p>
                </div>
            </article>
            <article class="why-item">
                <div class="why-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></div>
                <div>
                    <strong>{{ $copy['why_it_works']['measurable_impact'] }}</strong>
                    <p>{{ $copy['why_it_works']['measurable_impact_description'] }}</p>
                </div>
            </article>
        </section>
</main>
@include('partials.footer')
@include('partials.authenticated-chat')
</body>
</html>
