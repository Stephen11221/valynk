@php($activeSection = $section ?? (request()->route('section') ?? 'overview'))
<aside class="institution-sidebar" id="institution-sidebar" aria-label="Institution navigation">
    <a class="institution-brand" href="{{ route('dashboard') }}" aria-label="VALYNK institution dashboard"><span>Institution Dashboard</span></a>
    <nav>
        <a href="{{ route('dashboard') }}" @if($activeSection === 'overview') aria-current="page" @endif><i class="fa-solid fa-house" aria-hidden="true"></i>Overview</a>
        <a href="{{ route('account.institution.school.index') }}" @if($activeSection === 'school') aria-current="page" @endif><i class="fa-solid fa-school" aria-hidden="true"></i>School Workspace</a>
        <a href="{{ route('development.providers') }}"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>Find Providers</a>
        <a href="{{ route('account.institution.students.index') }}" @if($activeSection === 'students') aria-current="page" @endif><i class="fa-solid fa-people-group" aria-hidden="true"></i>Students</a>
        <a href="{{ route('account.institution.referrals.index') }}" @if($activeSection === 'referrals') aria-current="page" @endif><i class="fa-solid fa-link" aria-hidden="true"></i>Referrals &amp; Matches</a>
        <a href="{{ route('account.institution.programs.index') }}" @if($activeSection === 'programs') aria-current="page" @endif><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Programs</a>
        <a href="{{ route('account.institution.engagements.index') }}" @if($activeSection === 'engagements') aria-current="page" @endif><i class="fa-solid fa-people-arrows-left-right" aria-hidden="true"></i>Engagements</a>
        <a href="{{ route('account.institution.reports.index') }}" @if($activeSection === 'reports') aria-current="page" @endif><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Reports &amp; Impact</a>
        <a href="{{ route('account.institution.appointments.index') }}" @if($activeSection === 'appointments') aria-current="page" @endif><i class="fa-regular fa-calendar" aria-hidden="true"></i>Appointments</a>
        <a href="{{ route('account.institution.messages.index') }}" @if($activeSection === 'messages') aria-current="page" @endif><i class="fa-regular fa-message" aria-hidden="true"></i>Messages</a>
        <a href="{{ route('masterclasses.dashboard') }}"><i class="fa-solid fa-layer-group" aria-hidden="true"></i>Group Impact Pass</a>
        <a href="{{ route('account.institution.section', 'payments') }}" @if($activeSection === 'payments') aria-current="page" @endif><i class="fa-regular fa-credit-card" aria-hidden="true"></i>Payments</a>
        <a href="{{ route('account.institution.documents.index') }}" @if($activeSection === 'documents') aria-current="page" @endif><i class="fa-regular fa-file-lines" aria-hidden="true"></i>Documents</a>
        <a href="{{ route('account.institution.notifications.index') }}" @if($activeSection === 'notifications') aria-current="page" @endif><i class="fa-regular fa-bell" aria-hidden="true"></i>Notifications
            @if ($institutionUnreadActivity ?? 0)<small class="institution-unread-count" aria-label="{{ $institutionUnreadActivity }} unread">{{ $institutionUnreadActivity > 99 ? '99+' : $institutionUnreadActivity }}</small>@endif
        </a>
        <a href="{{ route('account.institution.settings.index') }}" @if($activeSection === 'settings') aria-current="page" @endif><i class="fa-solid fa-gear" aria-hidden="true"></i>Settings</a>
    </nav>
    <section class="institution-help"><span><i class="fa-solid fa-headset" aria-hidden="true"></i></span><div><strong>Need Help?</strong><small>Institution Support</small><a href="{{ route('account.institution.messages.index', ['thread' => 'support']) }}">Contact Support</a></div></section>
    <div class="institution-sidebar-user"><span>{{ mb_substr($user->name, 0, 1) }}</span><div><strong>{{ $user->name }}</strong><small>Institution Administrator</small></div></div>
</aside>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.querySelector('.institution-menu-toggle');
        const sidebar = document.getElementById('institution-sidebar');
        toggle?.addEventListener('click', () => {
            const isOpen = sidebar?.classList.toggle('is-open') ?? false;
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar?.classList.contains('is-open')) {
                sidebar.classList.remove('is-open');
                toggle?.setAttribute('aria-expanded', 'false');
                toggle?.focus();
            }
        });
    });
</script>
