@extends('layouts.institution')

@section('title', 'Notifications')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    use App\Notifications\InstitutionActivity;
    use Illuminate\Support\Arr;

    $title = 'Notifications';
    $indexRoute = 'account.institution.notifications.index';
    $indexUrl = route($indexRoute);
    $tabs = ['' => 'All', 'unread' => 'Unread ('.$unread.')', 'important' => 'Important', 'announcement' => 'Announcements', 'system' => 'System Alerts'];
    $baseFilters = Arr::except($filters, ['tab', 'category']);
    $metrics = [
        ['Total Notifications', number_format($total), 'bell', 'purple', null],
        ['Unread', number_format($unread), 'envelope', 'green', null],
        ['Important', number_format($important), 'star', 'orange', null],
        ['Announcements', number_format($categories->get('announcement', 0)), 'bullhorn', 'blue', null],
        ['System Alerts', number_format($categories->get('system', 0)), 'circle-check', 'purple', null],
    ];
@endphp

@section('content')
    <div class="institution-workspace">
        @include('account.partials.institution-records-heading', ['description' => 'Stay updated with important alerts and activity.', 'searchLabel' => 'Search notifications'])
        @include('account.partials.status')
        @if ($errors->any())<p role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">{{ $errors->first() }}</p>@endif
        @include('account.partials.institution-record-metrics')

        <div class="institution-program-grid institution-notification-grid">
            <section class="institution-panel institution-record-panel" aria-label="Notification feed">
                <div class="institution-notification-toolbar">
                    <nav class="institution-program-tabs" aria-label="Notification views">
                        @foreach ($tabs as $tab => $label)
                            <a href="{{ route($indexRoute, ($tab === '' ? [] : ['tab' => $tab]) + $baseFilters) }}" @if (($filters['tab'] ?? '') === $tab && empty($filters['category'])) aria-current="page" @endif>{{ $label }}</a>
                        @endforeach
                    </nav>
                    <div>
                        <form action="{{ route('account.institution.notifications.read-all') }}" method="POST">
                            @csrf
                            <button class="institution-outline-button" type="submit" @disabled(($institutionUnreadActivity ?? $unread) === 0)><i class="fa-solid fa-check" aria-hidden="true"></i> Mark all as read</button>
                        </form>
                        <details class="institution-notification-filter">
                            <summary class="institution-outline-button"><i class="fa-solid fa-filter" aria-hidden="true"></i> Filters</summary>
                            <form action="{{ $indexUrl }}" method="GET" aria-label="Filter notifications">
                                @foreach (Arr::only($filters, ['month', 'per_page', 'q']) as $field => $value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
                                <label class="institution-editor-field">Category<select name="category"><option value="">All categories</option>
                                    @foreach (InstitutionActivity::CATEGORIES as $key => [$label])<option value="{{ $key }}" @selected(($filters['category'] ?? '') === $key)>{{ $label }}</option>@endforeach
                                </select></label>
                                <button type="submit" class="institution-primary-button">Apply Filters</button>
                            </form>
                        </details>
                    </div>
                </div>
                @if (!empty($filters['category']))<p class="institution-document-scope">Category {{ InstitutionActivity::CATEGORIES[$filters['category']][0] }} <a href="{{ route($indexRoute, $baseFilters) }}">Clear</a></p>@endif
                <div class="institution-notification-rows">
                    @php
                        $previousGroup = null;
                    @endphp
                    @forelse ($notifications as $notification)
                        @php
                            $localDate = $notification->created_at->timezone('Africa/Nairobi');
                            $group = $localDate->isToday() ? 'Today' : ($localDate->isCurrentWeek() ? 'Earlier this week' : $localDate->format('F Y'));
                            $category = $notification->data['category'];
                            [$label, $icon, $tone] = InstitutionActivity::CATEGORIES[$category] ?? ['Activity', 'bell', 'purple'];
                            $isUnread = $notification->unread();
                            $isImportant = $notification->data['important'] ?? false;
                        @endphp
                        @if ($group !== $previousGroup)
                            <h2 class="institution-notification-group">{{ $group }}</h2>
                            @php($previousGroup = $group)
                        @endif
                        <article @class(['institution-notification-row', 'is-unread' => $isUnread])>
                            <span class="institution-summary-icon {{ $tone }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i></span>
                            <div class="institution-notification-body">
                                <form method="POST" action="{{ route('account.institution.notifications.open', $notification) }}">
                                    @csrf
                                    <button type="submit">{{ $notification->data['title'] }}</button>
                                </form>
                                <p>{{ $notification->data['description'] }}</p>
                                <span class="institution-record-badge" data-value="{{ $category }}">{{ $label }}</span>
                            </div>
                            <time datetime="{{ $localDate->toAtomString() }}">{{ $localDate->isToday() ? $localDate->format('g:i A') : ($localDate->isYesterday() ? 'Yesterday' : $localDate->format('j M Y')) }}</time>
                            <span class="institution-notification-indicators">
                                @if($isImportant)<i class="fa-solid fa-star" aria-label="Important"></i>@endif
                                @if($isUnread)<span class="institution-status-dot" aria-label="Unread"></span>@endif
                            </span>
                            <details class="institution-notification-actions">
                                <summary class="institution-row-action" aria-label="Actions for {{ $notification->data['title'] }}"><i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i></summary>
                                <div>
                                    @foreach ([
                                        ($isUnread ? 'read' : 'unread') => $isUnread ? 'Mark as read' : 'Mark as unread',
                                        ($isImportant ? 'unimportant' : 'important') => $isImportant ? 'Remove importance' : 'Mark as important',
                                    ] as $action => $actionLabel)
                                        <form method="POST" action="{{ route('account.institution.notifications.update', $notification) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="{{ $action }}"><button type="submit">{{ $actionLabel }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            </details>
                        </article>
                    @empty
                        <p class="institution-inbox-empty">No notifications match this view.</p>
                    @endforelse
                </div>
                @include('account.partials.institution-record-pagination', ['records' => $notifications, 'recordLabel' => 'notifications'])
            </section>
            @include('account.partials.institution-notification-insights')
        </div>
    </div>
@endsection
