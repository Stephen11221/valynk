<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="School training, ICT and AI programmes, parent webinars and learner development support from VALYNK.">
    <title>For Schools | VALYNK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;family=Manrope:wght@600;700;800&amp;display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/schools.css') }}">
</head>
<body class="schools-public">
    @include('partials.navbar')

    <main class="schools-shell" id="top">
        <section class="school-hero" aria-labelledby="schools-title">
            <div>
                <p class="school-eyebrow">VALYNK for Schools</p>
                <h1 id="schools-title">Develop the learner behind the performance.</h1>
                <p>Help learners build the skills to thrive in the classroom and beyond. Bring practical training, digital skills and parent support to your school.</p>
                <div class="school-actions">
                    @if(auth()->user()?->can('manage-school-workspace'))
                        <a class="school-button" href="{{ route('account.institution.school.index') }}">Open School Workspace</a>
                    @elseif(auth()->guest())
                        <a class="school-button" href="{{ route('register', ['account_type' => 'School']) }}">Join as a School</a>
                        <a class="school-button school-button-light" href="{{ route('account.institution.school.index') }}">School Sign In</a>
                    @else
                        <a class="school-button" href="{{ route('contact') }}">Contact VALYNK</a>
                    @endif
                    <a class="school-button school-button-light" href="#programmes">Explore programmes</a>
                </div>
            </div>
            <img src="{{ asset('images/child-development-students.webp') }}" width="1100" height="733" alt="Learners working together in a classroom" fetchpriority="high">
        </section>

        <section id="programmes" class="school-section" aria-labelledby="programmes-title">
            <h2 id="programmes-title">Programmes for learners and parents</h2>
            <div class="school-pathways">
                @foreach ($pathways as $key => $pathway)
                    <article class="school-panel">
                        <i class="fa-solid fa-{{ $pathway['icon'] }} school-icon" aria-hidden="true"></i>
                        <h3>{{ $pathway['heading'] }}</h3>
                        <p>{{ $pathway['description'] }}</p>
                        <ul>
                            @foreach ($pathway['topics'] as $topic)
                                <li>{{ $topic }}</li>
                            @endforeach
                        </ul>
                        @if (auth()->guest() || auth()->user()->can('manage-school-workspace'))
                            <a class="school-link" href="{{ route('account.institution.school.requests.create', $key) }}">Request {{ $pathway['title'] }} <span aria-hidden="true">→</span></a>
                        @else
                            <a class="school-link" href="{{ route('contact') }}">Ask about {{ $pathway['title'] }} <span aria-hidden="true">→</span></a>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>

        <section class="school-referrals" aria-labelledby="learner-support-title">
            <div>
                <h2 id="learner-support-title">Connect learners to the right support</h2>
                <p>Explore academic, wellbeing and specialist development support. Schools can manage learner referrals and follow progress from their workspace.</p>
            </div>
            <a class="school-button" href="{{ route('development.landing') }}">Explore Learner Support</a>
        </section>
    </main>

    @include('partials.authenticated-chat')
    @include('partials.footer')
</body>
</html>
