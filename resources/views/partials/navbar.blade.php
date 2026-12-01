@php
    $navigation = $sharedCopy['navigation'];
    $publicPages = [
        'home' => $navigation['home'],
        'about' => $navigation['about'],
        'how-it-works' => $navigation['how_it_works'],
        'solutions' => $navigation['solutions'],
        'families' => $navigation['families'],
        'providers' => $navigation['providers'],
        'institutions' => $navigation['institutions'],
        'pricing' => $navigation['pricing'],
        'contact' => $navigation['contact'],
    ];
@endphp

<header class="topbar site-header">
    <nav class="shell nav" aria-label="Main navigation">
        <a class="brand brand-image" href="{{ route('home') }}" aria-label="VALYNK home">
            <img src="{{ asset(request()->routeIs('home', 'about', 'how-it-works', 'families', 'providers', 'institutions', 'pricing', 'contact') ? $navigation['marketing_logo_path'] : $navigation['standard_logo_path']) }}" alt="VALYNK" class="brand-logo">
        </a>

        <input class="nav-toggle" id="nav-toggle" type="checkbox" aria-label="Toggle navigation menu" aria-controls="primary-links">

        <div class="links" id="primary-links">
            @foreach ($publicPages as $name => $label)
                <a href="{{ route($name) }}" @if (request()->routeIs($name)) class="active" aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            @guest
                <a class="mobile-nav-action" href="{{ route('login') }}">{{ $navigation['login'] }}</a>
                <a class="mobile-nav-action" href="{{ route('register') }}">{{ $navigation['get_started'] }}</a>
            @endguest
        </div>

        <div class="actions">
            <details class="site-search">
                <summary class="search" aria-label="Find a page"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></summary>
                <div class="site-search-panel">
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
                <a class="login" href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard') }}">{{ $navigation['dashboard'] }}</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="button" type="submit">{{ $navigation['log_out'] }}</button></form>
            @else
                <a class="login" href="{{ route('login') }}">{{ $navigation['login'] }}</a>
                <a class="button" href="{{ route('register') }}">{{ $navigation['get_started'] }} <span aria-hidden="true">→</span></a>
            @endauth
            <label class="menu" for="nav-toggle" aria-hidden="true"><i class="fa-solid fa-bars"></i></label>
        </div>
    </nav>
</header>
<script src="{{ asset('js/site-navigation.js') }}" defer></script>
