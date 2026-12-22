@php
    $publicPages = [
        'home' => $navigation['home'],
        'about' => $navigation['about'],
        'development.landing' => $navigation['child_development'],
        'parent-support' => $navigation['parent_adult_support'],
        'providers' => $navigation['providers'],
        'schools' => $navigation['schools'],
        'organisations' => $navigation['organisations'],
        'complimentary-child-development' => 'Complimentary',
        'theory-of-change' => 'Theory of Change',
        'referrals-linkages' => 'Referrals',
        'knowledge-base' => 'Knowledge Base',
        'contact' => $navigation['contact'],
    ];
    $gatewayNav ??= true;
    $primaryPages = $publicPages;
    if ($gatewayNav) {
        $primaryPages = [
            'home' => $navigation['home'],
            'about' => $navigation['about'],
            'how-it-works' => $navigation['how_it_works'],
            'pricing' => $navigation['pricing'],
            'contact' => $navigation['contact'],
        ];
        $programPages = [
            'development.landing' => $navigation['child_development'],
            'complimentary-child-development' => 'Complimentary Child Development',
            'parent-support' => $navigation['parent_adult_support'],
            'schools' => 'Schools',
            'organisations' => 'Organisations',
            'providers' => 'Service Providers',
        ];
        $publicPages = $primaryPages + $programPages + $publicPages;
    }
    $parentSupportActive = request()->routeIs('parent-support', 'masterclasses.*');
@endphp

@unless ($gatewayNav)
    <link rel="stylesheet" href="{{ asset('css/site-typography.css') }}?v={{ filemtime(public_path('css/site-typography.css')) }}">
@endunless
<link rel="stylesheet" href="{{ asset('css/site-navbar.css') }}?v={{ filemtime(public_path('css/site-navbar.css')) }}">
<header class="site-header valynk-nav @if ($gatewayNav) gateway-nav @endif">
    <nav class="valynk-nav-inner" aria-label="Main navigation">
        <a class="valynk-nav-brand" href="{{ route('home') }}" aria-label="VALYNK home">
            <x-valynk-logo :path="$navigation['marketing_logo_path']" />
        </a>

        <button class="valynk-nav-toggle" id="nav-toggle" type="button" aria-label="Open website menu" aria-expanded="false" aria-controls="primary-links">
            <span class="valynk-menu-icon" aria-hidden="true"></span>
        </button>
        <div class="valynk-nav-links" id="primary-links">
            @foreach ($primaryPages as $name => $label)
                @php($active = $name === 'parent-support' ? $parentSupportActive : request()->routeIs($name))
                <a href="{{ route($name) }}" @class(['active' => $active]) @if ($active) aria-current="{{ request()->routeIs($name) ? 'page' : 'true' }}" @endif>{{ $label }}</a>
            @endforeach
            @if ($gatewayNav)
                <div class="stakeholder-nav">
                    <div class="wrap">
                        @foreach ($programPages as $name => $label)
                            @php($active = $name === 'parent-support' ? $parentSupportActive : request()->routeIs($name))
                            <a href="{{ route($name) }}" @class(['active' => $active]) @if ($active) aria-current="{{ request()->routeIs($name) ? 'page' : 'true' }}" @endif>{{ $label }}</a>
                        @endforeach
                        @guest
                            <a class="gateway-mobile-register" href="{{ route('register') }}">{{ $navigation['get_started'] }}</a>
                        @endguest
                    </div>
                </div>
            @endif
        </div>

        <div class="valynk-nav-actions">
            <details class="valynk-site-search valynk-nav-popover">
                <summary class="valynk-nav-icon-button" aria-label="{{ $navigation['find_a_page'] }}"><span class="valynk-search-icon" aria-hidden="true"></span>@if ($gatewayNav)<span class="gateway-search-label">Search</span>@endif</summary>
                <div class="valynk-nav-panel">
                    <label for="site-search-input">{{ $navigation['find_a_page'] }}</label>
                    <input type="search" id="site-search-input" aria-controls="site-search-results" autocomplete="off">
                    <ul id="site-search-results">
                        @foreach ($publicPages as $name => $label)
                            <li><a href="{{ route($name) }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                    <p class="site-search-empty" role="status" hidden>{{ $navigation['no_matching_pages'] }}</p>
                </div>
            </details>
            @auth
                <details class="valynk-nav-popover valynk-account-menu">
                    <summary class="valynk-nav-button">{{ $navigation['dashboard'] }} <span aria-hidden="true">▾</span></summary>
                    <div class="valynk-nav-panel">
                        <strong class="valynk-account-name">{{ auth()->user()->name }}</strong>
                        <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard') }}">{{ $navigation['dashboard'] }}</a>
                        @unless (auth()->user()->is_admin)
                            <a href="{{ route('account.profile.edit') }}">My profile</a>
                            <a href="{{ route('development.home') }}">{{ $navigation['child_development'] }}</a>
                            <a href="{{ route('masterclasses.dashboard') }}">My masterclasses</a>
                        @endunless
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">{{ $navigation['log_out'] }}</button></form>
                    </div>
                </details>
            @else
                <a class="valynk-nav-button valynk-nav-login" href="{{ route('login') }}">{{ $gatewayNav ? 'Sign In' : $navigation['login'] }}</a>
                @if ($gatewayNav || request()->routeIs('development.landing'))
                    <a class="valynk-nav-button journey-register" href="{{ route('register') }}">{{ $navigation['get_started'] }}</a>
                @endif
            @endauth
        </div>
    </nav>
</header>
<script src="{{ asset('js/site-navigation.js') }}?v={{ filemtime(public_path('js/site-navigation.js')) }}" defer></script>
