<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Family Workspace | VALYNK</title>
    @stack('styles')
    @include('development.workspace.assets')
</head>
<body class="family-shell development-flow">
    @php
        $activePage = match (true) {
            request()->routeIs('development.home') => $showProgrammes ? 'programs' : 'children',
            request()->routeIs('development.sections') => 'assessments',
            request()->routeIs('development.plans') => 'subscription',
            request()->routeIs('development.checkout') => 'payments',
            default => 'reports',
        };
    @endphp
    @include('partials.navbar')
    @include('development.workspace.navigation', ['activePage' => $activePage])
    @if (session('status'))
        <p class="family-message" role="status">{{ session('status') }}</p>
    @endif
    <main id="content">
        @yield('content')
    </main>
    @stack('scripts')
    @include('partials.footer')
</body>
</html>
