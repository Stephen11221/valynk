@extends('layouts.institution')

@section('title', $isInstitution || $providerPortal ? 'Messages' : 'Institution Messages')
@section('body-class', $isInstitution ? 'institution-records' : '')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@if (!$isInstitution)
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/institution-dashboard.css') }}?v={{ filemtime(public_path('css/institution-dashboard.css')) }}">
    @endpush
@endif

@php
    use Illuminate\Support\Arr;
    use Illuminate\Support\Str;

    $title = $isInstitution || $providerPortal ? 'Messages' : 'Institution Messages';
    $indexRoute = $isInstitution ? 'account.institution.messages.index' : 'account.inbox.index';
    $indexParameters = $providerPortal ? ['section' => 'messages'] : [];
    $indexRoute = $providerPortal ? 'account.provider.section' : $indexRoute;
    $indexUrl = route($indexRoute, $indexParameters);
    $types = ['provider' => 'Provider', 'parent' => 'Parent', 'support' => 'VALYNK Team', 'institution' => 'Institution'];
    $tabs = $isInstitution
        ? ['' => 'All', 'unread' => 'Unread', 'provider' => 'Providers', 'parent' => 'Parents', 'support' => 'VALYNK Team', 'archived' => 'Archived']
        : (['' => 'All', 'unread' => 'Unread'] + ($isProvider ? ['archived' => 'Archived'] : []));
    $metrics = [
        ['Total Conversations', number_format($counts['total']), 'comments', 'purple', null],
        ['Unread', number_format($counts['unread']), 'reply', 'blue', null],
        ['With Providers', number_format($counts['provider']), 'users', 'orange', null],
        ['With Parents', number_format($counts['parent']), 'user-group', 'green', null],
        ['From VALYNK Team', number_format($counts['support']), 'headset', 'pink', null],
    ];
    $supportThread = $selected === 'support';
    $contact = $active ? ($active->institution_id === $user->id ? $active->recipient : $active->institution) : null;
    $contactName = $supportThread ? 'VALYNK Support' : $contact?->name;
    $contactType = $supportThread ? 'support' : match ($contact?->account_type) {'Provider' => 'provider', 'Family' => 'parent', default => 'institution'};
@endphp

@section('content')
    <div @class(['institution-workspace', 'institution-inbox-workspace', 'provider-inbox' => $providerPortal, 'provider-thread-open' => $providerPortal && $selected !== null])>
        @if ($isInstitution)
            @include('account.partials.institution-records-heading', ['description' => 'Communicate with providers, parents, and the VALYNK team.', 'searchLabel' => 'Search messages'])
        @else
            <header class="institution-page-heading"><div><h1>{{ $title }}</h1><p>{{ $providerPortal ? 'Talk with clients, institutions and VALYNK Support.' : 'Read and reply to your conversations.' }}</p></div></header>
        @endif
        @include('account.partials.status')
        @if ($errors->any())<p class="mb-3 rounded-lg bg-rose-50 p-3 text-rose-800" role="alert">{{ $errors->first() }}</p>@endif
        @if ($isInstitution)
            <div class="institution-program-summary">
                @include('account.partials.institution-record-metrics')
                <a class="institution-primary-button" href="{{ route('account.institution.messages.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> New Message</a>
            </div>
        @endif

        <div class="institution-inbox-grid">
            <section class="institution-panel institution-thread-list" aria-label="Conversations">
                <nav class="institution-program-tabs" aria-label="Conversation filters">
                    @foreach ($tabs as $tab => $label)
                        <a href="{{ route($indexRoute, $indexParameters + Arr::except($filters, ['tab', 'thread']) + ($tab === '' ? [] : ['tab' => $tab])) }}"
                            @if (($filters['tab'] ?? '') === $tab) aria-current="page" @endif>{{ $label }}@if($tab === 'unread') ({{ $counts['unread'] }})@endif</a>
                    @endforeach
                </nav>
                <form class="institution-record-filters" method="GET" action="{{ $indexUrl }}" aria-label="Search conversations">
                    @foreach (Arr::only($filters, ['tab', 'month']) as $field => $value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
                    <label class="institution-record-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="sr-only">Search conversations</span><input name="q" type="search" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Search conversations…"></label>
                    <button type="submit" class="institution-outline-button"><i class="fa-solid fa-filter" aria-hidden="true"></i> Filters</button>
                </form>
                @forelse ($threads as $thread)
                    <a class="institution-thread-item" href="{{ route($indexRoute, $indexParameters + array_replace(Arr::except($filters, 'thread'), ['thread' => $thread['key'], 'page' => $threads->currentPage()])) }}#conversation"
                        @if ($selected === $thread['key']) aria-current="true" @endif>
                        <span class="institution-inbox-avatar" data-type="{{ $thread['type'] }}" aria-hidden="true">{{ Str::upper(Str::substr($thread['name'], 0, 2)) }}</span>
                        <span class="institution-thread-label">
                            <span><strong>{{ $thread['name'] }}</strong> <small class="institution-thread-role" data-type="{{ $thread['type'] }}">{{ $types[$thread['type']] }}</small></span>
                            <small>{{ Str::limit($thread['preview'] ?: 'Start a conversation', 72) }}</small>
                        </span>
                        <span class="institution-thread-time">
                            @if ($thread['at'])<time datetime="{{ $thread['at']->toAtomString() }}">{{ $thread['at']->timezone('Africa/Nairobi')->format('j M, g:i A') }}</time>@endif
                            @if ($thread['unread'] && !$thread['muted'])<b aria-label="{{ $thread['unread'] }} unread">{{ number_format($thread['unread']) }}</b>@endif
                            @if ($thread['important'])<i class="fa-solid fa-star" aria-label="Important"></i>@endif
                        </span>
                    </a>
                @empty
                    <p class="institution-inbox-empty">No conversations match this view.</p>
                @endforelse
                <div class="institution-thread-pagination">
                    <span>Showing {{ $threads->firstItem() ?? 0 }}–{{ $threads->lastItem() ?? 0 }} of {{ number_format($threads->total()) }} conversations</span>
                    @if ($threads->hasPages()){{ $threads->onEachSide(0)->links() }}@endif
                </div>
            </section>

            <section class="institution-panel institution-thread-content" id="conversation" aria-label="Conversation">
                @if ($messages)
                    @if ($providerPortal)
                        <a class="provider-text-link provider-inbox-back" href="{{ route($indexRoute, $indexParameters + Arr::except($filters, 'thread')) }}">← All conversations</a>
                    @endif
                    <header class="institution-inbox-contact">
                        <span class="institution-inbox-avatar" data-type="{{ $contactType }}" aria-hidden="true">{{ Str::upper(Str::substr($contactName, 0, 2)) }}</span>
                        <div><h2>{{ $contactName }} <small class="institution-thread-role" data-type="{{ $contactType }}">{{ $types[$contactType] }}</small></h2>
                            @if ($active?->program)<p>{{ $active->program->name }}</p>@endif
                        </div>
                        @if ($isProvider && $active)
                            <form class="ml-auto" method="POST" action="{{ route('account.provider.messages.archive', $active) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="archived" value="{{ $active->recipient_archived_at ? 0 : 1 }}">
                                <button class="provider-action secondary" type="submit">{{ $active->recipient_archived_at ? 'Restore' : 'Archive' }}</button>
                            </form>
                        @endif
                    </header>
                    <div class="institution-message-history">
                        @if ($messages->hasMorePages())<a class="institution-engagement-reference" href="{{ $messages->nextPageUrl() }}#conversation">Older messages</a>@endif
                        @php($displayDate = null)
                        @forelse ($messages->getCollection()->reverse() as $message)
                            @php($sentAt = $message->created_at->timezone('Africa/Nairobi'))
                            @if ($displayDate !== $sentAt->toDateString())
                                @php($displayDate = $sentAt->toDateString())
                                <p class="institution-message-date">{{ $sentAt->isToday() ? 'Today' : $sentAt->format('j M Y') }}</p>
                            @endif
                            @php($mine = $message->sender_id === $user->id)
                            <article @class(['institution-message-line', 'sent' => $mine])>
                                <small>{{ $mine ? 'You' : $contactName }} · <time datetime="{{ $sentAt->toAtomString() }}">{{ $sentAt->format('g:i A') }}</time></small>
                                <div class="institution-message-bubble">
                                    @if ($message->body)<p>{{ $message->body }}</p>@endif
                                    @if ($active && $message->attachment_name)
                                        <a href="{{ route('account.inbox.download', [$active, $message]) }}"><i class="fa-solid fa-paperclip" aria-hidden="true"></i> {{ $message->attachment_name }}</a>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <p class="institution-inbox-empty">Start the conversation with a message.</p>
                        @endforelse
                        @if ($messages->previousPageUrl())<a class="institution-engagement-reference" href="{{ $messages->previousPageUrl() }}#conversation">Newer messages</a>@endif
                    </div>
                    <form class="institution-message-compose" method="POST" enctype="multipart/form-data" action="{{ $supportThread ? route($isProvider ? 'account.provider.messages.support' : 'account.institution.messages.support') : route($providerPortal ? 'account.provider.messages.send' : 'account.inbox.send', $active) }}">
                        @csrf
                        @if ($active)
                            <label class="institution-attachment-control" title="Attach a file">
                                <i class="fa-solid fa-paperclip" aria-hidden="true"></i><span class="sr-only">Attach a file</span>
                                <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp,.docx,.xlsx">
                            </label>
                        @endif
                        <textarea name="body" rows="2" maxlength="2000" placeholder="Type your message…" aria-label="Message" @required($supportThread)>{{ is_string(old('body')) ? old('body') : '' }}</textarea>
                        <button type="submit" class="institution-primary-button" aria-label="Send message"><i class="fa-regular fa-paper-plane" aria-hidden="true"></i></button>
                    </form>
                @else
                    <p class="institution-inbox-empty">Select a conversation to read and reply.</p>
                @endif
            </section>

            <aside class="institution-inbox-details" aria-label="Conversation details">
                @if ($messages)
                    <section class="institution-panel">
                        <h2>Conversation Details</h2>
                        <div class="institution-inbox-contact"><span class="institution-inbox-avatar" data-type="{{ $contactType }}" aria-hidden="true">{{ Str::upper(Str::substr($contactName, 0, 2)) }}</span><div><strong>{{ $contactName }}</strong><p>{{ $types[$contactType] }}</p></div></div>
                        <h3>About This Conversation</h3>
                        <dl>
                            @if ($active)
                                <div><dt>Started On</dt><dd>{{ $active->created_at->timezone('Africa/Nairobi')->format('j M Y') }}</dd></div>
                                @if ($active->program)<div><dt>Program</dt><dd>{{ $active->program->name }}</dd></div>@endif
                                <div><dt>Participants</dt><dd>2</dd></div>
                            @else
                                <div><dt>Team</dt><dd>Institution Support</dd></div>
                            @endif
                        </dl>
                    </section>
                    @if ($active)
                        <section class="institution-panel">
                            <h2>Shared Files</h2>
                            <ul class="institution-shared-files">
                                @forelse ($files as $file)
                                    <li><i class="fa-regular fa-file-lines" aria-hidden="true"></i><span><strong>{{ $file->attachment_name }}</strong><small>{{ number_format($file->attachment_size / 1024, 1) }} KB</small></span><a href="{{ route('account.inbox.download', [$active, $file]) }}" aria-label="Download {{ $file->attachment_name }}"><i class="fa-solid fa-download" aria-hidden="true"></i></a></li>
                                @empty
                                    <li>No files shared yet.</li>
                                @endforelse
                            </ul>
                        </section>
                        @if ($isInstitution)
                            <section class="institution-panel">
                                <h2>Conversation Actions</h2>
                                <div class="institution-conversation-actions">
                                    @foreach ([
                                        'is_important' => ['star', $active->is_important ? 'Unmark Important' : 'Mark as Important'],
                                        'is_muted' => ['bell-slash', $active->is_muted ? 'Unmute Conversation' : 'Mute Conversation'],
                                        'is_archived' => ['box-archive', $active->is_archived ? 'Restore Conversation' : 'Archive Conversation'],
                                    ] as $preference => [$icon, $label])
                                        <form method="POST" action="{{ route('account.institution.messages.preferences', $active) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="preference" value="{{ $preference }}"><input type="hidden" name="enabled" value="{{ $active->{$preference} ? 0 : 1 }}">
                                            <button type="submit"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i> {{ $label }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                    @endif
                @endif
            </aside>
        </div>
    </div>
    <script src="{{ asset('js/institution-inbox.js') }}?v={{ filemtime(public_path('js/institution-inbox.js')) }}" defer></script>
@endsection
