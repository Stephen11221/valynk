@php($usesFamilyDashboard = in_array(auth()->user()?->account_type, ['Family', 'Partner / Other'], true))
@php($usesInstitutionDashboard = auth()->user()?->can('manage-institution'))
@php($usesProviderDashboard = auth()->user()?->account_type === 'Provider')
@php($usesBrandedAccountLayout = $usesProviderDashboard || auth()->user()?->account_type === 'Individual')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if($usesInstitutionDashboard) data-institution-theme="{{ auth()->user()->institution_theme ?? 'light' }}" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | VALYNK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;family=Manrope:wght@600;700;800&amp;display=swap">
    <style>
        @layer base {
            body { font-family: 'DM Sans', sans-serif; }
            h1, h2, h3, h4 { font-family: 'Manrope', sans-serif; }
        }
    </style>
    @stack('styles')
    @if($usesFamilyDashboard || $usesInstitutionDashboard || $usesProviderDashboard || request()->routeIs('account.institution.school.*'))
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    @endif
    @if($usesFamilyDashboard)
        <link rel="stylesheet" href="{{ asset('css/family-dashboard.css') }}?v={{ filemtime(public_path('css/family-dashboard.css')) }}">
        <script src="{{ asset('js/family-dashboard.js') }}?v={{ filemtime(public_path('js/family-dashboard.js')) }}" defer></script>
    @endif
    @if($usesInstitutionDashboard)
        <link rel="stylesheet" href="{{ asset('css/institution-dashboard.css') }}?v={{ filemtime(public_path('css/institution-dashboard.css')) }}">
    @endif
    @if($usesProviderDashboard)
        <link rel="stylesheet" href="{{ asset('css/provider-dashboard.css') }}?v={{ filemtime(public_path('css/provider-dashboard.css')) }}">
    @endif
    @if ($usesBrandedAccountLayout)
        <link rel="stylesheet" href="{{ asset('css/account-brand.css') }}?v={{ filemtime(public_path('css/account-brand.css')) }}">
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 @yield('body-class') {{ $usesFamilyDashboard ? 'family-dashboard' : '' }} {{ $usesInstitutionDashboard ? 'institution-dashboard' : '' }} {{ $usesProviderDashboard ? 'provider-dashboard' : '' }} {{ $usesBrandedAccountLayout ? 'account-brand' : '' }}">
    @include('partials.navbar')
    @if($usesFamilyDashboard)
        @include('partials.workspace-menu', ['toggleClass' => 'family-menu-toggle', 'sidebarId' => 'family-sidebar'])
    @elseif($usesInstitutionDashboard)
        @include('partials.workspace-menu', ['toggleClass' => 'institution-menu-toggle', 'sidebarId' => 'institution-sidebar'])
    @elseif($usesProviderDashboard)
        @include('partials.workspace-menu', ['toggleClass' => 'provider-menu-toggle', 'sidebarId' => 'provider-sidebar'])
    @endif
    <main class="mx-auto max-w-6xl px-5 py-8 sm:py-10">
        @if($usesFamilyDashboard) @include('account.partials.dashboard-sidebar') @endif
        @if($usesInstitutionDashboard) @include('account.partials.institution-sidebar') @endif
        @if($usesProviderDashboard) @include('account.partials.provider-sidebar') @endif
        @yield('content')
    </main>
    @hasSection('footer')
        @yield('footer')
    @elseif($usesFamilyDashboard)
        @include('account.partials.footer')
    @elseif ($usesBrandedAccountLayout)
        @include('account.partials.footer', ['showProviderSupport' => $usesProviderDashboard])
    @endif
@unless ($__env->hasSection('hide-floating-chat'))
    @include('partials.authenticated-chat')
@endunless
</body>
</html>
