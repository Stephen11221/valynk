<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $signIn ? 'Sign in' : 'Create your family account' }} | VALYNK</title>
    <link rel="stylesheet" href="{{ asset('css/family-workspace.css') }}?v={{ filemtime(public_path('css/family-workspace.css')) }}">
</head>
<body class="family-access">
    @include('partials.navbar')
    <main>
        <section class="hero">
            <small class="eyebrow">Child development · Selected program</small>
            <h2>{{ $program['title'] }}</h2>
            <p>{{ $program['description'] }}</p>
            <ul>@foreach ($program['highlights'] ?? [] as $highlight)<li>{{ $highlight }}</li>@endforeach</ul>
            <a class="btn" href="{{ route('development.landing') }}#solutions">Change program</a>
        </section>
        <section class="card">
            <small class="eyebrow">Personal &amp; family</small>
            <h1>{{ $signIn ? 'Sign in to your account' : 'Create your account' }}</h1>
            <p>Continue to your family dashboard to select or add a child and start the assessment.</p>
            @if (session('status'))<p class="notice" role="status">{{ session('status') }}</p>@endif
            @if ($errors->any())<div role="alert" class="notice">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
            <form class="profile-edit" method="post" action="{{ $signIn ? route('login.authenticate') : route('development.family.store', $solution) }}">
                @csrf
                @unless ($signIn)
                    <div class="split">
                        <label>First name<input name="first_name" autocomplete="given-name" required maxlength="120" value="{{ old('first_name') }}"></label>
                        <label>Last name<input name="last_name" autocomplete="family-name" required maxlength="120" value="{{ old('last_name') }}"></label>
                        <label>Country of residence<input name="location" autocomplete="country-name" required maxlength="100" value="{{ old('location') }}"></label>
                        <label>Mobile with country code<input name="phone" type="tel" autocomplete="tel" placeholder="+254…" required maxlength="30" value="{{ old('phone') }}"></label>
                    </div>
                @endunless
                <label>Email address<input type="email" name="email" autocomplete="email" value="{{ old('email') }}" required></label>
                <label>Password<input type="password" name="password" autocomplete="{{ $signIn ? 'current-password' : 'new-password' }}" @unless ($signIn) minlength="12" @endunless required></label>
                @if ($signIn)
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                @else
                    <label>Confirm password<input type="password" name="password_confirmation" autocomplete="new-password" minlength="12" required></label>
                    <small>Use at least 12 characters.</small>
                    <label class="confirm"><input type="checkbox" name="terms" required value="1"> I agree to create a family account and store my details for support and assessment.</label>
                @endif
                <button class="primary">{{ $signIn ? 'Sign in' : 'Create my account' }}</button>
                <a href="{{ route('development.family.access', [$solution, 'step' => $signIn ? 'register' : 'login']) }}">{{ $signIn ? 'Create a new account' : 'Already have an account? Sign in' }}</a>
            </form>
        </section>
    </main>
    @include('partials.footer')
</body>
</html>
