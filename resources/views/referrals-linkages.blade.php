<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Explore VALYNK referrals and linkages with transparent eligibility, tracking and proposed commission bands.">
    <title>Referrals &amp; Linkages | VALYNK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pg06-layout.css') }}">
</head>
<body class="pg06-page marketing-page">
    @include('partials.navbar', ['gatewayNav' => true])
    @include('partials.pg06-main')
    @include('partials.pg06-registration')
    <script id="pg06-contract" type="application/json">{!! json_encode([
        'standaloneReferralRegistration' => route('register', ['entry' => 'referral']),
        'existingAccountEntry' => route('login', ['entry' => 'referral']),
        'bands' => [
            ['id' => 'individual', 'label' => 'Individual', 'min' => 1, 'max' => 10, 'rateBps' => 1000],
            ['id' => 'small', 'label' => 'Small Group', 'min' => 11, 'max' => 30, 'rateBps' => 1200],
            ['id' => 'medium', 'label' => 'Medium Group', 'min' => 31, 'max' => 50, 'rateBps' => 1400],
            ['id' => 'large', 'label' => 'Large Group', 'min' => 51, 'max' => 100, 'rateBps' => 1600],
            ['id' => 'mass', 'label' => 'Institutional / Mass Referral', 'min' => 101, 'max' => null, 'rateBps' => 1800],
        ],
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script src="{{ asset('js/pg06-registration.js') }}" defer></script>
    @include('partials.authenticated-chat')
    @include('partials.footer')
</body>
</html>
