<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', 'Learn about VALYNK and the evidence-backed connections we create.') }}">
    <title>{{ data_get($page, 'title', 'About VALYNK | The link that delivers') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
</head>
<body class="about-page marketing-page">
    @include('partials.navbar')

    <main class="about-main">
        <section class="about-wrap about-hero" aria-labelledby="about-title">
            <div class="about-copy">
                <p class="about-eyebrow">{{ data_get($page, 'content.eyebrow', 'About VALYNK') }}</p>
                <h1 id="about-title">{{ data_get($page, 'content.heading', 'The Link That Delivers') }}</h1>
                <span class="about-rule" aria-hidden="true"></span>
                <p>{{ data_get($page, 'content.intro', 'VALYNK was founded with a simple belief: every connection should create opportunity, drive impact, and deliver better outcomes.') }}</p>
                <p>{{ $copy['hero']['secondary_introduction'] }}</p>
                <a class="about-button" href="#our-story">{{ $copy['hero']['our_story'] }}</a>
            </div>
            <img class="about-family" src="{{ asset($copy['hero']['image_path']) }}" alt="{{ $copy['hero']['image_description'] }}" width="1536" height="640" fetchpriority="high">
        </section>
        <section class="about-wrap about-story" id="our-story" aria-labelledby="story-title">
            <div class="about-story-copy">
                <span class="about-circle" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
                <div><h2 id="story-title">{{ $copy['story']['our_story'] }}</h2><span class="about-rule" aria-hidden="true"></span>
                    <p>{{ $copy['story']['our_story_description'] }}</p>
                    <p>{{ $copy['story']['our_commitment'] }}</p>
                </div>
            </div>
            <img class="about-team" src="{{ asset($copy['story']['image_path']) }}" alt="{{ $copy['story']['image_description'] }}" width="1536" height="640" loading="lazy">
        </section>
        <section class="about-wrap about-purpose" aria-label="Our mission, vision and values">
            <article class="about-purpose-card"><span class="about-circle" aria-hidden="true"><i class="fa-solid fa-bullseye"></i></span><div><h2>{{ $copy['mission_vision_values']['our_mission'] }}</h2><span class="about-rule" aria-hidden="true"></span><p>{{ $copy['mission_vision_values']['our_mission_description'] }}</p></div></article>
            <article class="about-purpose-card"><span class="about-circle" aria-hidden="true"><i class="fa-regular fa-eye"></i></span><div><h2>{{ $copy['mission_vision_values']['our_vision'] }}</h2><span class="about-rule" aria-hidden="true"></span><p>{{ $copy['mission_vision_values']['our_vision_description'] }}</p></div></article>
            <div class="about-values"><h2>{{ $copy['mission_vision_values']['our_values'] }}</h2><span class="about-rule" aria-hidden="true"></span><div class="about-values-grid">
                <article><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><h3>{{ $copy['mission_vision_values']['integrity'] }}</h3><p>{{ $copy['mission_vision_values']['integrity_description'] }}</p></article>
                <article><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><h3>{{ $copy['mission_vision_values']['evidence'] }}</h3><p>{{ $copy['mission_vision_values']['evidence_description'] }}</p></article>
                <article><i class="fa-solid fa-people-group" aria-hidden="true"></i><h3>{{ $copy['mission_vision_values']['impact'] }}</h3><p>{{ $copy['mission_vision_values']['impact_description'] }}</p></article>
                <article><i class="fa-regular fa-handshake" aria-hidden="true"></i><h3>{{ $copy['mission_vision_values']['partnership'] }}</h3><p>{{ $copy['mission_vision_values']['partnership_description'] }}</p></article>
                <article><i class="fa-regular fa-lightbulb" aria-hidden="true"></i><h3>{{ $copy['mission_vision_values']['innovation'] }}</h3><p>{{ $copy['mission_vision_values']['innovation_description'] }}</p></article>
            </div></div>
        </section>
    </main>

    @include('partials.authenticated-chat')
    @include('partials.footer')
</body></html>
