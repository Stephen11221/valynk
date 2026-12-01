@php
    $colors = ['appointment' => '#5115cc', 'document' => '#258a50', 'referral' => '#4587ef', 'message' => '#f4a724', 'announcement' => '#8052ca', 'system' => '#e05271'];
    $position = 0;
    $segments = [];
    foreach ($colors as $category => $color) {
        $count = $categories->get($category, 0);
        if ($count && $total) {
            $end = $position + 100 * $count / $total;
            $segments[] = $color.' '.number_format($position, 4, '.', '').'% '.number_format($end, 4, '.', '').'%';
            $position = $end;
        }
    }
    $ring = $segments ? 'conic-gradient('.implode(', ', $segments).')' : '#eef0f7';
@endphp
<aside class="institution-referral-insights institution-program-insights institution-doc-insights" aria-label="Notification insights">
    <section class="institution-panel">
        <h2>Notification Summary</h2>
        <div class="institution-status-breakdown">
            <div class="institution-status-ring" style="background: {{ $ring }}" aria-hidden="true"><span><strong>{{ number_format($total) }}</strong><small>Total</small></span></div>
            <ul>
                @foreach ($colors as $category => $color)
                    @php($count = $categories->get($category, 0))
                    <li><span class="institution-status-dot" style="background: {{ $color }}"></span><span>{{ \App\Notifications\InstitutionActivity::CATEGORIES[$category][0] }}</span><strong>{{ $count }} ({{ $total ? round(100 * $count / $total) : 0 }}%)</strong></li>
                @endforeach
            </ul>
        </div>
        <a class="institution-outline-button institution-view-referrals" href="{{ $indexUrl }}">View All Notifications <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </section>
    <section class="institution-panel">
        <h2>Quick Filters</h2>
        <ul class="institution-document-categories">
            @foreach ([
                ['Unread', 'envelope', ['tab' => 'unread'], $unread],
                ['Important', 'star', ['tab' => 'important'], $important],
                ['Announcements', 'bullhorn', ['tab' => 'announcement'], $categories->get('announcement', 0)],
                ['System Alerts', 'triangle-exclamation', ['tab' => 'system'], $categories->get('system', 0)],
                ['Appointments', 'calendar-days', ['category' => 'appointment'], $categories->get('appointment', 0)],
            ] as [$label, $icon, $parameters, $count])
                <li><a href="{{ route($indexRoute, $parameters + $baseFilters) }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span><strong>{{ number_format($count) }}</strong></a></li>
            @endforeach
        </ul>
    </section>
    <section class="institution-panel">
        <h2>Notification Settings</h2>
        <ul class="institution-document-categories">
            @foreach (\App\Notifications\InstitutionActivity::PREFERENCES as $category => $label)
                <li><span><i class="fa-regular fa-bell" aria-hidden="true"></i><span>{{ $label }}</span><strong @class(['institution-trend-positive' => $preferences[$category]])>{{ $preferences[$category] ? 'On' : 'Off' }}</strong></span></li>
            @endforeach
        </ul>
        <a class="institution-program-reports" href="{{ route('account.institution.notifications.settings') }}">Manage Settings <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </section>
</aside>
