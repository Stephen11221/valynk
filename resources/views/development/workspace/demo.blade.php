<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="default-src 'none'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self'; form-action 'none'; base-uri 'none'">
    <title>Family dashboard demo | VALYNK</title>
    <link rel="stylesheet" href="{{ asset('css/family-demo.css') }}">
    <script defer src="{{ asset('js/family-demo.js') }}"></script>
</head>
<body>
    <main id="main"><noscript>Enable JavaScript to try the family dashboard.</noscript></main>
    <section id="va" hidden data-exit="{{ route('development.landing') }}" aria-label="Personal and family account"></section>
</body>
</html>
