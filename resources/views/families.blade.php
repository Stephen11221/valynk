<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', 'Find trusted child development support with VALYNK.') }}">
    <title>{{ data_get($page, 'title', 'For Families | VALYNK') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/families.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
</head>
<body class="marketing-page">
    @include('partials.navbar')

    <main id="top">
        <section class="family-hero">
            <div class="family-copy">
                <p class="family-badge">Supporting children aged 5-18</p>
                <h1>
                    @if (data_get($page, 'content.heading', "The right support.\nThe right time. The right impact.") === "The right support.\nThe right time. The right impact.")
                        The right support.<br>The right time. <span>The right impact.</span>
                    @else
                        {!! nl2br(e(data_get($page, 'content.heading'))) !!}
                    @endif
                </h1>
                <p>{{ data_get($page, 'content.intro', 'VALYNK helps families find the right specialist support for your child, at every stage of growth and development.') }}</p>
                <div class="family-actions">
                    @if (auth()->user()?->account_type === 'Family' && ! auth()->user()->is_admin)
                        <a class="button" href="{{ route('account.family.documents') }}">My Family Documents <i class="fa-regular fa-folder" aria-hidden="true"></i></a>
                    @endif
                    <a class="button" href="#family-solutions">Find Support for My Child <i class="fa-solid fa-arrow-right"></i></a>
                    <a class="family-guide" href="{{ route('development.landing') }}">Not Sure Where to Start?<strong>Take the Guide <i class="fa-solid fa-arrow-right"></i></strong></a>
                </div>
            </div>
            <div class="family-hero-image" role="img" aria-label="Family looking at a tablet together"></div>
        </section>
        <section class="family-layout container-fluid">
            <div class="family-main">
                <div class="journey-heading">
                    <div>
                        <h2>The VALYNK Child Development Journey</h2>
                        <p>A flexible, evidence-guided pathway. Your child can enter at any stage based on their current needs.</p>
                    </div>
                    <a href="{{ route('development.landing') }}">Learn more about the journey <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="journey">
                    <article>
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <h3>1. Understand</h3>
                        <strong>Know Your Child</strong>
                        <p>Know your child's strengths, needs, challenges and potential.</p>
                    </article>
                    <article>
                        <i class="fa-solid fa-dumbbell"></i>
                        <h3>2. Strengthen</h3>
                        <strong>Build the Foundation</strong>
                        <p>Build mindset, habits, focus, confidence and resilience.</p>
                    </article>
                    <article>
                        <i class="fa-solid fa-compass"></i>
                        <h3>3. Direct</h3>
                        <strong>Discover Direction</strong>
                        <p>Explore strengths, interests and possibilities.</p>
                    </article>
                    <article>
                        <i class="fa-solid fa-chart-line active-icon"></i>
                        <h3>4. Develop</h3>
                        <strong>Build Capabilities</strong>
                        <p>Develop academic, talent, leadership and life skills.</p>
                    </article>
                    <article>
                        <i class="fa-solid fa-seedling active-icon"></i>
                        <h3>5. Thrive</h3>
                        <strong>Progress &amp; Evolve</strong>
                        <p>Track progress, measure outcomes and evolve.</p>
                    </article>
                </div>

                <div class="solutions-heading">
                    <div>
                        <h2>Explore All Family Solutions</h2>
                        <p>Choose the area you want support in. We'll match you with the most suitable experts.</p>
                    </div>
                    <a href="{{ route('solutions') }}#solutions">View all solutions <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="family-solutions" id="family-solutions">
                    @foreach ([
                        ['performance-confidence', 'user', 'purple', 'Performance & Potential', 'Improve focus, confidence, habits and academic performance.'],
                        ['career-discovery', 'compass', 'blue', 'Career Discovery & Future Direction', 'Discover strengths, explore careers and plan future pathways.'],
                        ['academic-learning', 'book-open', 'green', 'Academic & Learning Support', 'Get subject support, build study skills and address learning gaps.'],
                        ['talent-ability', 'star', 'red', 'Talent & Ability Development', 'Grow talents in sports, arts, STEM and other specialised areas.'],
                        ['leadership-life', 'people-group', 'pink', 'Leadership & Life Capabilities', 'Build leadership, communication, critical thinking and independence.'],
                        ['wellbeing', 'heart', 'teal', 'Emotional Wellbeing & Support', 'Find counselling and support for emotional regulation and mental wellbeing.'],
                        ['wellbeing', 'person-running', 'orange', 'Health & Physical Wellbeing', 'Build fitness and healthy habits for overall wellbeing.'],
                        ['digital-skills', 'desktop', 'pink', 'Digital & Future Skills', 'Explore coding, AI, digital literacy and future-ready skills.'],
                        ['academic-learning', 'graduation-cap', 'blue', 'Exam & School Success', 'Prepare for exams with revision strategies and school-readiness support.'],
                        ['specialised-support', 'ellipsis', 'slate', 'Specialised Child Services', 'Find assessments, therapies and other specialist services.'],
                    ] as [$key, $icon, $tone, $title, $description])
                        @if (isset($solutions[$key]))
                            <article class="family-solution tone-{{ $tone }}">
                                <i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>
                                <div>
                                    <h3>{{ $title }}</h3>
                                    <p>{{ $description }}</p>
                                    <a href="{{ route('solutions') }}#solution-card-{{ $key }}" aria-label="Explore {{ $title }}">Explore solutions <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        @endif
                    @endforeach
                </div>

                <section class="family-assurances" aria-label="Family support highlights">
                    <article><i class="fa-solid fa-people-group" aria-hidden="true"></i><span><strong>Supporting children aged 5–18</strong>From early years to young adulthood</span></article>
                    <article><i class="fa-regular fa-star" aria-hidden="true"></i><span><strong>Across all key development areas</strong>Academic, personal, social &amp; future ready</span></article>
                    <article><i class="fa-solid fa-seedling" aria-hidden="true"></i><span><strong>Flexible journey, your pace</strong>Start where you are, grow from there</span></article>
                    <article><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span><strong>One trusted platform</strong>All the support your family needs</span></article>
                </section>
            </div>

            <aside class="family-aside" aria-label="Family guidance and support">
                <section class="family-reasons">
                    <h2>Why Families choose VALYNK</h2>
                    <article><i class="fa-solid fa-calendar-check" aria-hidden="true"></i><span><strong>Verified &amp; Vetted Experts</strong>Only qualified, trusted professionals.</span></article>
                    <article><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span><strong>Evidence-Based Matching</strong>Matches based on your child's needs and goals.</span></article>
                    <article><i class="fa-solid fa-link" aria-hidden="true"></i><span><strong>Age-Sensitive Guidance</strong>Support that fits your child's age and developmental stage.</span></article>
                    <article><i class="fa-regular fa-star" aria-hidden="true"></i><span><strong>Whole-Child Approach</strong>Mind, skills, direction and wellbeing—all connected.</span></article>
                    <article><i class="fa-solid fa-user" aria-hidden="true"></i><span><strong>Track Progress &amp; Outcomes</strong>See what's working and plan what's next.</span></article>
                </section>
                <section class="family-guide-card" id="quick-guide">
                    <h2>Not sure where to start?</h2>
                    <p>Answer a few simple questions and we'll recommend the best starting point for your child.</p>
                    <i class="fa-solid fa-clipboard-check family-guide-icon" aria-hidden="true"></i>
                    <a class="button" href="{{ route('development.landing') }}">Take the Quick Guide <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </section>
                <section class="family-help-card">
                    <h2>Need help choosing?</h2>
                    <p>Talk to our Family Support Team.</p>
                    <a href="{{ route('contact') }}"><i class="fa-regular fa-message" aria-hidden="true"></i> Contact Us</a>
                    <a href="tel:+254784422325"><i class="fa-solid fa-phone" aria-hidden="true"></i> +254 784 422 325</a>
                </section>
            </aside>
        </section>
    </main>
@include('partials.footer')
@include('partials.authenticated-chat')
</body></html>
