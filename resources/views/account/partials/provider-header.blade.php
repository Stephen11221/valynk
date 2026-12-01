<header class="provider-topbar">
    <button class="provider-menu-toggle" type="button" aria-label="Toggle provider navigation" aria-expanded="false" aria-controls="provider-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
    <a class="provider-topbar-brand" href="{{ route('account.provider.overview') }}" aria-label="VALYNK Provider Overview"><img src="{{ asset('images/valynk-marketing-logo.webp') }}" alt="VALYNK" width="145" height="45"></a>
    <nav aria-label="Provider links">
        <a href="{{ route('account.provider.opportunities') }}">Opportunities</a>
        <a href="{{ route('account.provider.section', ['section' => 'messages', 'thread' => 'support']) }}">Help</a>
    </nav>
    <div class="provider-header-actions">
        <a class="provider-header-bell" href="{{ route('account.provider.section', 'notifications') }}" aria-label="Notifications{{ $providerUnreadCount ? ', '.$providerUnreadCount.' unread' : '' }}">
            <i class="fa-regular fa-bell" aria-hidden="true"></i>
            @if ($providerUnreadCount)<span aria-hidden="true">{{ $providerUnreadCount > 99 ? '99+' : $providerUnreadCount }}</span>@endif
        </a>
        <details class="provider-account-menu">
            <summary class="provider-topbar-action" aria-label="Account menu">
                <span class="provider-header-avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span class="provider-header-name">{{ auth()->user()->name }}</span>
                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </summary>
            <div class="provider-account-menu-items">
                <a href="{{ route('account.provider.section', 'profile') }}">Profile &amp; Services</a>
                <a href="{{ route('account.provider.section', 'settings') }}">Settings &amp; Security</a>
                <a href="{{ route('providers') }}">VALYNK for Providers</a>
                <a href="{{ route('home') }}">Visit VALYNK website</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
            </div>
        </details>
    </div>
</header>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.querySelector('.provider-menu-toggle');
        const sidebar = document.getElementById('provider-sidebar');
        const account = document.querySelector('.provider-account-menu');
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
            if (account.open && !account.contains(event.target)) account.open = false;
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
            } else if (account.open) {
                account.open = false;
                account.querySelector('summary')?.focus();
            }
        });
    });
</script>
