<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page ?? null, 'meta_description', 'Create your VALYNK account.') }}">
    <title>{{ data_get($page ?? null, 'title', 'Get Started | VALYNK') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body class="register-page">
    @include('partials.navbar')
    <main>
        <div class="register-shell">
            <section class="register-card" aria-labelledby="register-title">
                <div class="register-promo"><div class="register-promo-content">
                    <h1>
                        @if (data_get($page, 'content.heading', config('site-pages.register.content.heading')) === config('site-pages.register.content.heading'))
                            Join VALYNK.<br><span>{{ $copy['introduction']['let_s_get_you_started'] }}</span>
                        @else
                            {!! nl2br(e(data_get($page, 'content.heading'))) !!}
                        @endif
                    </h1>
                    <div class="login-rule"></div>
                    <p class="register-promo-copy">{{ data_get($page ?? null, 'content.intro', 'Create your account and unlock a world of trusted support and opportunities.') }}</p>
                    <div class="login-orbit register-orbit" aria-hidden="true">
                        <div class="login-orbit-node learning"><i class="fa-solid fa-graduation-cap"></i><span>{{ $copy['service_areas']['learning'] }}<br>{{ $copy['service_areas']['education'] }}</span></div><div class="login-orbit-node child"><i class="fa-solid fa-brain"></i><span>{{ $copy['service_areas']['child'] }}<br>{{ $copy['service_areas']['development'] }}</span></div><div class="login-orbit-node health"><i class="fa-regular fa-heart"></i><span>{{ $copy['service_areas']['health'] }}<br>{{ $copy['service_areas']['wellbeing'] }}</span></div><div class="login-orbit-node care"><i class="fa-solid fa-briefcase"></i><span>{{ $copy['service_areas']['care'] }}<br>{{ $copy['service_areas']['support'] }}</span></div><div class="login-orbit-node enrichment"><i class="fa-regular fa-star"></i><span>{{ $copy['service_areas']['enrichment'] }}<br>{{ $copy['service_areas']['talent'] }}</span></div><div class="login-orbit-node organization"><i class="fa-solid fa-building-columns"></i><span>{{ $copy['service_areas']['organization'] }}<br>{{ $copy['service_areas']['solutions'] }}</span></div><div class="login-orbit-center"><x-valynk-logo :path="$sharedCopy['navigation']['marketing_logo_path'] ?? null" alt="" /></div>
                    </div>
                    <div class="login-trust"><i class="fa-solid fa-shield-halved"></i><div><strong>{{ $copy['trust']['trusted_verified_matched_for_you'] }}</strong><span>{{ $copy['trust']['we_take_the_guesswork_out_of'] }}</span></div></div>
                </div></div>
                <div class="register-form-panel"><div class="register-form-wrap">
                    <h2 id="register-title">{{ $copy['form']['create_your_valynk_account'] }}</h2><p class="register-form-subtitle">{{ $copy['form']['create_your_valynk_account_description'] }} <a href="{{ route('login') }}">{{ $copy['form']['log_in'] }}</a></p>
                    @if ($errors->any())
                        <div class="register-error" role="alert">{{ $errors->first() }}</div>
                    @endif
                    <div class="register-step"><span class="register-step-number">1</span><div><strong>{{ $copy['form']['choose_your_account_type'] }}</strong><span>{{ $copy['form']['select_the_option_that_best_describes'] }}</span></div></div>
                    <div class="register-types" role="radiogroup" aria-label="Account type"><button class="register-type selected" type="button" role="radio" aria-checked="true" data-account-type="Individual"><i class="fa-solid fa-user"></i><strong>{{ $copy['account_types']['individual'] }}</strong><span>{{ $copy['account_types']['find_support_and_solutions_for_yourself'] }}</span></button><button class="register-type" type="button" role="radio" aria-checked="false" data-account-type="Family"><i class="fa-solid fa-user-group"></i><strong>{{ $copy['account_types']['family'] }}</strong><span>{{ $copy['account_types']['find_support_and_solutions_for_your'] }}</span></button><button class="register-type" type="button" role="radio" aria-checked="false" data-account-type="Provider"><i class="fa-solid fa-users"></i><strong>{{ $copy['account_types']['provider'] }}</strong><span>{{ $copy['account_types']['offer_your_services_and_connect_with'] }}</span></button><button class="register-type" type="button" role="radio" aria-checked="false" data-account-type="School"><i class="fa-solid fa-school"></i><strong>{{ $copy['account_types']['school'] }}</strong><span>{{ $copy['account_types']['school_description'] }}</span></button><button class="register-type" type="button" role="radio" aria-checked="false" data-account-type="Organisation"><i class="fa-solid fa-building"></i><strong>{{ $copy['account_types']['organisation'] }}</strong><span>{{ $copy['account_types']['organisation_description'] }}</span></button><button class="register-type" type="button" role="radio" aria-checked="false" data-account-type="Partner / Other"><i class="fa-solid fa-handshake"></i><strong>{{ $copy['account_types']['partner_other'] }}</strong><span>{{ $copy['account_types']['collaborate_with_us_to_create_greater'] }}</span></button></div>
                    <div class="register-step"><span class="register-step-number">2</span><div><strong>{{ $copy['form']['enter_your_details'] }}</strong></div></div>
                    <form class="register-form" method="POST" action="{{ route('register.store') }}">@csrf
                        @php
                            $accountType = old('account_type', request()->query('account_type'));
                            $accountType = match (true) {
                                $accountType === 'Institution' => 'School',
                                is_string($accountType) => $accountType,
                                default => 'Individual',
                            };
                        @endphp
                        <input type="hidden" id="account-type" name="account_type" value="{{ $accountType }}"><div class="register-fields"><div class="register-field"><label for="full-name">{{ $copy['form']['full_name'] }}</label><input id="full-name" name="name" type="text" placeholder="Enter your full name" autocomplete="name" value="{{ old('name') }}" required></div><div class="register-field"><label for="register-email">{{ $copy['form']['email_address'] }}</label><input id="register-email" name="email" type="email" placeholder="Enter your email address" autocomplete="email" value="{{ old('email') }}" required></div><div class="register-field"><label for="phone-number">{{ $copy['form']['phone_number'] }}</label><div class="register-phone"><select aria-label="Country code"><option>🇰🇪 +254</option><option>🇦🇺 +61</option><option>🇺🇸 +1</option></select><input id="phone-number" name="phone" type="tel" placeholder="712 345 678" autocomplete="tel" value="{{ old('phone') }}" required></div></div><div class="register-field register-field-icon"><label for="register-password">{{ $copy['form']['password'] }}</label><input id="register-password" name="password" type="password" placeholder="At least 12 characters" minlength="12" autocomplete="new-password" required><button class="register-eye" type="button" data-password-target="register-password" aria-label="Show password" aria-pressed="false"><i class="fa-regular fa-eye" aria-hidden="true"></i></button></div><div class="register-field register-field-icon"><label for="confirm-password">{{ $copy['form']['confirm_password'] }}</label><input id="confirm-password" name="password_confirmation" type="password" placeholder="Confirm your password" minlength="12" autocomplete="new-password" required><button class="register-eye" type="button" data-password-target="confirm-password" aria-label="Show confirm password" aria-pressed="false"><i class="fa-regular fa-eye" aria-hidden="true"></i></button></div><div class="register-field register-field-icon"><label for="location">{{ $copy['form']['location'] }}</label><select id="location" name="location"><option value="">{{ $copy['form']['select_your_location'] }}</option><option>Nairobi</option><option>Mombasa</option><option>Kisumu</option></select><i class="fa-solid fa-location-dot"></i></div></div><label class="register-terms"><input type="checkbox" name="terms" required> {{ $copy['form']['i_agree_to_valynk_s'] }} <a href="#terms">{{ $copy['form']['terms_of_use'] }}</a> {{ $copy['form']['and'] }} <a href="#privacy">{{ $copy['form']['privacy_policy'] }}</a>.</label><button class="register-submit" type="submit">{{ $copy['form']['create_account'] }} <i class="fa-solid fa-arrow-right"></i></button><p class="register-note"><i class="fa-solid fa-lock"></i>{{ $copy['form']['enter_your_details_description'] }}</p></form>
                </div></div>
            </section>
        </div>
    </main>
    @include('partials.authenticated-chat')
    @include('partials.footer')
    <script>
        const accountTypeButtons = document.querySelectorAll('.register-type');
        const accountTypeInput = document.querySelector('#account-type');
        const passwordToggles = document.querySelectorAll('.register-eye');
        const previousAccountType = accountTypeInput.value;
        const initialButton = [...accountTypeButtons].find((button) => button.dataset.accountType === previousAccountType);
        if (initialButton) {
            accountTypeButtons.forEach((button) => {
                const selected = button === initialButton;
                button.classList.toggle('selected', selected);
                button.setAttribute('aria-checked', selected ? 'true' : 'false');
            });
        }
        accountTypeInput.value = initialButton?.dataset.accountType ?? 'Individual';
        accountTypeButtons.forEach((button) => button.addEventListener('click', () => { accountTypeButtons.forEach((item) => { const selected = item === button; item.classList.toggle('selected', selected); item.setAttribute('aria-checked', selected ? 'true' : 'false');  }); accountTypeInput.value = button.dataset.accountType; }));
        passwordToggles.forEach((button) => {
            const input = document.getElementById(button.dataset.passwordTarget);
            button.addEventListener('click', () => {
                const reveal = input.type === 'password';
                input.type = reveal ? 'text' : 'password';
                button.setAttribute('aria-label', `${reveal ? 'Hide' : 'Show'} ${input.id === 'confirm-password' ? 'confirm password' : 'password'}`);
                button.setAttribute('aria-pressed', reveal ? 'true' : 'false');
                const icon = button.querySelector('i');
                icon.classList.toggle('fa-eye', !reveal);
                icon.classList.toggle('fa-eye-slash', reveal);
            });
        });
    </script>
</body>
</html>
