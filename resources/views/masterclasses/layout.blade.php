<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="same-origin">
    <title>@yield('title') | VALYNK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    @if (isset($sharedCopy))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
        <link rel="stylesheet" href="{{ asset('css/marketing.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('css/masterclasses.css') }}?v={{ filemtime(public_path('css/masterclasses.css')) }}">
</head>
<body @class(['mc-site', 'marketing-page' => isset($sharedCopy), 'mc-dashboard-body' => $dashboardLayout ?? false])>
    @if (isset($sharedCopy))
        @include('partials.navbar')
    @endif
    @yield('content')
    @if (isset($sharedCopy))
        @include('partials.footer')
    @endif
    <script src="{{ asset('js/masterclasses.js') }}" defer></script>
</body>
</html>
