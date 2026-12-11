@extends('masterclasses.layout')
@section('title', 'Parent & Adult Support')
@section('content')
<main class="mc-landing">
    <section class="mc-hero mc-hero-full">
        <div>
            <p class="mc-kicker">Parent & Adult Support</p>
            <h1>Confident Parenting, Stronger Relationships &amp; <em>Personal Growth.</em></h1>
            <p>Practical skills, expert guidance and personalised support to help you bring out the best in your child, strengthen your family and thrive as an individual.</p>
            <p class="mc-motto"><i class="fa-solid fa-bullseye" aria-hidden="true"></i> Right Tips. Right Approach. Right Communication.</p>
            <a class="mc-button" href="#support-paths">Choose your support path <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </div>
        <img src="{{ asset('images/about/family.png') }}" alt="Parents and children learning together at home" fetchpriority="high">
    </section>

    <div class="mc-landing-inner">
        <div class="mc-feature-strip">
            @foreach ([
                ['shield-halved', 'Trusted Experts', 'Qualified parenting and wellbeing specialists.'],
                ['people-group', 'Practical Solutions', 'Real-world strategies for everyday challenges.'],
                ['seedling', 'Personalised Guidance', 'Support that fits your family and personal needs.'],
                ['star', 'Lasting Growth', 'Build a happier, more harmonious family life.'],
            ] as [$icon, $title, $copy])
                <div><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><div><strong>{{ $title }}</strong><p>{{ $copy }}</p></div></div>
            @endforeach
        </div>

        <section class="mc-section">
            <div class="mc-heading"><h2>Do You Ever Find Yourself Asking…?</h2><p>Everyday questions parents face, with practical ways forward.</p></div>
            <dl class="mc-comparison">
                @foreach ([
                    ['Why is my child underperforming despite everything I do?', 'Understand what is holding them back and build strategies for academic success.'],
                    ['Why doesn’t my child listen to me anymore?', 'Practise communication that builds mutual respect and cooperation.'],
                    ['Why am I constantly fighting with my child over screens?', 'Set healthy, realistic screen boundaries for your family.'],
                    ['How can I discipline my child without damaging our relationship?', 'Use positive discipline, clear boundaries and consistent consequences.'],
                    ['How can I manage my anger, stress and frustration?', 'Build emotional awareness and practise healthier ways to manage stress.'],
                    ['How do I reconnect with my child?', 'Rebuild trust and manage conflict constructively.'],
                    ['Am I getting parenting right?', 'Build parenting confidence through self-awareness and practice.'],
                ] as [$question, $answer])
                    <div><dt><span>{{ $loop->iteration }}</span>{{ $question }}</dt><dd><i class="fa-solid fa-circle-check" aria-hidden="true"></i>{{ $answer }}</dd></div>
                @endforeach
            </dl>
        </section>

        <section id="support-paths" class="mc-section">
            <div class="mc-heading"><h2>Choose Your Support Path</h2><p>Find practical learning or one-to-one support for your family.</p></div>
            <div class="mc-grid mc-two">
                <article class="mc-card mc-option single">
                    <img src="{{ asset('images/matching-hero.webp') }}" alt="" loading="lazy">
                    <h3>Parenting &amp; Personal Growth <em>Masterclasses</em></h3>
                    <p>Learn live, watch recordings and bring your questions to experts.</p>
                    <ul class="mc-checks"><li>KSh {{ number_format($plans['single']['price']) }} per masterclass</li><li>One free guest with each session</li><li>Individual passes and group sponsorships</li></ul>
                    <a class="mc-button" href="{{ route('masterclasses.index') }}">Explore Premium Masterclasses <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </article>
                <article class="mc-card mc-option growth">
                    <img src="{{ asset('images/providers-hero.webp') }}" alt="" loading="lazy">
                    <h3>Specialised Personalised <em>Support</em></h3>
                    <p>Find confidential one-to-one guidance for you, your relationship or your family.</p>
                    <ul class="mc-checks"><li>Personalised needs assessment</li><li>Matching with the right professional</li><li>Virtual or in-person sessions</li></ul>
                    <a class="mc-button mc-teal" href="{{ route('get-connected') }}">Explore Personalised Support <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </article>
            </div>
        </section>
    </div>
    <p class="mc-landing-end">Empower the Parent. Develop the Child. <em>Transform the Family.</em></p>
</main>
@endsection
