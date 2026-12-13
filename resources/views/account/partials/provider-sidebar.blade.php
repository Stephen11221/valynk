@php
    $providerLinks = [
        ['Overview', 'grip', route('account.provider.overview'), request()->routeIs('dashboard', 'account.provider.overview')],
        ['Application & Verification', 'shield-halved', route('account.provider.section', 'verification'), request()->route('section') === 'verification'],
        ['Profile & Services', 'address-card', route('account.provider.section', 'profile'), request()->route('section') === 'profile' || request()->routeIs('account.profile.edit', 'account.provider.profile.preview')],
        ['My Solutions', 'lightbulb', route('account.provider.solutions.index'), request()->routeIs('account.provider.solutions.*')],
        ['Opportunities', 'compass', route('account.provider.opportunities'), request()->routeIs('account.provider.opportunities', 'account.provider.opportunities.show')],
        ['Matches', 'link', route('account.provider.section', 'matches'), request()->route('section') === 'matches' || request()->routeIs('account.provider.evidence')],
        ['Engagements', 'handshake', route('account.provider.section', 'engagements'), request()->route('section') === 'engagements' || request()->routeIs('account.provider.engagements.show')],
        ['Appointments', 'calendar', route('account.provider.section', 'appointments'), request()->route('section') === 'appointments' || request()->routeIs('account.provider.appointments.*')],
        ['Messages', 'comment-dots', route('account.provider.section', 'messages'), request()->route('section') === 'messages' || request()->routeIs('account.inbox.*')],
        ['Earnings & Invoices', 'wallet', route('account.provider.section', 'earnings'), request()->route('section') === 'earnings' || request()->routeIs('account.provider.invoices.*')],
        ['Documents & Compliance', 'folder-open', route('account.provider.section', 'documents'), request()->route('section') === 'documents'],
        ['Reports & Impact', 'chart-column', route('account.provider.section', 'reports'), request()->route('section') === 'reports'],
        ['Notifications', 'bell', route('account.provider.section', 'notifications'), request()->route('section') === 'notifications'],
        ['Settings & Security', 'gear', route('account.provider.section', 'settings'), request()->route('section') === 'settings'],
    ];
@endphp

<aside class="provider-sidebar" id="provider-sidebar" aria-label="Provider dashboard navigation">
    <a class="provider-brand" href="{{ route('account.provider.overview') }}"><span>Provider Dashboard</span></a>
    <nav>
        @foreach ($providerLinks as [$label, $icon, $url, $active])
            <a href="{{ $url }}" @if ($active) aria-current="page" @endif><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>{{ $label }}@if ($label === 'Notifications' && $providerUnreadCount)<small class="provider-sidebar-unread">{{ $providerUnreadCount > 99 ? '99+' : $providerUnreadCount }} unread</small>@endif</a>
        @endforeach
    </nav>
    <section class="provider-help"><span><i class="fa-solid fa-headset" aria-hidden="true"></i></span><div><strong>Need help?</strong><a href="{{ route('account.provider.section', ['section' => 'messages', 'thread' => 'support']) }}">Contact VALYNK Support</a></div></section>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.querySelector('.provider-menu-toggle');
        const sidebar = document.getElementById('provider-sidebar');
        const compact = window.matchMedia('(max-width: 780px)');
        if (!toggle || !sidebar) return;

        function setOpen(isOpen, focus = true) {
            sidebar.classList.toggle('is-open', isOpen);
            document.body.classList.toggle('provider-drawer-open', isOpen && compact.matches);
            toggle.setAttribute('aria-expanded', String(isOpen));
            if (focus) (isOpen ? sidebar.querySelector('nav a') : toggle)?.focus();
        }

        toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-open')));
        compact.addEventListener('change', () => setOpen(false, false));
        document.addEventListener('click', (event) => {
            if (sidebar.classList.contains('is-open') && !sidebar.contains(event.target) && !toggle.contains(event.target)) {
                setOpen(false, false);
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Tab' && sidebar.classList.contains('is-open')) {
                const links = sidebar.querySelectorAll('a[href]');
                const last = links[links.length - 1];
                if ((event.shiftKey && document.activeElement === toggle) || (!event.shiftKey && document.activeElement === last)) {
                    event.preventDefault();
                    (event.shiftKey ? last : toggle).focus();
                }
            }
            if (event.key !== 'Escape') return;
            if (sidebar.classList.contains('is-open')) {
                setOpen(false);
            }
        });
    });
</script>
