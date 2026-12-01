@php($usesFamilyDashboard = in_array(auth()->user()?->account_type, ['Family', 'Partner / Other'], true))
@php($usesInstitutionDashboard = auth()->user()?->account_type === 'Institution')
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
    @if($usesFamilyDashboard || $usesInstitutionDashboard || $usesProviderDashboard)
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
    @if($usesFamilyDashboard)
        @include('account.partials.dashboard-header')
    @elseif($usesInstitutionDashboard)
        @unless($__env->hasSection('institution-records-header'))
            @include('account.partials.institution-header')
        @endunless
    @elseif($usesProviderDashboard)
        @include('account.partials.provider-header')
    @elseif($__env->hasSection('header'))
        @yield('header')
    @else
    <header class="border-b border-slate-200 bg-white{{ $usesBrandedAccountLayout ? ' account-brand-header' : '' }}">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-5 py-4">
            <a href="{{ route('dashboard') }}" aria-label="VALYNK dashboard"><img src="{{ asset($usesBrandedAccountLayout ? 'images/valynk-marketing-logo.webp' : 'logo/logo.jpeg') }}" alt="VALYNK" class="h-10 w-auto"></a>
            <nav class="flex flex-wrap items-center gap-3 text-base font-semibold" aria-label="Account navigation">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-indigo-700' : 'text-slate-600' }} hover:text-indigo-700" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
                @if (auth()->user()?->account_type === 'Family')
                    <a href="{{ route('account.family.documents') }}" class="text-slate-600 hover:text-indigo-700">Documents</a>
                @endif
                <a href="{{ route('account.profile.edit') }}" class="{{ request()->routeIs('account.profile.*') ? 'text-indigo-700' : 'text-slate-600' }} hover:text-indigo-700" @if (request()->routeIs('account.profile.*')) aria-current="page" @endif>My profile</a>
                <a href="{{ route('development.home') }}" class="text-slate-600 hover:text-indigo-700">Child development</a>
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-indigo-700">Website</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-slate-700 hover:bg-slate-50">Log out</button></form>
            </nav>
        </div>
    </header>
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
        @include('account.partials.footer', ['footerLogo' => 'images/valynk-marketing-logo.webp', 'showProviderSupport' => $usesProviderDashboard])
    @endif
@unless ($__env->hasSection('hide-floating-chat'))
    @include('partials.authenticated-chat')
@endunless
</body>
</html>
