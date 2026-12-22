<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Coordinate learner development, sponsorships and family support with VALYNK for Organisations.">
    <title>For Organisations | VALYNK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;family=Manrope:wght@600;700;800&amp;display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/schools.css') }}">
    <link rel="stylesheet" href="{{ asset('css/organisations.css') }}">
</head>
<body class="schools-public organisations-public">
    @include('partials.navbar')

    <main class="org-gateway">
        <section class="org-dark org-hero" id="home">
            <div class="org-wrap split">
                <div>
                    <p class="org-label">VALYNK for Organisations</p>
                    <h1>Do not just fund opportunities. Fund human potential.</h1>
                    <p>Partner with VALYNK to expand access to structured human development for learners and families, with transparent funding and meaningful progress reporting.</p>
                    <div class="school-actions">
                        @guest
                            <a class="school-button" href="{{ route('register', ['account_type' => 'Organisation']) }}" data-organisation-register>Register Your Organisation</a>
                            <a class="school-button school-button-light" href="{{ route('organisations.workspace') }}">Sign In</a>
                        @else
                            @can('manage-organisation')
                                <a class="school-button" href="{{ route('organisations.workspace') }}">Open Organisation Workspace</a>
                            @elsecan('manage-admin')
                                <a class="school-button" href="{{ route('admin.organisation-requests.index') }}">Review Organisation Requests</a>
                            @else
                                <a class="school-button" href="{{ route('contact', ['subject' => 'Organisation partnerships']) }}">Contact VALYNK</a>
                            @endcan
                        @endguest
                        <a class="school-button school-button-light" href="#models">Explore sponsorship</a>
                        <a class="school-button school-button-light" href="#planning">Plan your budget</a>
                    </div>
                </div>
                <div class="heroart">
                    <p class="org-label">From opportunity to development</p>
                    <div><strong>01 / Access</strong><br>Open doors for eligible learners and families.
                    </div>
                    <div><strong>02 / Development</strong><br>Support structured, professionally guided programs.
                    </div>
                    <div><strong>03 / Accountability</strong><br>Track participation, funding and reviewed progress.
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="org-wrap">
                <p class="org-label">Who we partner with</p>
                <h2>Different missions. A shared commitment to potential.</h2>
                <div class="org-grid four" id="partners">
                    <article class="school-panel">
                        <h3>NGOs</h3>
                        <p>Expand access for underserved learners and families.</p>
                    </article>
                    <article class="school-panel">
                        <h3>Foundations</h3>
                        <p>Support structured development initiatives.</p>
                    </article>
                    <article class="school-panel">
                        <h3>Corporate CSR</h3>
                        <p>Connect social investment to accountable delivery.</p>
                    </article>
                    <article class="school-panel">
                        <h3>Community organisations</h3>
                        <p>Create development opportunities within communities.</p>
                    </article>
                </div>
            </div>
        </section>
        <section class="org-light">
            <div class="org-wrap split">
                <div>
                    <p class="org-label">The development opportunity</p>
                    <h2>Access is the beginning. Development is the goal.</h2>
                </div>
                <p>Financial barriers can limit access to personal development, learning support and future-ready capabilities. VALYNK helps partners define a suitable intervention, fund eligible participation and review progress without compromising beneficiary privacy.</p>
            </div>
        </section>
        <section class="org-dark" id="solutions">
            <div class="org-wrap split">
                <div>
                    <p class="org-label">VAL-01 / Flagship solution</p>
                    <h2>Mindset, Behaviour & Performance Development</h2>
                    <p>Support learners in building the skills they need for school and everyday life.</p>
                    <a class="school-button" href="{{ route('contact', ['subject' => 'Programme sponsorship']) }}#message-form">Sponsor development</a>
                </div>
                <div class="org-grid" id="skills">
                    @foreach (['Confidence', 'Responsibility', 'Focus', 'Discipline', 'Resilience', 'Performance habits'] as $skill)
                        <strong class="school-panel">{{ $skill }}</strong>
                    @endforeach
                </div>
            </div>
        </section>
        <section>
            <div class="org-wrap">
                <p class="org-label">Additional pathways</p>
                <h2>Support the development needs that matter.</h2>
                <div class="org-grid" id="pathways">
                    <article class="school-panel">
                        <h3>VAL-02</h3>
                        <p>Academic, Learning & Excellence</p>
                    </article>
                    <article class="school-panel">
                        <h3>VAL-03</h3>
                        <p>Career Discovery, Education & Future Direction</p>
                    </article>
                    <article class="school-panel">
                        <h3>VAL-04</h3>
                        <p>Talent & Ability Development</p>
                    </article>
                    <article class="school-panel">
                        <h3>VAL-05</h3>
                        <p>Leadership & Life Capabilities</p>
                    </article>
                    <article class="school-panel">
                        <h3>VAL-06</h3>
                        <p>Digital & Future Skills</p>
                    </article>
                    <article class="school-panel">
                        <h3>VAL-07</h3>
                        <p>Assessments, Therapy & Specialised Support</p>
                    </article>
                </div>
                <p class="muted">All interventions are subject to approved catalogue availability, eligibility, consent and professional review where applicable.</p>
            </div>
        </section>
        <section class="org-light" id="models">
            <div class="org-wrap">
                <p class="org-label">Flexible partnership models</p>
                <h2>Choose the scope of your contribution.</h2>
                <div class="org-grid" id="modelsGrid">
                    <article class="school-panel">
                        <h3>Individual sponsorship</h3>
                        <p>Support eligible individual learners.</p>
                        <a class="school-link" href="{{ route('contact', ['subject' => 'Individual sponsorship']) }}#message-form">Enquire about individual sponsorship</a>
                    </article>
                    <article class="school-panel">
                        <h3>Cohort sponsorship</h3>
                        <p>Fund a defined group.</p>
                        <a class="school-link" href="{{ route('contact', ['subject' => 'Cohort sponsorship']) }}#message-form">Enquire about cohort sponsorship</a>
                    </article>
                    <article class="school-panel">
                        <h3>School sponsorship</h3>
                        <p>Support development within selected schools.</p>
                        <a class="school-link" href="{{ route('contact', ['subject' => 'School sponsorship']) }}#message-form">Enquire about school sponsorship</a>
                    </article>
                    <article class="school-panel">
                        <h3>Community sponsorship</h3>
                        <p>Extend access within a community.</p>
                        <a class="school-link" href="{{ route('contact', ['subject' => 'Community sponsorship']) }}#message-form">Enquire about community sponsorship</a>
                    </article>
                    <article class="school-panel">
                        <h3>Program sponsorship</h3>
                        <p>Fund participation in an eligible program.</p>
                        <a class="school-link" href="{{ route('contact', ['subject' => 'Program sponsorship']) }}#message-form">Enquire about program sponsorship</a>
                    </article>
                    <article class="school-panel">
                        <h3>Parent webinar sponsorship</h3>
                        <p>Support private parent engagement.</p>
                        <a class="school-link" href="{{ route('contact', ['subject' => 'Parent webinar sponsorship']) }}#message-form">Enquire about parent webinar sponsorship</a>
                    </article>
                    <article class="school-panel">
                        <h3>Strategic partnership</h3>
                        <p>Explore a longer-term initiative.</p>
                        <a class="school-link" href="{{ route('contact', ['subject' => 'Strategic partnership']) }}#message-form">Enquire about strategic partnership</a>
                    </article>
                </div>
            </div>
        </section>
        <section class="org-dark">
            <div class="org-wrap split">
                <div>
                    <p class="org-label">Parent empowerment</p>
                    <h2>Support the people who support the child.</h2>
                    <p>Sponsor private parent webinars on approved topics such as learning habits, digital balance and emotional resilience. VALYNK reviews the topic, facilitator, scope, schedule and quotation.</p>
                    <a class="school-button" href="{{ route('contact', ['subject' => 'Parent webinar sponsorship']) }}#message-form">Request a sponsored webinar</a>
                </div>
                <div class="school-panel">
                    <h3>Private webinar partnership</h3>
                    <p>Choose an existing topic or propose one. Define your audience and desired outcomes. Receive a reviewed proposal before making a commitment.</p>
                </div>
            </div>
        </section>
        <section>
            <div class="org-wrap">
                <p class="org-label">How partnership works</p>
                <h2>A clear journey from intention to delivery.</h2>
                <div class="org-grid" id="steps">
                    <article class="school-panel">
                        <h3>01 / Enquire</h3>
                        <p>Share your objectives and intended beneficiaries.</p>
                    </article>
                    <article class="school-panel">
                        <h3>02 / Verify</h3>
                        <p>Confirm institutional identity and representatives.</p>
                    </article>
                    <article class="school-panel">
                        <h3>03 / Scope</h3>
                        <p>VALYNK reviews suitability and prepares a proposal.</p>
                    </article>
                    <article class="school-panel">
                        <h3>04 / Approve & fund</h3>
                        <p>Accept agreed terms and confirm funding.</p>
                    </article>
                    <article class="school-panel">
                        <h3>05 / Deliver</h3>
                        <p>Activate eligible beneficiaries with appropriate consent.</p>
                    </article>
                    <article class="school-panel">
                        <h3>06 / Review</h3>
                        <p>Review delivery, progress and financial accountability.</p>
                    </article>
                </div>
            </div>
        </section>
        <section class="org-light" id="impact">
            <div class="org-wrap">
                <p class="org-label">Impact & accountability</p>
                <h2>Know what your support makes possible.</h2>
                <div class="org-grid" id="metrics">
                    <article class="school-panel">
                        <h3>Reach</h3>
                        <p>Unique beneficiaries and participating institutions.</p>
                    </article>
                    <article class="school-panel">
                        <h3>Access</h3>
                        <p>Funded, allocated and utilised seats.</p>
                    </article>
                    <article class="school-panel">
                        <h3>Engagement</h3>
                        <p>Attendance and participation.</p>
                    </article>
                    <article class="school-panel">
                        <h3>Completion</h3>
                        <p>Completed programs and denominators.</p>
                    </article>
                    <article class="school-panel">
                        <h3>Development</h3>
                        <p>Reviewed milestones where appropriate.</p>
                    </article>
                    <article class="school-panel">
                        <h3>Financial accountability</h3>
                        <p>Funds received, allocated, utilised and reconciled.</p>
                    </article>
                </div>
                <p class="muted">Reports distinguish attendance, completion and reviewed development milestones. Private assessments are not disclosed to sponsors by default. Participation alone does not establish causal impact.</p>
            </div>
        </section>
        <section id="planning">
            <div class="org-wrap split">
                <div>
                    <p class="org-label">Sponsorship planning</p>
                    <h2>Explore your potential reach.</h2>
                    <p>Use your own indicative budget and estimated cost per seat. The estimate is for planning only. Contact VALYNK for a quotation.</p>
                </div>
                <div class="school-panel">
                    <label for="budget">Available budget (KES)</label>
                    <input id="budget" type="number" min="0" value="1500000" step="0.01">
                    <label for="cost">Estimated cost per seat (KES)</label>
                    <input id="cost" type="number" min="1" value="15000" step="0.01">
                    <p>Indicative seats: <output id="seats">100</output></p>
                    <p>Unallocated budget: <output id="remaining">KES 0</output></p>
                    <p class="muted">Excludes taxes, administration and other contractual costs.</p>
                    <a class="school-button" href="{{ route('contact', ['subject' => 'Sponsorship budget']) }}#message-form">Discuss this plan</a>
                </div>
            </div>
        </section>
        <section class="org-light" id="faq">
            <div class="org-wrap">
                <p class="org-label">Frequently asked questions</p>
                <h2>Before you become a partner.</h2>
                <div id="questions">
                    <details>
                        <summary>Can we choose a program?</summary>
                        <p>You can propose a program. VALYNK reviews suitability and availability.</p>
                    </details>
                    <details>
                        <summary>Can we sponsor a school or cohort?</summary>
                        <p>Yes, subject to approved scope, eligibility and agreement.</p>
                    </details>
                    <details>
                        <summary>Can we see individual assessments?</summary>
                        <p>Not by default. Reports are aggregate and access is governed by privacy and consent.</p>
                    </details>
                    <details>
                        <summary>Does an enquiry commit funds?</summary>
                        <p>No. Scope, quotation and agreement must be approved separately.</p>
                    </details>
                    <details>
                        <summary>Are partnership rewards automatic?</summary>
                        <p>No. Eligibility depends on approved agreements and funding restrictions.</p>
                    </details>
                </div>
            </div>
        </section>
        <section class="org-dark">
            <div class="org-wrap">
                <p class="org-label">Build a development partnership</p>
                <h2>Turn your commitment into opportunity.</h2>
                <p>Tell us who you want to support and what you hope to achieve.</p>
                <a class="school-button" href="{{ route('contact', ['subject' => 'Organisation partnerships']) }}#message-form">Start a partnership enquiry</a>
            </div>
        </section>
        @guest
            <dialog class="org-registration-dialog" id="organisation-registration-dialog" aria-labelledby="organisation-registration-title">
                <div class="org-registration-dialog-content">
                    <p class="org-label">Organisation registration</p>
                    <h2 id="organisation-registration-title">Ready to partner with VALYNK?</h2>
                    <p>Answer all three questions correctly to unlock organisation registration.</p>
                    <form class="org-registration-quiz" id="organisation-knowledge-quiz">
                        <fieldset>
                            <legend>1. How does an organisation begin a partnership?</legend>
                            <label><input type="radio" name="starting" value="enquiry" required> Submit an enquiry</label>
                            <label><input type="radio" name="starting" value="payment"> Pay a fee immediately</label>
                            <label><input type="radio" name="starting" value="activation"> Activate beneficiaries immediately</label>
                        </fieldset>
                        <fieldset>
                            <legend>2. What happens during verification?</legend>
                            <label><input type="radio" name="verification" value="identity" required> Institutional identity and representatives are confirmed</label>
                            <label><input type="radio" name="verification" value="automatic"> The partnership is automatically accepted</label>
                            <label><input type="radio" name="verification" value="assessments"> Sponsors receive private assessments</label>
                        </fieldset>
                        <fieldset>
                            <legend>3. Does an enquiry commit your organisation to funding?</legend>
                            <label><input type="radio" name="funding" value="no" required> No. Scope, quotation and agreement are approved separately</label>
                            <label><input type="radio" name="funding" value="yes"> Yes, as soon as the enquiry is submitted</label>
                            <label><input type="radio" name="funding" value="report"> Only after receiving an impact report</label>
                        </fieldset>
                        <p class="org-registration-quiz-result" id="organisation-quiz-result" role="status" aria-live="polite" hidden></p>
                        <button class="school-button" type="submit">Check my answers</button>
                    </form>
                    <div class="org-registration-actions">
                        <a class="school-button" id="organisation-registration-continue" href="{{ route('register', ['account_type' => 'Organisation']) }}" hidden>Register Your Organisation</a>
                        <a class="school-link" href="{{ route('login') }}">Already have an account? Sign in</a>
                    </div>
                    <form method="dialog">
                        <button class="org-registration-dismiss" type="submit">Maybe later</button>
                    </form>
                </div>
            </dialog>
            <script src="{{ asset('js/organisation-knowledge-quiz.js') }}" defer></script>
        @endguest
    </main>
    @include('partials.footer')
    <script src="{{ asset('js/organisation-planner.js') }}" defer></script>
</body>
</html>
