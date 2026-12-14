<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Coordinate learner development, sponsorships and family support with VALYNK for Organisations.">
    <title>For Organisations | VALYNK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;family=Manrope:wght@600;700;800&amp;display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/schools.css') }}">
    <link rel="stylesheet" href="{{ asset('css/organisations.css') }}">
</head>
<body class="schools-public organisations-public">
    @include('partials.navbar')

    <main class="schools-shell">
        <section class="school-hero" aria-labelledby="organisation-heading">
            <div>
                <p class="school-eyebrow">VALYNK for Organisations</p>
                <h1 id="organisation-heading">Help more people access development support.</h1>
                <p>Coordinate sponsorships, programme requests and parent support for the people your organisation serves.</p>
                <div class="school-actions">
                    @guest
                        <a class="school-button" href="{{ route('register', ['account_type' => 'Organisation']) }}">Register Your Organisation</a>
                        <a class="school-button school-button-light" href="{{ route('organisations.workspace') }}">Sign In</a>
                    @else
                        @can('manage-organisation')
                            <a class="school-button" href="{{ route('organisations.workspace') }}">Open Organisation Workspace</a>
                        @elsecan('manage-admin')
                            <a class="school-button" href="{{ route('admin.organisation-requests.index') }}">Review Organisation Requests</a>
                        @else
                            <a class="school-button" href="{{ route('contact', ['subject' => 'Organisation partnerships']) }}">Contact VALYNK</a>
                        @endcan
                    @endguest
                    <a class="school-button school-button-light" href="#organisation-services">Explore Services</a>
                </div>
            </div>
            <img src="{{ asset('images/institutions-hero.webp') }}" alt="Organisation team working together" fetchpriority="high">
        </section>

        <section class="school-section" id="organisation-services" aria-labelledby="organisation-services-heading">
            <h2 id="organisation-services-heading">Support for organisations</h2>
            <div class="school-pathways">
                @foreach (['sponsorships', 'assessments', 'programmes', 'webinars'] as $module)
                    @php($service = config('organisations.modules.'.$module))
                    <article class="school-panel">
                        <i class="fa-solid fa-{{ $service['icon'] }} school-icon" aria-hidden="true"></i>
                        <h3>{{ $service['label'] }}</h3>
                        <p>{{ $service['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    </main>
    @include('partials.footer')
</body>
</html>
