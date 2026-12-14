<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page ?? null, 'meta_description', 'Log in to your VALYNK account.') }}">
    <title>{{ data_get($page ?? null, 'title', 'Login | VALYNK') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-page">
    @include('partials.navbar')

    <main>
        <div class="login-shell">
            <section class="login-card" aria-labelledby="login-title">
                <div class="login-promo">
                    <div class="login-promo-content">
                        <h1>
                            @if (data_get($page, 'content.heading', config('site-pages.login.content.heading')) === config('site-pages.login.content.heading'))
                                One Ecosystem.<br><span>{{ $copy['introduction']['limitless_possibilities'] }}</span>
                            @else
                                {!! nl2br(e(data_get($page, 'content.heading'))) !!}
                            @endif
                        </h1>
                        <div class="login-rule"></div>
                        <p class="login-promo-copy">{{ data_get($page ?? null, 'content.intro', 'Access trusted services, verified Providers and meaningful opportunities - all in one place.') }}</p>

                        <div class="login-orbit" aria-hidden="true">
                            <div class="login-orbit-node learning"><i class="fa-solid fa-graduation-cap"></i><span>{{ $copy['service_areas']['learning'] }}<br>{{ $copy['service_areas']['education'] }}</span></div>
                            <div class="login-orbit-node child"><i class="fa-solid fa-brain"></i><span>{{ $copy['service_areas']['child'] }}<br>{{ $copy['service_areas']['development'] }}</span></div>
                            <div class="login-orbit-node health"><i class="fa-regular fa-heart"></i><span>{{ $copy['service_areas']['health'] }}<br>{{ $copy['service_areas']['wellbeing'] }}</span></div>
                            <div class="login-orbit-node care"><i class="fa-solid fa-briefcase"></i><span>{{ $copy['service_areas']['care'] }}<br>{{ $copy['service_areas']['support'] }}</span></div>
                            <div class="login-orbit-node enrichment"><i class="fa-regular fa-star"></i><span>{{ $copy['service_areas']['enrichment'] }}<br>{{ $copy['service_areas']['talent'] }}</span></div>
                            <div class="login-orbit-node organization"><i class="fa-solid fa-building-columns"></i><span>{{ $copy['service_areas']['organization'] }}<br>{{ $copy['service_areas']['solutions'] }}</span></div>
                            <div class="login-orbit-center"><x-valynk-logo :path="$sharedCopy['navigation']['marketing_logo_path'] ?? null" alt="" /></div>
                        </div>

                        <div class="login-trust">
                            <i class="fa-solid fa-shield-halved"></i>
                            <div><strong>{{ $copy['trust']['trusted_verified_matched_for_you'] }}</strong><span>{{ $copy['trust']['we_take_the_guesswork_out_of'] }}</span></div>
                        </div>
                    </div>
                </div>

                <div class="login-form-panel">
                    <div class="login-form-wrap">
                        <h2 id="login-title">{{ $copy['form']['welcome_back'] }}</h2>
                        <p class="login-form-subtitle">{{ $copy['form']['welcome_back_description'] }}</p>

                        <div class="login-tabs" aria-label="Login method">
                            <span class="login-tab active">{{ $copy['form']['email_login'] }}</span>
                        </div>

                        @if(session('status')) <p role="status">{{ session('status') }}</p> @endif
                        @if($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
                        <form id="email-panel" class="login-form" method="POST" action="{{ route('login.authenticate') }}">
                            @csrf
                            <label for="email">{{ $copy['form']['email_address'] }}</label>
                            <div class="login-field"><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Enter your email address" autocomplete="email" required><i class="fa-regular fa-envelope"></i></div>

                            <label for="password">{{ $copy['form']['password'] }}</label>
                            <div class="login-field"><input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required><button class="login-password-toggle" type="button" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div>

                            <div class="login-form-options"><label><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> {{ $copy['form']['remember_me'] }}</label><a class="login-forgot" href="{{ route('password.request') }}">{{ $copy['form']['forgot_password'] }}</a></div>
                            <button class="login-submit" type="submit">{{ $copy['form']['log_in'] }}</button>
                        </form>

                        <p class="login-signup">{{ $copy['form']['welcome_back_description_2'] }} <a href="{{ route('register') }}">{{ $copy['form']['sign_up'] }}</a></p>
                        <div class="login-security"><i class="fa-solid fa-shield-halved"></i><div><strong>{{ $copy['form']['secure_protected'] }}</strong><span>{{ $copy['form']['your_information_is_safe_with_us'] }}<br>{{ $copy['form']['we_use_industry_standard_security_to'] }}</span></div></div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    @include('partials.authenticated-chat')
    @include('partials.footer')

    <script>
        const passwordToggle = document.querySelector('.login-password-toggle');

        passwordToggle?.addEventListener('click', () => {
            const password = document.querySelector('#password');
            const icon = passwordToggle.querySelector('i');
            const isPassword = password.type === 'password';
            password.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !isPassword);
            icon.classList.toggle('fa-eye-slash', isPassword);
            passwordToggle.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    </script>
</body>
</html>
