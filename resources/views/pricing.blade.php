<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', 'Simple, transparent VALYNK pricing for individuals, families, providers, and institutions.') }}"><title>{{ data_get($page, 'title', 'Pricing | VALYNK') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}"><link rel="stylesheet" href="{{ asset('css/pricing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
</head>
<body class="marketing-page">
@include('partials.navbar')
<main id="top">

        <section class="pricing-layout container-fluid">
            <div class="pricing-main">
                <p class="eyebrow">{{ data_get($page, 'content.eyebrow', 'Pricing') }}</p>
                <h1>{!! nl2br(e(data_get($page, 'content.heading', "Simple, Transparent Pricing.\nReal Value."))) !!}</h1>
                <div class="rule"></div>
                <p class="pricing-intro">{{ data_get($page, 'content.intro', "Choose the plan that fits your needs. Whether you're an individual, a family, a Provider or an Institution, there's a VALYNK plan for you.") }}</p>

                <div class="price-grid">
                    <article>
                        <div class="price-title">
                            <i class="fa-solid fa-user"></i>
                            <div>
                                <h3>{{ $copy['plans']['for_individuals'] }}</h3>
                                <p>{{ $copy['plans']['for_individuals_description'] }}</p>
                            </div>
                        </div>
                        <small>{{ $copy['plans']['from'] }}</small>
                        <h2>{{ $copy['plans']['individual_monthly_price'] }} <em>{{ $copy['plans']['mo'] }}</em></h2>
                        <ul>
                            <li>{{ $copy['plans']['expert_guidance'] }}</li>
                            <li>{{ $copy['plans']['premium_resources'] }}</li>
                            <li>{{ $copy['plans']['personalised_support'] }}</li>
                            <li>{{ $copy['plans']['secure_confidential'] }}</li>
                        </ul>
                        <a class="price-button" href="{{ route('register', ['account_type' => 'Individual']) }}">{{ $copy['plans']['choose_plan'] }} <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                    <article>
                        <div class="price-title">
                            <i class="fa-solid fa-people-group"></i>
                            <div>
                                <h3>{{ $copy['plans']['for_families'] }}</h3>
                                <p>{{ $copy['plans']['for_families_description'] }}</p>
                            </div>
                        </div>
                        <small>{{ $copy['plans']['from'] }}</small>
                        <h2>{{ $copy['plans']['family_monthly_price'] }} <em>{{ $copy['plans']['mo'] }}</em></h2>
                        <ul>
                            <li>{{ $copy['plans']['all_individual_benefits'] }}</li>
                            <li>{{ $copy['plans']['family_profiles'] }}</li>
                            <li>{{ $copy['plans']['progress_tracking'] }}</li>
                            <li>{{ $copy['plans']['priority_support'] }}</li>
                        </ul>
                        <a class="price-button" href="{{ route('register', ['account_type' => 'Family']) }}">{{ $copy['plans']['choose_plan'] }} <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                    <article>
                        <div class="price-title">
                            <i class="fa-solid fa-briefcase"></i>
                            <div>
                                <h3>{{ $copy['plans']['for_providers'] }}</h3>
                                <p>{{ $copy['plans']['for_providers_description'] }}</p>
                            </div>
                        </div>
                        <small>{{ $copy['plans']['from'] }}</small>
                        <h2>{{ $copy['plans']['provider_monthly_price'] }} <em>{{ $copy['plans']['mo'] }}</em></h2>
                        <ul>
                            <li>{{ $copy['plans']['verified_opportunities'] }}</li>
                            <li>{{ $copy['plans']['profile_visibility'] }}</li>
                            <li>{{ $copy['plans']['match_notifications'] }}</li>
                            <li>{{ $copy['plans']['analytics_dashboard'] }}</li>
                        </ul>
                        <a class="price-button featured" href="{{ route('register', ['account_type' => 'Provider']) }}">{{ $copy['plans']['choose_plan'] }} <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                    <article>
                        <div class="price-title">
                            <i class="fa-solid fa-building-columns"></i>
                            <div>
                                <h3>{{ $copy['plans']['for_institutions'] }}</h3>
                                <p>{{ $copy['plans']['for_institutions_description'] }}</p>
                            </div>
                        </div>
                        <small>{{ $copy['plans']['from'] }}</small>
                        <h2>{{ $copy['plans']['institution_monthly_price'] }} <em>{{ $copy['plans']['mo'] }}</em></h2>
                        <ul>
                            <li>{{ $copy['plans']['custom_matching'] }}</li>
                            <li>{{ $copy['plans']['institution_dashboard'] }}</li>
                            <li>{{ $copy['plans']['priority_onboarding'] }}</li>
                            <li>{{ $copy['plans']['dedicated_support'] }}</li>
                        </ul>
                        <a class="price-button" href="{{ route('register', ['account_type' => 'Institution']) }}">{{ $copy['plans']['choose_plan'] }} <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                </div>
                <p class="pricing-currency-note">{{ $copy['plans']['currency_note'] }}</p>
            </div>
            <aside class="pricing-aside">
                <div class="pricing-photo" role="img" aria-label="{{ $copy['plans']['image_description'] }}" style="--page-image: url('{{ asset($copy['plans']['image_path']) }}')"></div>
                <section class="custom-plan-card">
                    <i class="fa-solid fa-tag" aria-hidden="true"></i>
                    <div>
                        <h2>{{ $copy['custom_plan']['need_a_custom_plan'] }}</h2>
                        <p>{{ $copy['custom_plan']['need_a_custom_plan_description'] }}</p>
                        <a class="button" href="{{ route('contact', ['subject' => 'Custom plan enquiry']) }}">{{ $copy['custom_plan']['contact_sales'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </section>
            </aside>
        </section>

        <section class="pricing-assurances container-fluid">
            <article>
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>{{ $copy['assurances']['no_hidden_fees'] }}</strong>
                    <p>{{ $copy['assurances']['no_hidden_fees_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-lock"></i>
                <div>
                    <strong>{{ $copy['assurances']['secure_payments'] }}</strong>
                    <p>{{ $copy['assurances']['secure_payments_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-arrows-rotate"></i>
                <div>
                    <strong>{{ $copy['assurances']['flexible_plans'] }}</strong>
                    <p>{{ $copy['assurances']['flexible_plans_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-headset"></i>
                <div>
                    <strong>{{ $copy['assurances']['human_support'] }}</strong>
                    <p>{{ $copy['assurances']['human_support_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-award"></i>
                <div>
                    <strong>{{ $copy['assurances']['better_outcomes'] }}</strong>
                    <p>{{ $copy['assurances']['better_outcomes_description'] }}</p>
                </div>
            </article>
        </section>

    </main>
@include('partials.footer')
@include('partials.authenticated-chat')
</body></html>
