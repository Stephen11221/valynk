<button type="button" id="menu-backdrop" aria-label="Close navigation" hidden></button>
<aside id="family-sidebar">
    <button type="button" id="close-family-menu">Close menu ×</button>
    <a class="family-brand" href="{{ route('dashboard') }}"><x-valynk-logo /><small>Personal &amp; Family</small></a>
    <nav aria-label="Family workspace">
        @foreach (config('development.workspace_navigation') as $group => $pages)
            <h2>{{ $group }}</h2>
            @foreach ($pages as $key => $label)
                <a href="{{ route('development.workspace', $key) }}" @if ($activePage === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        @endforeach
        @if (auth()->user()->account_type === 'Family')
            <a href="{{ route('account.section', 'settings') }}">Dashboard settings</a>
        @endif
    </nav>
</aside>
<header class="workspace-topbar">
    <button type="button" aria-expanded="false" aria-controls="family-sidebar" id="menu-toggle">☰ Menu</button>
    <strong>Personal &amp; Family Account</strong>
    <a class="family-return" href="{{ route('dashboard') }}">Account dashboard</a>
    <form method="POST" action="{{ route('logout') }}">@csrf<button>Sign out</button></form>
</header>
