<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $copy['forgot_password']['title'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>
<body>
@include('partials.navbar')
<main class="mx-auto max-w-md px-5 py-20">
    <h1 class="text-3xl font-bold">{{ $copy['forgot_password']['heading'] }}</h1>
    <p class="my-3">{{ $copy['forgot_password']['description'] }}</p>
    @if(session('status')) <p role="status" class="my-4 text-emerald-700">{{ session('status') }}</p> @endif
    @error('email') <p role="alert" class="my-4 text-rose-700">{{ $message }}</p> @enderror
    <form method="POST" action="{{ route('password.email') }}" class="grid gap-4">
        @csrf
        <label class="grid gap-1">{{ $copy['forgot_password']['email'] }} <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="rounded-lg border border-slate-300 p-3"></label>
        <button type="submit" class="rounded-lg bg-indigo-700 p-3 font-semibold text-white">{{ $copy['forgot_password']['submit'] }}</button>
    </form>
    <a href="{{ route('login') }}" class="mt-5 inline-block">{{ $copy['forgot_password']['back_to_login'] }}</a>
</main>
@include('partials.footer')
@include('partials.authenticated-chat')
</body>
</html>
