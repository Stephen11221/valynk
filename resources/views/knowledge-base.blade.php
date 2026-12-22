<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Find answers about VALYNK programmes, assessments, accounts, schools, organisations and support.">
    <title>Knowledge Base | VALYNK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pg09-layout.css') }}">
</head>
<body class="kb-page marketing-page">
    @include('partials.navbar', ['gatewayNav' => true])
    @php
        $knowledge = json_decode(file_get_contents(public_path('data-pg09-knowledge.json')), true);
    @endphp
    @include('partials.pg09-main')
    <script id="kb-data" type="application/json">{!! json_encode($knowledge, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script src="{{ asset('js/pg09-knowledge.js') }}" defer></script>
    @include('partials.authenticated-chat')
    @include('partials.footer')
</body>
</html>
