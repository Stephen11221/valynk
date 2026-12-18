@php($inWorkspace = auth()->user()?->can('use-family-workspace'))
@php($focusedAssessment = $step === 1)
@php($usesFamilyDashboard = !$inWorkspace && !$focusedAssessment && in_array(auth()->user()?->account_type, ['Family', 'Partner / Other'], true))
@php($checkoutPage = $checkoutPage ?? false)
@php($plansPage = $plansPage ?? false)
@php($journeyStage = $step === 5 ? 4 : ($step === 4 ? 3 : 2))
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $step === 5 ? ($checkoutPage ? 'Complete Payment' : ($plansPage ? 'Choose a Plan' : 'Review & Consent')) : ($step === 4 ? 'Tell Us More About Your Child' : 'Take a Brief Assessment') }} | VALYNK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/get-connected.css') }}?v={{ filemtime(public_path('css/get-connected.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/assessment.css') }}?v={{ filemtime(public_path('css/assessment.css')) }}">
    <script src="{{ asset('js/assessment.js') }}?v={{ filemtime(public_path('js/assessment.js')) }}" defer></script>
@if($usesFamilyDashboard)
<link rel="stylesheet" href="{{ asset('css/family-dashboard.css') }}?v={{ filemtime(public_path('css/family-dashboard.css')) }}">
<script src="{{ asset('js/family-dashboard.js') }}?v={{ filemtime(public_path('js/family-dashboard.js')) }}" defer></script>
@endif
@if ($inWorkspace)
    @include('development.workspace.assets')
@endif
</head>
<body class="{{ $inWorkspace ? 'family-shell' : '' }} {{ $focusedAssessment ? 'focused-assessment-page' : '' }} {{ $usesFamilyDashboard ? 'family-dashboard family-assessment-page' : '' }} assessment-page {{ $step === 2 ? 'assessment-needs-page' : ($step >= 3 ? 'assessment-support-page'.($step === 4 ? ' assessment-child-page' : ($step === 5 ? ' assessment-review-page'.($plansPage ? ' assessment-plans-page'.($checkoutPage ? ' assessment-checkout-page' : '') : '') : '')) : '') }}">
@include('partials.navbar')
@if ($inWorkspace)
    @include('development.workspace.navigation', ['activePage' => $checkoutPage ? 'payments' : ($plansPage ? 'subscription' : 'assessments')])
@elseif ($usesFamilyDashboard)
@include('partials.workspace-menu', ['toggleClass' => 'family-menu-toggle', 'sidebarId' => 'family-sidebar'])
@include('account.partials.dashboard-sidebar')
@endif

<a class="connection-skip" href="#assessment-form">Skip to assessment</a>
@if($focusedAssessment)
@include('development.assessment-focused')
@else
<main class="connection-shell assessment-shell">
    <a class="connection-close" href="{{ $inWorkspace ? route('development.workspace', $plansPage ? 'subscription' : 'assessments') : route('development.home') }}" aria-label="Close and return to your dashboard"><i class="fa-solid fa-xmark" aria-hidden="true"></i></a>
    <aside class="connection-story assessment-story">
        <a class="connection-brand" href="{{ route('home') }}"><x-valynk-logo /></a>
        <div class="connection-story-copy">
            @if(!in_array($step, [3, 4, 5], true))
            <h2><span>Welcome,</span> <br>Let’s Find the Right Support for Your Child.</h2>
            <p class="assessment-story-intro">A few quick questions will help us understand your child’s needs and match you with suitable support and providers.</p>
            @endif
            <ol class="assessment-side-steps">
                @foreach([['Account Created', 'Welcome to VALYNK'], ['Take Assessment', 'Help us understand your child'], ['View Report & Match', 'Review your support summary'], ['Connect', 'Choose support for your child']] as [$title, $description])
                    <li @if($loop->iteration === $journeyStage) aria-current="step" @endif><span class="assessment-side-number">{{ $loop->iteration }}</span><div><h3>{{ $title }} @if($loop->iteration < $journeyStage)<i class="fa-solid fa-circle-check" aria-label="Completed"></i>@endif</h3><p>{{ $description }}</p></div></li>
                @endforeach
            </ol>
            <p class="connection-tagline">@if($step === 5 && !$plansPage)“Support today. A <em>brighter</em> tomorrow.”@else A Brighter<br>Tomorrow<br>Together @endif</p>
        </div>
        <img class="connection-portrait" src="{{ asset('images/solutions/confidence-hero.png') }}" alt="A student looking ahead with confidence">
        @if(in_array($step, [3, 4, 5], true))<div class="assessment-story-values"><span><i class="fa-solid fa-people-group" aria-hidden="true"></i>People<br>First</span><span><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Trusted<br>Connections</span><span><i class="fa-solid fa-lightbulb" aria-hidden="true"></i>Brighter<br>Futures</span></div>@endif
    </aside>

    <section class="assessment-content" aria-labelledby="assessment-title">
        <header class="connection-heading assessment-heading">
            <div>@if(in_array($step, [3, 4, 5], true))<p class="support-stage-label">Step {{ $journeyStage }} of 4</p>@endif<h1 id="assessment-title">@if(!in_array($step, [3, 4, 5], true))<span>Step {{ $journeyStage }}:</span>@endif {{ $step === 5 ? ($checkoutPage ? 'Complete Payment to Unlock Your Full Report' : ($plansPage ? 'Choose a Plan, Preview Your Report and Pay' : 'Review, Consent and Continue')) : ($step === 4 ? 'Tell Us More About Your Child' : 'Take a Brief Assessment') }}</h1><p>{{ $step === 5 ? ($plansPage ? ($checkoutPage ? 'Review your selected plan, payment method and total before continuing.' : 'Preview a sample report and explore plans for your family’s next steps.') : 'Please review your information, give your consent, and continue to your report and provider options.') : ($step === 4 ? 'This helps us find the most suitable support and providers.' : 'Let’s understand your child better so we can find relevant support.') }}</p></div>
            <ol class="connection-stepper" aria-label="Your progress">@foreach(['Create Account', 'Take Assessment', 'View Report & Match', 'Connect'] as $label)<li class="{{ $loop->iteration < $journeyStage ? 'completed' : '' }}" @if($loop->iteration === $journeyStage) aria-current="step" @endif><span>@if($loop->iteration < $journeyStage)<i class="fa-solid fa-check" aria-hidden="true"></i>@else{{ $loop->iteration }}@endif</span><p>{{ $label }}</p></li>@endforeach</ol>
        </header>
        @if($step < 4)
        <div class="assessment-notice"><i class="fa-solid fa-{{ $step === 2 ? 'people-group' : ($step === 3 ? 'bullseye' : 'clipboard-list') }}" aria-hidden="true"></i><div><h2>{{ $step === 5 ? 'Please review your answers before continuing.' : ($step === 2 ? 'Every child is unique.' : ($step === 3 ? 'Almost there!' : 'A few questions. A clearer picture of your child’s needs.')) }}</h2><p>{{ $step === 2 ? 'Your responses help us understand their learning, emotional and social needs so we can match you with the right support.' : ($step === 3 ? 'A few more questions to help us identify the best support for your child.' : 'Your responses are confidential. Your progress is saved when you select Next.') }}</p></div></div>
        @endif
        @if($child)
        <p class="assessment-child-line"><strong>{{ $child->name }}</strong> · Age {{ $child->age }} · {{ $child->grade }} <span>{{ $step === 5 ? 'Review & consent' : 'Part '.$step.' of 4' }}</span></p>

        @endif
        <form id="assessment-form" method="{{ $plansPage ? 'GET' : 'POST' }}" action="{{ $plansPage ? route('development.checkout') : route('development.assessment.save', [$child, $step]) }}">
            @if(!$plansPage) @csrf @elseif($assessment)<input type="hidden" name="assessment" value="{{ $assessment->id }}">@endif
            @if($errors->any())<div class="connection-errors" role="alert" tabindex="-1"><strong>Please check your answers.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @if($step === 2)
                @include('development.assessment-needs')
            @elseif($step === 3)
                @include('development.assessment-support')
            @elseif($step === 4)
                @include('development.assessment-child')
            @elseif($step < 5)
                @foreach(config('development.questions.'.$step) as $key => [$label, $type, $options])
                    <fieldset class="assessment-question" data-question="{{ $key }}" @if($type === 'goals') data-max="3" @endif>
                        <legend><span>{{ $loop->iteration }}.</span> {{ $label }}</legend>
                        @if($type === 'text')
                            <label class="assessment-text-label" for="answer-{{ $key }}">Your response (optional)</label>
                            <textarea id="answer-{{ $key }}" name="{{ $key }}" maxlength="500" rows="3" data-counter aria-describedby="count-{{ $key }}">{{ old($key, data_get($assessment?->answers, $key)) }}</textarea><output id="count-{{ $key }}" class="assessment-counter" for="answer-{{ $key }}">0/500</output>
                        @else
                            <p class="assessment-hint">{{ $type === 'goals' ? 'Select up to 3.' : ($type === 'multi' ? 'Select all that apply.' : 'Select one.') }}</p>
                            <div class="assessment-options {{ $type === 'radio' ? 'assessment-radios' : '' }}">
                                @foreach($options as $option)
                                    <label class="assessment-option">
                                        <input type="{{ in_array($type, ['multi', 'goals']) ? 'checkbox' : 'radio' }}" name="{{ $key }}{{ in_array($type, ['multi', 'goals']) ? '[]' : '' }}" value="{{ $option }}" @checked(in_array($option, (array) old($key, data_get($assessment?->answers, $key, [])), true)) @required($type === 'radio')>
                                        @if($type !== 'radio')<i class="fa-solid fa-{{ config('development.assessment_icons.'.$key.'.'.$loop->index, 'circle-check') }}" aria-hidden="true"></i>@endif
                                        <span>{{ $option }}@if($option === 'Other')<small>(Please specify)</small>@endif</span>
                                    </label>
                                @endforeach
                            </div>
                            @if($type === 'goals')<p class="assessment-selection-count" role="status" data-selection-count></p>@endif
                            @if(in_array('Other', $options, true))
                                <div class="assessment-other" data-other-field @if(!in_array('Other', (array) old($key, data_get($assessment?->answers, $key, [])), true)) hidden @endif>
                                    <label for="{{ $key }}-other">Please specify your other {{ $key === 'goals' ? 'goal' : 'response' }}</label>
                                    <textarea id="{{ $key }}-other" name="{{ $key }}_other" maxlength="500" rows="2">{{ old($key.'_other', data_get($assessment?->answers, $key.'_other')) }}</textarea>
                                </div>
                            @endif
                        @endif
                    </fieldset>
                @endforeach
            @else
                @include($checkoutPage ? 'development.checkout-details' : ($plansPage ? 'development.plan-options' : 'development.assessment-review'))
            @endif
            <div class="assessment-actions"><a class="assessment-back" href="{{ $checkoutPage ? route('development.plans', ['assessment' => $assessment?->id, 'plan' => $plan, 'method' => $method]) : ($child && $step > 1 ? route('development.assessment', [$child, $plansPage ? 5 : $step - 1]) : route('dashboard')) }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ $step === 1 ? 'Dashboard' : 'Back' }}</a><button class="connection-submit" type="submit" @if($checkoutPage) disabled aria-describedby="payment-unavailable" @endif>{{ $step === 5 ? ($checkoutPage ? 'Complete Payment — Unavailable' : ($plansPage ? 'Review Payment Options' : 'Preview Report & Choose a Plan')) : 'Next' }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button><a class="assessment-help" href="{{ route('contact') }}"><strong>Need Help?</strong><i class="fa-regular fa-comment-dots" aria-hidden="true"></i><span>Contact us</span></a></div>
        </form>
    </section>
</main>
@endif
@if(!empty($registeredSolutionTitle))
    @include('development.account-ready')
@endif
@unless ($inWorkspace)
    @include('partials.authenticated-chat')
@endunless
@include('partials.footer')
</body>
</html>
