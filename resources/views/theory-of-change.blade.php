<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Understand the VALYNK Theory of Change and proposed LINK intervention methodology.">
    <title>Our Theory of Change | VALYNK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pg08-layout.css') }}">
</head>
<body class="pg08-page marketing-page">
    @include('partials.navbar', ['gatewayNav' => true])
    @include('partials.pg08-main')
    @include('partials.authenticated-chat')
    @include('partials.footer')
</body>
</html>
