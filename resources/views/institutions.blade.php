<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', 'Build stronger partnerships and better outcomes with VALYNK.') }}">
    <title>{{ data_get($page, 'title', 'For Institutions | VALYNK') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/institutions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
</head>
<body class="marketing-page">
    @include('partials.navbar')

    <main id="top">
        <section class="institution-layout">
            <div class="institution-main">
                <p class="eyebrow">{{ data_get($page, 'content.eyebrow', 'For institutions') }}</p>
                <h1>{{ data_get($page, 'content.heading', 'Stronger Partnerships. Better Outcomes.') }}</h1>
                <div class="rule"></div>
                <p class="institution-intro">{{ data_get($page, 'content.intro', 'VALYNK connects you with verified experts and providers who help you deliver high-impact support to the children, students and communities you serve.') }}</p>
                <div class="institution-benefits" id="institution-benefits">
                    <article><i class="fa-solid fa-people-group"></i><h3>{{ $copy['benefits']['trusted_network'] }}</h3><p>{{ $copy['benefits']['trusted_network_description'] }}</p></article>
                    <article><i class="fa-solid fa-handshake"></i><h3>{{ $copy['benefits']['quality_assurance'] }}</h3><p>{{ $copy['benefits']['quality_assurance_description'] }}</p></article>
                    <article><i class="fa-solid fa-chart-line"></i><h3>{{ $copy['benefits']['better_outcomes'] }}</h3><p>{{ $copy['benefits']['better_outcomes_description'] }}</p></article>
                    <article><i class="fa-solid fa-shield-halved"></i><h3>{{ $copy['benefits']['risk_compliance'] }}</h3><p>{{ $copy['benefits']['risk_compliance_description'] }}</p></article>
                    <article><i class="fa-solid fa-diagram-project"></i><h3>{{ $copy['benefits']['ongoing_support'] }}</h3><p>{{ $copy['benefits']['ongoing_support_description'] }}</p></article>
                </div>
            </div>
            <aside class="institution-aside">
                <div class="institution-photo" role="img" aria-label="{{ $copy['benefits']['image_description'] }}" style="--page-image: url('{{ asset($copy['benefits']['image_path']) }}')"></div>
                <div class="partner-card">
                    <h2>{{ $copy['benefits']['partner_with_us'] }}</h2>
                    <p>{{ $copy['benefits']['partner_with_us_description'] }}</p>
                    <a class="button" href="{{ route('register', ['account_type' => 'Institution']) }}">{{ $copy['benefits']['join_as_an_institution'] }} <i class="fa-solid fa-arrow-right"></i></a>
                    <p class="mt-3"><a class="font-bold underline" href="{{ route('schools') }}">Explore VALYNK for Schools</a></p>
                </div>
            </aside>
        </section>

        <section class="institution-values">
            <div class="institution-value-title">
                <i class="fa-solid fa-award"></i>
                <h2>{{ $copy['values']['we_value'] }}<br>{{ $copy['values']['institutions_who'] }}</h2>
            </div>
            <article>
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <strong>{{ $copy['values']['deliver_impact'] }}</strong>
                    <p>{{ $copy['values']['deliver_impact_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <strong>{{ $copy['values']['uphold_integrity'] }}</strong>
                    <p>{{ $copy['values']['uphold_integrity_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <strong>{{ $copy['values']['value_collaboration'] }}</strong>
                    <p>{{ $copy['values']['value_collaboration_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <strong>{{ $copy['values']['focus_on_people'] }}</strong>
                    <p>{{ $copy['values']['focus_on_people_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <strong>{{ $copy['values']['keep_improving'] }}</strong>
                    <p>{{ $copy['values']['keep_improving_description'] }}</p>
                </div>
            </article>
        </section>

        <section class="serve-section">
            <h2>{{ $copy['who_we_serve']['who_we_serve'] }}</h2>
            <div class="rule"></div>
            <div class="serve-grid">
                <article>
                    <i class="fa-solid fa-graduation-cap"></i>
                    <div>
                        <h3>{{ $copy['who_we_serve']['educational_institutions'] }}</h3>
                        <p>{{ $copy['who_we_serve']['educational_institutions_description'] }}</p>
                    </div>
                </article>
                <article>
                    <i class="fa-solid fa-people-group"></i>
                    <div>
                        <h3>{{ $copy['who_we_serve']['community_organisations'] }}</h3>
                        <p>{{ $copy['who_we_serve']['community_organisations_description'] }}</p>
                    </div>
                </article>
                <article>
                    <i class="fa-solid fa-people-roof"></i>
                    <div>
                        <h3>{{ $copy['who_we_serve']['families_individuals'] }}</h3>
                        <p>{{ $copy['who_we_serve']['families_individuals_description'] }}</p>
                    </div>
                </article>
                <article>
                    <i class="fa-solid fa-building-columns"></i>
                    <div>
                        <h3>{{ $copy['who_we_serve']['government_public_sector'] }}</h3>
                        <p>{{ $copy['who_we_serve']['government_public_sector_description'] }}</p>
                    </div>
                </article>
                <article>
                    <i class="fa-solid fa-building"></i>
                    <div>
                        <h3>{{ $copy['who_we_serve']['private_sector_funders'] }}</h3>
                        <p>{{ $copy['who_we_serve']['private_sector_funders_description'] }}</p>
                    </div>
                </article>
            </div>
        </section>
    </main>
@include('partials.authenticated-chat')
@include('partials.footer')
</body></html>
