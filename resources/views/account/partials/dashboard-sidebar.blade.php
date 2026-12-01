@php($user = $user ?? auth()->user())
<aside id="family-sidebar" class="family-sidebar" aria-label="Account navigation">
    <form class="family-mobile-search" action="{{ route('development.providers') }}" method="GET" role="search"><input type="search" name="q" placeholder="Search providers…" aria-label="Search providers" maxlength="100"><button type="submit" aria-label="Search providers"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button></form>
    <nav>
        @foreach([
            ['house', 'Overview', route('dashboard')],
            ['people-group', 'My Children', route('development.home')],
            ['link', 'Matches', route('development.providers')],
            ['calendar-days', 'Appointments', route('development.bookings')],
            ['comments', 'Messages', ($user->account_type === 'Family' ? route('account.inbox.index') : route('account.chat.index'))],
            ['credit-card', 'Payments', route('account.section', 'payments')],
            ['folder-open', 'Documents', route('account.family.documents')],
            ['gear', 'Settings', route('account.section', 'settings')],
        ] as [$icon, $label, $url])
            @php($isActive = url()->current() === $url || ($label === 'My Children' && request()->routeIs('development.child')) || ($label === 'Assessments & Reports' && request()->routeIs('development.assessment', 'development.report')) || ($label === 'My Matches' && request()->routeIs('development.provider')))
            @if($label !== 'Documents' || $user->account_type === 'Family')
                <a href="{{ $url }}" @if($isActive || ($label === 'Matches' && request()->routeIs('development.provider', 'development.matches')) || ($label === 'Appointments' && request()->routeIs('development.bookings')) || ($label === 'Messages' && request()->routeIs('account.chat.*', 'account.inbox.*')) || ($label === 'Payments' && request()->route('page') === 'payments')) aria-current="page" @endif><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>{{ $label }}</a>
            @endif
        @endforeach
        <a href="{{ route('account.section', 'assessments') }}" @if(request()->route('page') === 'assessments' || request()->routeIs('development.assessment', 'development.report')) aria-current="page" @endif><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Reports</a>
        <a href="{{ route('account.profile.edit') }}" @if(request()->routeIs('account.profile.*')) aria-current="page" @endif><i class="fa-solid fa-user" aria-hidden="true"></i>My Profile</a>
        <a href="{{ route('account.section', 'help') }}" @if(request()->route('page') === 'help') aria-current="page" @endif><i class="fa-solid fa-headset" aria-hidden="true"></i>Help &amp; Support</a>
    </nav>
    <section class="family-sidebar-help" aria-label="Family support">
        <span><i class="fa-solid fa-headset" aria-hidden="true"></i></span>
        <div><strong>Need Help?</strong><p>We're here to support you every step of the way.</p><a href="{{ route('account.chat.index') }}">Contact Support</a></div>
    </section>
</aside>
