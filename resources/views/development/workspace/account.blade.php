@if ($section === 'notifications')
    <section class="card">
        <div class="row">
            <h2>Account updates</h2>
            <a href="{{ route('development.workspace', ['notifications', 'unread' => !request()->boolean('unread')]) }}">{{ request()->boolean('unread') ? 'Show all' : 'Unread only' }}</a>
            @if ($notifications->total())
                <form method="post" action="{{ route('development.workspace.read') }}">@csrf @method('PATCH')<button>Mark all as read</button></form>
            @endif
        </div>
        @forelse ($notifications as $notification)
            <div class="line">
                <div><strong>{{ $notification->data['title'] ?? 'Account update' }}</strong><p>{{ $notification->data['message'] ?? $notification->data['body'] ?? '' }}</p></div>
                <span>{{ $notification->read_at ? 'Read' : 'New' }} · {{ $notification->created_at->diffForHumans() }}</span>
                @unless ($notification->read_at)
                    <form method="post" action="{{ route('development.workspace.notification', $notification) }}">
                        @csrf @method('PATCH')
                        <button>Mark as read</button>
                    </form>
                @endunless
            </div>
        @empty
            <p>No account notifications yet.</p>
        @endforelse
        <div class="row">
            @if ($notifications->previousPageUrl())<a href="{{ $notifications->previousPageUrl() }}">Newer updates</a>@endif
            @if ($notifications->nextPageUrl())<a href="{{ $notifications->nextPageUrl() }}">Older updates</a>@endif
        </div>
    </section>
    <section class="card">
        <h2>Recent support replies</h2>
        @forelse ($replies as $reply)
            <div class="line"><span>{{ $reply->body }}</span><small>{{ $reply->created_at->diffForHumans() }}</small></div>
        @empty
            <p>No replies yet.</p>
        @endforelse
        <a class="btn" href="{{ route('development.workspace', 'support') }}">Open support</a>
    </section>
@elseif ($section === 'settings')
    <div class="split">
        <section class="card">
            <h2>{{ $user->name }}</h2><p>{{ $user->email }}</p><p>{{ $user->phone }}</p>
            <a class="btn primary" href="{{ route('account.profile.edit') }}">Edit account details</a>
        </section>
        <section class="card">
            <h2>Family records</h2>
            <p>Review assessment consent, child access and contact options for record corrections.</p>
            <a class="btn" href="{{ route('development.workspace', 'safeguarding') }}">Review safeguarding</a>
        </section>
    </div>
@elseif ($section === 'safeguarding')
    <section class="card">
        <h2>Assessment consent</h2>
        <p>Check which assessments have been submitted for your children.</p>
        @forelse ($children as $child)
            <div class="line">
                <strong>{{ $child->name }}</strong>
                <span>{{ $child->assessments->first()?->consented_at?->format('j M Y') ?? 'No consent on the latest assessment' }}</span>
            </div>
        @empty
            <p>No child profiles to review.</p>
        @endforelse
        <a class="btn" href="{{ route('development.workspace', 'learning-access') }}">Review learning access</a>
    </section>
    <section class="card">
        <h2>Report a concern or request a correction</h2>
        <p>Tell support which record needs attention. Leave passwords and sensitive documents out of the message.</p>
        <a class="btn primary" href="{{ route('development.workspace', 'support') }}">Contact support</a>
        @if ($user->account_type === 'Family')
            <a class="btn" href="{{ route('account.family.documents') }}">My documents</a>
        @endif
    </section>
@else
    <section class="card">
        <h2>Common questions</h2>
        <details><summary>Where is my report?</summary><p>Complete the assessment and consent step, then open <a href="{{ route('development.workspace', 'reports') }}">My Reports</a>.</p></details>
        <details><summary>Where can I check a session?</summary><p>Open <a href="{{ route('development.workspace', 'bookings') }}">Bookings</a> to see requests and scheduled sessions.</p></details>
    </section>
    @include('account.partials.support-chat', ['floating' => false, 'feedUrl' => route('account.chat.index'), 'sendUrl' => route('account.chat.store'), 'chatTitle' => 'Chat with support', 'isSupport' => false])
@endif
