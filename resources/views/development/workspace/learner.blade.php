<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My learning | VALYNK</title>
    <link rel="stylesheet" href="{{ asset('css/family-workspace.css') }}">
</head>
<body class="learner">
    <main>
        <section class="hero">
            <small class="eyebrow">My learning · Supervised view</small>
            <h1>{{ $record->child->name }}</h1>
            <h2>{{ $record->provider->service }}</h2>
        </section>
        <section class="card">
            <h2>My sessions</h2>
            @forelse ($record->appointments as $session)
                <div class="line">
                    <div><strong>{{ $session->title }}</strong><p>{{ $session->starts_at->timezone('Africa/Nairobi')->format('D j M Y, H:i') }} EAT</p></div>
                    <span class="tag">{{ $session->status }}</span>
                </div>
            @empty
                <p>Your sessions will appear here when scheduled.</p>
            @endforelse
        </section>
        <a class="btn" href="{{ route('development.workspace', 'learning-access') }}">Return to parent account</a>
    </main>
</body>
</html>
