<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Family Workspace | VALYNK</title>
    <link rel="stylesheet" href="{{ asset('css/family-workspace.css') }}?v={{ filemtime(public_path('css/family-workspace.css')) }}">
    @include('development.workspace.assets')
</head>
<body class="family-shell">
    <a class="skip" href="#content">Skip to content</a>
    @include('partials.navbar')
    @include('development.workspace.navigation', ['activePage' => $section])
    <main id="content">
        @if (session('status'))
            <p class="notice" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <p class="notice" role="alert">{{ $errors->first() }}</p>
        @endif
        @if ($section !== 'overview')
            <div><small class="eyebrow">Family workspace</small><h1>{{ $title }}</h1></div>
        @endif
        @if (isset($profiles) && $profiles->isNotEmpty())
            <form class="row" action="{{ route('development.workspace', $section) }}">
                @if ($section === 'programs' && request('view') === 'catalogue')
                    <input type="hidden" name="view" value="catalogue">
                @endif
                <label>Child
                    <select name="child">
                        <option value="">All children</option>
                        @foreach ($profiles as $profile)
                            <option value="{{ $profile->id }}" @selected(request()->integer('child') === $profile->id)>{{ $profile->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button>Apply filter</button>
            </form>
        @endif
        @include('development.workspace.'.$panel)
    </main>
    @include('partials.footer')
</body>
</html>
