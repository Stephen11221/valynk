<header class="provider-topbar">
    <button class="provider-menu-toggle" type="button" aria-label="Toggle provider navigation" aria-expanded="false" aria-controls="provider-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
    <a class="provider-topbar-brand" href="{{ route('dashboard') }}" aria-label="VALYNK Provider Overview"><img src="{{ asset('images/valynk-marketing-logo.webp') }}" alt="VALYNK"></a>
    <nav aria-label="VALYNK website">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('how-it-works') }}">How It Works</a>
        <a href="{{ route('providers') }}">For Providers</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>
    <div class="provider-header-actions">
        <a href="{{ route('account.provider.section', 'notifications') }}" aria-label="Notifications"><i class="fa-regular fa-bell" aria-hidden="true"></i></a>
        <a class="provider-topbar-action" href="{{ route('account.provider.section', 'settings') }}" aria-label="Account settings">
            <span class="provider-header-avatar" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span><span class="provider-header-name">{{ $user->name }}</span>
        </a>
    </div>
</header>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.querySelector('.provider-menu-toggle');
        const sidebar = document.getElementById('provider-sidebar');
        function setOpen(isOpen) {
            sidebar.classList.toggle('is-open', isOpen);
            toggle.setAttribute('aria-expanded', String(isOpen));
        }
        toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-open')));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
                setOpen(false);
                toggle.focus();
            }
        });
    });
</script>
