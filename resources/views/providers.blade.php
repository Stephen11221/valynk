<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', 'Grow your practice and impact with VALYNK.') }}">
    <title>{{ data_get($page, 'title', 'For Providers | VALYNK') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/providers.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
</head>
<body class="marketing-page">
    @include('partials.navbar')

    <main id="top">
        <section class="provider-layout">
            <div class="provider-main">
                <p class="eyebrow">{{ data_get($page, 'content.eyebrow', 'For providers') }}</p>
                <h1>{{ data_get($page, 'content.heading', 'Grow Your Impact. Expand Your Reach.') }}</h1>
                <div class="rule"></div>
                <p class="provider-intro">{{ data_get($page, 'content.intro', 'VALYNK connects you with the right people and organisations that need your expertise. Join a trusted network of verified Providers and grow your impact.') }}</p>
                <div class="provider-benefits" id="provider-benefits">
                    <article><i class="fa-solid fa-people-group"></i><h3>{{ $copy['benefits']['increase_visibility'] }}</h3><p>{{ $copy['benefits']['increase_visibility_description'] }}</p></article>
                    <article><i class="fa-solid fa-handshake"></i><h3>{{ $copy['benefits']['quality_connections'] }}</h3><p>{{ $copy['benefits']['quality_connections_description'] }}</p></article>
                    <article><i class="fa-solid fa-chart-line"></i><h3>{{ $copy['benefits']['grow_your_impact'] }}</h3><p>{{ $copy['benefits']['grow_your_impact_description'] }}</p></article>
                    <article><i class="fa-solid fa-shield-halved"></i><h3>{{ $copy['benefits']['build_trust'] }}</h3><p>{{ $copy['benefits']['build_trust_description'] }}</p></article>
                    <article><i class="fa-solid fa-diagram-project"></i><h3>{{ $copy['benefits']['ongoing_support'] }}</h3><p>{{ $copy['benefits']['ongoing_support_description'] }}</p></article>
                </div>
            </div>
            <aside class="provider-aside">
                <div class="provider-photo" role="img" aria-label="{{ $copy['benefits']['image_description'] }}" style="--page-image: url('{{ asset($copy['benefits']['image_path']) }}')"></div>
                <div class="join-card">
                    <h2>{{ $copy['benefits']['ready_to_join'] }}</h2>
                    <p>{{ $copy['benefits']['ready_to_join_description'] }}</p>
                    <a class="button" href="{{ route('register', ['account_type' => 'Provider']) }}">{{ $copy['benefits']['join_as_a_provider'] }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </aside>
        </section>

        <section class="provider-values">
            <div class="value-title">
                <i class="fa-solid fa-award"></i>
                <h2>{{ $copy['values']['we_value'] }}<br>{{ $copy['values']['providers_who'] }}</h2>
            </div>
            <article>
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <strong>{{ $copy['values']['deliver_results'] }}</strong>
                    <p>{{ $copy['values']['deliver_results_description'] }}</p>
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

        <section class="provider-process">
            <h2>{{ $copy['process']['how_valynk_works_for_providers'] }}</h2>
            <div class="rule"></div>
            <div class="provider-steps">
                <article>
                    <i class="fa-solid fa-user-plus"></i>
                    <h3>{{ $copy['process']['1_register'] }}</h3>
                    <p>{{ $copy['process']['1_register_description'] }}</p>
                </article>
                <article>
                    <i class="fa-solid fa-clipboard-check"></i>
                    <h3>{{ $copy['process']['2_get_matched'] }}</h3>
                    <p>{{ $copy['process']['2_get_matched_description'] }}</p>
                </article>
                <article>
                    <i class="fa-solid fa-handshake"></i>
                    <h3>{{ $copy['process']['3_connect'] }}</h3>
                    <p>{{ $copy['process']['3_connect_description'] }}</p>
                </article>
                <article>
                    <i class="fa-solid fa-calendar-days active-step"></i>
                    <h3>{{ $copy['process']['4_deliver'] }}</h3>
                    <p>{{ $copy['process']['4_deliver_description'] }}</p>
                </article>
                <article>
                    <i class="fa-solid fa-chart-line active-step"></i>
                    <h3>{{ $copy['process']['5_grow'] }}</h3>
                    <p>{{ $copy['process']['5_grow_description'] }}</p>
                </article>
            </div>
        </section>
    </main>
@include('partials.footer')
@include('partials.authenticated-chat')
</body></html>
