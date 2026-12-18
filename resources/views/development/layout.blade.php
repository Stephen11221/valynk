@php($inWorkspace = !($sample ?? false) && !isset($preview) && auth()->user()?->can('use-family-workspace'))
@php($usesFamilyDashboard = !$inWorkspace && in_array(auth()->user()?->account_type, ['Family', 'Partner / Other'], true))
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title','Child Development') | VALYNK</title><link rel="stylesheet" href="{{ asset('css/development.css').'?v='.filemtime(public_path('css/development.css')) }}"><script src="{{ asset('js/development.js').'?v='.filemtime(public_path('js/development.js')) }}" defer></script>@if($usesFamilyDashboard)<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"><link rel="stylesheet" href="{{ asset('css/family-dashboard.css') }}?v={{ filemtime(public_path('css/family-dashboard.css')) }}"><script src="{{ asset('js/family-dashboard.js') }}?v={{ filemtime(public_path('js/family-dashboard.js')) }}" defer></script>@endif @include('development.partials.flow-styles')@if ($inWorkspace)
    @include('development.workspace.assets')
@endif
</head>
<body class="{{ $inWorkspace ? 'family-shell' : '' }} @yield('body-class') {{ isset($wizard) ? 'wizard' : '' }} {{ $usesFamilyDashboard ? 'family-dashboard' : '' }}">
@include('partials.navbar')
@if ($inWorkspace)
    @include('development.workspace.navigation', ['activePage' => match (true) {
        request()->routeIs('development.report') => 'reports',
        request()->routeIs('development.bookings') => 'bookings',
        default => 'programs',
    }])
    <div class="workspace">
@elseif ($usesFamilyDashboard)
@include('partials.workspace-menu', ['toggleClass' => 'family-menu-toggle', 'sidebarId' => 'family-sidebar'])
@include('account.partials.dashboard-sidebar')
<div class="workspace family-development-workspace">
@else
<a class="skip" href="#main">Skip to content</a>
@include('partials.workspace-menu', ['toggleClass' => 'menu-toggle', 'sidebarId' => 'sidebar'])
<aside class="sidebar valynk-development-sidebar" id="sidebar"><a class="brand" href="{{ route('development.landing') }}"><x-valynk-logo /></a>
@if(isset($wizard))
 <div class="side-intro"><h2>Welcome,<br>Let’s Find the Right Support for Your Child.</h2><p>The right support, at the right time, for your child.</p></div>
 <ol class="steps-side">@foreach(['Create Account','Take Assessment','View Report & Match','Pay & Connect'] as $label)<li class="{{ ($wizard??1)===$loop->iteration?'active':'' }}"><b>{{ $loop->iteration }}</b><span>{{ $label }}<small>{{ ['Your family details','Help us understand your child','Get personalised insights','Explore your next step'][$loop->index] }}</small></span></li>@endforeach</ol>
@else
 <nav aria-label="Account navigation">
 @foreach([['development.home','◈','Dashboard'],['development.child','♧','My Children'],['development.providers','⌕','Find Providers'],['development.bookings','▣','My Bookings'],['development.preview','▥','Tracking Delivery'],['development.home','☷','Assessments & Reports'],['development.plans','▤','Plans & Payments'],['account.profile.edit','⚙','Settings']] as [$route,$icon,$label])
 <a class="{{ request()->routeIs($route)&&($route!=='development.preview'||request()->route('page')==='tracking')?'active':'' }}" href="{{ $route==='development.preview'?route($route,'tracking'):route($route) }}"><span aria-hidden="true">{{ $icon }}</span>{{ $label }}</a>
 @endforeach
 </nav>
@endif
<form action="{{ route('development.providers') }}" method="get" class="development-sidebar-search" role="search">
    <label for="global-search">Find providers</label>
    <div><input id="global-search" type="search" name="q" value="{{ request('q') }}" maxlength="100"><button type="submit">Search</button></div>
</form>
<div class="side-art"><p>More<br>Possibilities.<br><em>Brighter<br>Futures.</em></p></div><div class="side-help"><strong>Need help?</strong><a href="{{ route('contact') }}">Contact our support team →</a><a href="{{ route('home') }}">Back to website</a></div></aside>
<div class="workspace">
@endif

<main id="main">
@if(isset($wizard))<a class="journey-close" href="{{ route('development.landing') }}" aria-label="Close and return to Child Development">×</a>@endif
@if(isset($preview))<div class="notice preview-notice"><strong>Sample journey</strong> Illustrative programmes, people, scores and transactions. No payment is taken and no booking is created. <a href="{{ route('development.home') }}">Open my account →</a></div>@endif
@if(session('status'))<div class="notice success" role="status">{{ session('status') }}</div>@endif
@if($errors->any())<div class="notice error" role="alert"><strong>Please check these details:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main>
@unless ($inWorkspace)
    @include('partials.authenticated-chat')
@endunless
@include('partials.footer')
</div>
</body></html>
