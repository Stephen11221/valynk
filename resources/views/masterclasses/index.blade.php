@extends('masterclasses.layout')
@section('title', 'Masterclasses')
@section('content')
<main class="mc-shell">
    @include('masterclasses.header', ['backUrl' => route('parent-support'), 'backLabel' => 'Back to Parent & Adult Support', 'closeUrl' => route('parent-support')])
    <section class="mc-hero">
        <div>
            <p class="mc-kicker">Expert-led learning</p>
            <h1>VALYNK <em>Masterclasses</em></h1>
            <p><strong>Learn Live. Watch Later. Chat with Experts. Grow Together.</strong></p>
            <p>Practical knowledge for confident parenting, stronger relationships and personal growth.</p>
        </div>
        <img src="{{ asset('images/matching-hero.webp') }}" alt="A parent and child using a tablet together" fetchpriority="high">
        <aside class="mc-hero-price"><strong>KSh {{ number_format($plans['single']['price']) }}</strong><span>per masterclass</span><span><i class="fa-solid fa-gift" aria-hidden="true"></i> Gift one free</span></aside>
    </section>
    <div class="mc-body">
        <div class="mc-feature-strip">
            @foreach ([
                ['circle-play', 'Learn Your Way', 'Attend live or watch later.'],
                ['comments', 'Ask an Expert', 'Continue the conversation from your account.'],
                ['wallet', 'Protected Credits', 'Use a credit when opening a session.'],
                ['people-group', 'For Individuals & Groups', 'Find a package for your family or organisation.'],
            ] as [$icon, $name, $copy])
                <div><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><div><strong>{{ $name }}</strong><p>{{ $copy }}</p></div></div>
            @endforeach
        </div>
        @foreach ($sessions ? collect($sessions)->groupBy(fn ($session) => $session['end']->isFuture() ? 'Upcoming Masterclasses' : 'Past Masterclasses', preserveKeys: true)->sortKeysDesc() : [] as $heading => $events)
            <section class="mc-section">
                <div class="mc-heading"><h2>{{ $heading }}</h2></div>
                <div class="mc-grid mc-two">
                    @foreach ($events as $key => $event)
                        <article class="mc-card mc-event">
                            <img src="{{ asset($event['image']) }}" alt="" loading="lazy">
                            <div><h3>{{ $event['title'] }}</h3><p>{{ $event['description'] }}</p>@include('masterclasses.event-time')</div>
                            @if ($event['end']->isFuture() || $event['recording_available'])
                                <a class="mc-button" href="{{ route('masterclasses.packages', $key) }}">Book This Masterclass <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            @else
                                <p>Recording unavailable</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
        @auth
            <div class="mc-actions"><a class="mc-button mc-outline" href="{{ route('masterclasses.dashboard') }}">My Masterclass Dashboard</a></div>
        @endauth
    </div>
</main>
@endsection
