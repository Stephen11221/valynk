<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Access Your VALYNK Account</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&amp;family=Manrope:wght@700;800&amp;display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
    @include('development.partials.flow-styles')
</head>
<body class="marketing-page development-flow development-access">
    @include('partials.navbar')
    <main class="development-screen">
        <nav class="development-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('development.landing') }}">Child Development</a><span>Account Access</span></nav>
        <div class="development-access-grid">
            <aside class="development-access-story">
                <img src="{{ asset('images/families-hero.webp') }}" alt="Parents and their child using a tablet together">
                <div><h2>Get a Personalised Development Report</h2><p>Save your child’s assessment, review their strengths and find relevant support.</p></div>
            </aside>
            <section class="development-card">
                <h1>Access Your VALYNK Account</h1>
                <p>Use your account to create or select a child profile and complete the 12-question assessment.</p>
                <div class="development-pair">
                    <section class="development-card development-tint"><h2>Log In to My Account</h2><p>Continue with your saved child profiles and assessments.</p><a class="development-action secondary" href="{{ route('development.login') }}">Log In and Continue →</a></section>
                    <section class="development-card development-warm"><h2>Create a New Account</h2><p>Start a family account and add your child’s profile.</p><a class="development-action" href="{{ route('development.register', ['flow' => 'development']) }}">Create My Account →</a></section>
                </div>
            </section>
        </div>
    </main>
@include('partials.footer')
</body>
</html>
