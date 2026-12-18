@php($user = $user ?? auth()->user())
<aside id="family-sidebar" class="family-sidebar" aria-label="Account navigation">
    <form class="family-mobile-search" action="{{ route('development.providers') }}" method="GET" role="search"><input type="search" name="q" placeholder="Search providers…" aria-label="Search providers" maxlength="100"><button type="submit" aria-label="Search providers"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button></form>
    <nav>
        @foreach([
            ['house', 'Overview', route('dashboard')],
            ...($user->can('use-family-workspace') ? [['people-roof', 'Family Workspace', route('development.workspace')]] : []),
            ['compass', 'Available Solutions', route('dashboard').'#available-solutions'],
            ['people-group', 'My Children', route('development.home')],
            ['clipboard-list', 'Child Assessments', route('account.section', 'assessments')],
            ['chart-column', 'Development Reports', route('account.section', 'reports')],
            ['layer-group', 'Development Programmes', route('development.home', ['view' => 'programmes'])],
            ['chart-line', 'Progress & Milestones', route('account.section', 'progress')],
            ['link', 'Matches', route('development.providers')],
            ['calendar-days', 'Appointments', route('development.bookings')],
            ['comments', 'Messages', ($user->account_type === 'Family' ? route('account.inbox.index') : route('account.chat.index'))],
            ['circle-play', 'Masterclasses', route('masterclasses.dashboard')],
            ['bell', 'Recent Activity', route('dashboard').'#recent-activity'],
            ['credit-card', 'Masterclass invoices', route('masterclasses.dashboard').'#bookings'],
            ['folder-open', 'Documents', route('account.family.documents')],
            ['gear', 'Settings', route('account.section', 'settings')],
        ] as [$icon, $label, $url])
            @php($isActive = match ($label) {
                'My Children' => request()->routeIs('development.child') || (request()->routeIs('development.home') && request('view') !== 'programmes'),
                'Child Assessments' => url()->current() === $url || request()->routeIs('development.assessment*', 'development.sections', 'development.mindset', 'development.child.details'),
                'Development Reports' => url()->current() === $url || request()->routeIs('development.report*', 'development.plans', 'development.checkout'),
                'Development Programmes' => request()->routeIs('development.matches', 'development.programme', 'development.enquiry') || (request()->routeIs('development.home') && request('view') === 'programmes'),
                default => url()->current() === $url,
            })
            @if($label !== 'Documents' || $user->account_type === 'Family')
                <a href="{{ $url }}" @if($isActive || ($label === 'Matches' && request()->routeIs('development.provider')) || ($label === 'Messages' && request()->routeIs('account.chat.*', 'account.inbox.*'))) aria-current="page" @endif><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>{{ $label }}</a>
            @endif
        @endforeach
        <a href="{{ route('account.profile.edit') }}" @if(request()->routeIs('account.profile.*')) aria-current="page" @endif><i class="fa-solid fa-user" aria-hidden="true"></i>My Profile</a>
        <a href="{{ route('account.section', 'help') }}" @if(request()->route('page') === 'help') aria-current="page" @endif><i class="fa-solid fa-headset" aria-hidden="true"></i>Help &amp; Support</a>
    </nav>
    <section class="family-sidebar-help" aria-label="Family support">
        <span><i class="fa-solid fa-headset" aria-hidden="true"></i></span>
        <div><strong>Need Help?</strong><p>We're here to support you every step of the way.</p><a href="{{ route('account.chat.index') }}">Contact Support</a></div>
    </section>
</aside>
