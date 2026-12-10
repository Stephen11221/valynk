<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Overview') | VALYNK Admin Dashboard</title>

    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
            color: #0F172A;
        }
        .admin-header-brand {
            flex: 0 0 clamp(84px, 12vw, 140px);
        }
        .admin-header-brand img {
            display: block;
            width: 100%;
            height: auto;
        }
        .admin-sidebar {
            background: linear-gradient(180deg, #050923 0%, #080d2e 100%);
            border-right: 1px solid rgba(148, 163, 184, 0.12);
            box-shadow: inset -1px 0 0 rgba(255, 255, 255, 0.02);
        }
        .sidebar-item-active {
            background: linear-gradient(90deg, #3510c7 0%, #4b18e6 100%);
            color: #FFFFFF !important;
            font-weight: 700;
            border: 1px solid rgba(167, 139, 250, 0.4);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.04), 0 8px 20px rgba(79, 34, 214, 0.24);
        }
        .sidebar-item-hover {
            color: rgba(226, 232, 240, 0.92);
        }
        .sidebar-item-hover:hover {
            background: rgba(148, 163, 184, 0.08);
            color: #FFFFFF;
        }
        #adminSidebar .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.35) transparent;
        }
        #adminSidebar .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }
        #adminSidebar .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.35);
            border-radius: 999px;
        }

    </style>
</head>
<body class="h-full antialiased overflow-x-hidden bg-slate-100">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <div id="adminSidebarBackdrop" class="fixed inset-0 z-30 bg-slate-950/40 opacity-0 pointer-events-none transition-opacity duration-200 lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="adminSidebar" class="admin-sidebar fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col overflow-hidden transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:self-start lg:w-64 lg:translate-x-0 lg:transition-none text-slate-300">
            <div class="flex min-h-0 flex-1 flex-col">
                <!-- Brand Header -->
                <div class="shrink-0 border-b border-slate-800/80 px-6 py-5">
                    <div class="flex items-center justify-between gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                            <div class="bg-white p-1 rounded-md shadow-sm">
                                <x-valynk-logo alt="VALYNK Logo" class="h-7 w-auto object-contain" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-extrabold text-white tracking-wider">VALYNK</span>
                                <span class="text-[9px] font-bold text-amber-400 tracking-widest uppercase">Admin Dashboard</span>
                            </div>
                        </a>
                        <button type="button" id="closeMobileSidebar" class="ml-auto text-slate-300 hover:text-white lg:hidden" aria-label="Close menu">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="sidebar-scroll min-h-0 flex-1 overflow-y-auto overscroll-contain px-3 py-4">
                    <nav aria-label="Admin navigation" class="space-y-1 text-xs">
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.dashboard') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-300' }}">
                            <i class="fa-solid fa-house w-4 text-center text-sm"></i>
                            <span>Overview</span>
                        </a>

                        <a href="{{ route('admin.users') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.users*') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-users w-4 text-center text-sm"></i>
                            <span>Accounts</span>
                        </a>

                        <a href="{{ route('admin.providers') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.providers') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-user-doctor w-4 text-center text-sm"></i>
                            <span>Providers</span>
                        </a>

                        <a href="{{ route('admin.users', ['role' => 'institution']) }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->fullUrlIs('*role=institution*') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-building-columns w-4 text-center text-sm"></i>
                            <span>Institutions</span>
                        </a>

                        <a href="{{ route('admin.matches') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.matches') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-link w-4 text-center text-sm"></i>
                            <span>Matches</span>
                        </a>

                        <a href="{{ route('admin.transactions') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.transactions') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-arrow-right-arrow-left w-4 text-center text-sm"></i>
                            <span>Transactions</span>
                        </a>

                        <a href="{{ route('admin.payments') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.payments') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-regular fa-credit-card w-4 text-center text-sm"></i>
                            <span>Payments</span>
                        </a>

                        <a href="{{ route('admin.solutions.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.solutions.*') || (request()->routeIs('admin.pages.*') && request()->route('slug') === 'solutions') || (request()->routeIs('admin.content.*') && request()->route('sitePage')?->slug === 'solutions') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-layer-group w-4 text-center text-sm" aria-hidden="true"></i>
                            <span>Solutions</span>
                        </a>

                        <a href="{{ route('admin.subscriptions') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.subscriptions') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-tag w-4 text-center text-sm"></i>
                            <span>Subscriptions</span>
                        </a>

                              <a href="{{ route('admin.content') }}"
                                  class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ (request()->routeIs('admin.content') || (request()->routeIs('admin.pages.*') && request()->route('slug') !== 'solutions') || (request()->routeIs('admin.content.*') && request()->route('sitePage')?->slug !== 'solutions')) ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-file-pen w-4 text-center text-sm"></i>
                            <span>Content Management</span>
                        </a>

                        @if(\Illuminate\Support\Facades\Route::has('admin.pages.edit') && is_array(config('site-pages')))
                        <details class="mt-2" open>
                            <summary class="cursor-pointer rounded-lg px-3.5 py-2.5 text-sm font-semibold text-slate-300">Website Page Editors</summary>
                            <ul class="ml-3 space-y-1 border-l border-slate-700 pl-2" aria-label="Website page editors">
                                @foreach(config('site-pages') as $pageSlug => $pageDefaults)
                                    @php($isEditingPage = (request()->routeIs('admin.pages.*') && request()->route('slug') === $pageSlug) || (request()->routeIs('admin.content.*') && request()->route('sitePage')?->slug === $pageSlug))
                                    <li>
                                        <a href="{{ route('admin.pages.edit', $pageSlug) }}" @if($isEditingPage) aria-current="page" @endif class="flex items-center gap-3 rounded-lg px-3.5 py-2 text-sm transition-all {{ $isEditingPage ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                                            <i class="fa-regular fa-file-lines w-4 text-center" aria-hidden="true"></i>
                                            <span>{{ $pageSlug === 'solutions' ? 'Solutions Landing Page' : \Illuminate\Support\Str::headline($pageSlug) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </details>
                        @endif

                              <a href="{{ route('admin.reports') }}"
                                  class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.reports') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-chart-column w-4 text-center text-sm"></i>
                            <span>Reports & Analytics</span>
                        </a>

                              <a href="{{ route('admin.communications') }}"
                                  class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.communications') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-comments w-4 text-center text-sm"></i>
                            <span>Communications</span>
                        </a>

                        <a href="{{ route('admin.chat.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.chat.*') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-circle-question w-4 text-center text-sm"></i>
                            <span>Disputes & Support</span>
                        </a>

                        <a href="{{ route('admin.settings') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.settings') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-gear w-4 text-center text-sm"></i>
                            <span>System Settings</span>
                        </a>

                        <a href="{{ route('admin.audit-logs') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.audit-logs') ? 'sidebar-item-active' : 'sidebar-item-hover text-slate-400' }}">
                            <i class="fa-solid fa-file-lines w-4 text-center text-sm"></i>
                            <span>Audit Logs</span>
                        </a>
                    </nav>

                    <div class="mt-5 rounded-xl border border-indigo-800/40 bg-indigo-950/60 p-3.5">
                        <div class="flex items-start gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-600/30 text-indigo-400">
                                <i class="fa-solid fa-headset text-sm" aria-hidden="true"></i>
                            </div>
                            <div class="min-w-0 text-[11px]">
                                <p class="font-bold text-white">Need Help?</p>
                                <p class="text-[10px] font-medium text-slate-400">Admin Support</p>
                                <p class="mt-1 break-all font-mono text-[10px] text-indigo-300">adminsupport@valynk.co.ke</p>
                                <p class="font-mono text-[10px] text-indigo-300">+254 700 123 456</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Profile & Logout -->
            <div class="shrink-0 border-t border-slate-800/80 bg-[#0d1d2e] p-4">
                <!-- Admin Profile -->
                <div class="flex items-center gap-2.5">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-indigo-600 text-white font-bold text-xs flex items-center justify-center shadow-md">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0 text-xs">
                            <p class="truncate font-bold leading-tight text-white">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-slate-400">Administrator</p>
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-slate-600 bg-slate-800 px-3 py-2 text-xs font-semibold text-white transition-colors hover:bg-slate-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">
                        <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                        <span>Log out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 w-full bg-[#F4F6F9]">
            <!-- Top Bar Header -->
            <header class="bg-white border-b border-slate-200/80 sticky top-0 z-30 px-4 py-3 sm:px-6 sm:py-4 shadow-2xs">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <button id="openMobileSidebar" type="button" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-slate-50 p-2 text-slate-700 hover:bg-slate-100 lg:hidden" aria-label="Open menu">
                            <i class="fa-solid fa-bars"></i>
                        </button>

                        <a href="{{ route('admin.dashboard') }}" class="admin-header-brand">
                            <x-valynk-logo />
                        </a>

                        <div class="min-w-0">
                            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">@yield('header_title', 'Overview')</h1>
                            <p class="text-xs font-medium text-slate-500 mt-0.5">@yield('header_subtitle', "Welcome back, Admin! Here's what's happening on VALYNK today.")</p>
                        </div>
                    </div>

                    <div class="hidden items-center gap-2 text-xs font-semibold text-slate-500 sm:flex">
                        <i class="fa-regular fa-calendar"></i>
                        <time datetime="{{ now()->toDateString() }}">{{ now()->format('d M Y') }}</time>
                    </div>
                </div>
            </header>

            <!-- Page Body Content -->
            <main class="flex-1 p-4 sm:p-6 space-y-4 sm:space-y-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const adminSidebar = document.getElementById('adminSidebar');
        const adminSidebarBackdrop = document.getElementById('adminSidebarBackdrop');
        const openMobileSidebar = document.getElementById('openMobileSidebar');
        const closeMobileSidebar = document.getElementById('closeMobileSidebar');

        function setSidebarOpen(isOpen) {
            if (!adminSidebar || !adminSidebarBackdrop) {
                return;
            }

            if (window.innerWidth >= 1024) {
                adminSidebar.classList.remove('-translate-x-full');
                adminSidebar.classList.add('translate-x-0');
                adminSidebarBackdrop.classList.add('opacity-0');
                adminSidebarBackdrop.classList.add('pointer-events-none');
                adminSidebarBackdrop.classList.remove('opacity-100');
                document.body.classList.remove('overflow-hidden');
                return;
            }

            adminSidebar.classList.toggle('-translate-x-full', !isOpen);
            adminSidebar.classList.toggle('translate-x-0', isOpen);
            adminSidebarBackdrop.classList.toggle('opacity-0', !isOpen);
            adminSidebarBackdrop.classList.toggle('pointer-events-none', !isOpen);
            adminSidebarBackdrop.classList.toggle('opacity-100', isOpen);
            document.body.classList.toggle('overflow-hidden', isOpen);
        }

        if (window.innerWidth >= 1024) {
            adminSidebar?.classList.remove('-translate-x-full');
            adminSidebar?.classList.add('translate-x-0');
            adminSidebarBackdrop?.classList.add('opacity-0');
            adminSidebarBackdrop?.classList.add('pointer-events-none');
            adminSidebarBackdrop?.classList.remove('opacity-100');
            document.body.classList.remove('overflow-hidden');
        }

        openMobileSidebar?.addEventListener('click', () => setSidebarOpen(true));
        closeMobileSidebar?.addEventListener('click', () => setSidebarOpen(false));
        adminSidebarBackdrop?.addEventListener('click', () => setSidebarOpen(false));

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                setSidebarOpen(false);
                document.body.classList.remove('overflow-hidden');
            }
        });
    </script>
@include('partials.authenticated-chat')
</body>
</html>
