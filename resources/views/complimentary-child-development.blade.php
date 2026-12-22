<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Explore complimentary child development pathways for learning, career, talent, leadership, digital skills and specialised support.">
    <title>Complimentary Child Development | VALYNK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/pg02-layout.css') }}">
</head>
<body class="pg02-page">
    @include('partials.navbar', ['gatewayNav' => true])
    @include('partials.pg02-main')
    @include('partials.authenticated-chat')
    @include('partials.footer')
</body>
</html>
