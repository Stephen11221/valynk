<header class="institution-topbar">
    <button class="institution-menu-toggle" type="button" aria-label="Open institution navigation" aria-expanded="false" aria-controls="institution-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
    <form action="{{ route('development.providers') }}" method="GET" role="search" class="institution-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input name="q" type="search" maxlength="100" placeholder="Search providers and support" aria-label="Search providers"><button type="submit">Search</button></form>
    <a href="{{ route('account.institution.notifications.index') }}" aria-label="Notifications{{ ($institutionUnreadActivity ?? 0) ? ', '.$institutionUnreadActivity.' unread' : '' }}" class="institution-topbar-icon">
            <i class="fa-regular fa-bell" aria-hidden="true"></i>@if ($institutionUnreadActivity ?? 0)<small class="institution-unread-count" aria-hidden="true">{{ $institutionUnreadActivity > 99 ? '99+' : $institutionUnreadActivity }}</small>@endif
        </a>
    <a href="{{ route('account.institution.messages.index') }}" aria-label="Messages" class="institution-topbar-icon"><i class="fa-regular fa-envelope" aria-hidden="true"></i></a>
    <details class="institution-user-menu"><summary><span>{{ mb_substr($user->name, 0, 1) }}</span><div><strong>{{ $user->name }}</strong><small>Institution Administrator</small></div><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary><div><a href="{{ route('account.profile.edit') }}">Account profile</a><a href="{{ route('home') }}">Visit website</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form></div></details>
</header>
