@php
    $providerLinks = [
        ['Overview', 'grip', route('dashboard'), request()->routeIs('dashboard')],
        ['Application & Verification', 'shield-halved', route('account.provider.section', 'verification'), request()->route('section') === 'verification'],
        ['Profile & Services', 'address-card', route('account.provider.section', 'profile'), request()->route('section') === 'profile' || request()->routeIs('account.profile.edit')],
        ['My Solutions', 'lightbulb', route('account.provider.solutions.index'), request()->routeIs('account.provider.solutions.*')],
        ['Opportunities', 'compass', route('account.provider.opportunities'), request()->routeIs('account.provider.opportunities')],
        ['Matches', 'link', route('account.provider.section', 'matches'), request()->route('section') === 'matches' || request()->routeIs('account.provider.evidence')],
        ['Engagements', 'handshake', route('account.provider.section', 'engagements'), request()->route('section') === 'engagements'],
        ['Appointments', 'calendar', route('account.provider.section', 'appointments'), request()->route('section') === 'appointments'],
        ['Messages', 'comment-dots', route('account.provider.section', 'messages'), request()->route('section') === 'messages'],
        ['Institution Messages', 'envelope', route('account.inbox.index'), request()->routeIs('account.inbox.*')],
        ['Earnings & Invoices', 'wallet', route('account.provider.section', 'earnings'), request()->route('section') === 'earnings'],
        ['Documents & Compliance', 'folder-open', route('account.provider.section', 'documents'), request()->route('section') === 'documents'],
        ['Reports & Impact', 'chart-column', route('account.provider.section', 'reports'), request()->route('section') === 'reports'],
        ['Notifications', 'bell', route('account.provider.section', 'notifications'), request()->route('section') === 'notifications'],
        ['Settings & Security', 'gear', route('account.provider.section', 'settings'), request()->route('section') === 'settings'],
    ];
@endphp

<aside class="provider-sidebar" id="provider-sidebar" aria-label="Provider dashboard navigation">
    <a class="provider-brand" href="{{ route('dashboard') }}"><span>Provider Dashboard</span></a>
    <nav>
        @foreach ($providerLinks as [$label, $icon, $url, $active])
            <a href="{{ $url }}" @if ($active) aria-current="page" @endif><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>{{ $label }}</a>
        @endforeach
    </nav>
    <section class="provider-help"><span><i class="fa-solid fa-headset" aria-hidden="true"></i></span><div><strong>Need help?</strong><a href="{{ route('account.provider.section', 'messages') }}">Contact VALYNK Support</a></div></section>
</aside>
