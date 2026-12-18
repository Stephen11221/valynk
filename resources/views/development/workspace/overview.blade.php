<div class="row">
    <div><h1>Family development overview</h1><p>Manage every development journey in one place.</p></div>
    <a class="btn" href="{{ route('development.workspace', ['programs', 'view' => 'catalogue']) }}">Explore programs →</a>
</div>
<section class="hero row">
    <div>
        <small class="eyebrow">Continuing development</small>
        <h2>{{ $catalogue[$solution]['title'] ?? 'One account. Every child. Lifelong growth.' }}</h2>
        <p>{{ $solution ? 'Choose a child or add a profile to begin your selected program.' : 'Understand strengths, build capabilities and track progress.' }}</p>
    </div>
    <a class="btn primary" href="{{ route('development.workspace', ['children', 'add' => 1, 'solution' => $solution]) }}">+ Add a child</a>
</section>
<div class="metrics">
    @foreach ([
        ['Child profiles', $children->count(), 'Children in your account', 'children'],
        ['Confirmed enrolments', $connections->whereIn('status', \App\Models\DevelopmentConnection::SCHEDULABLE_STATES)->count(), 'Current provider engagements', 'programs'],
        ['Assessments submitted', $reports->count(), 'Reports available', 'reports'],
        ['Upcoming bookings', $upcoming->count(), 'Scheduled appointments', 'bookings'],
    ] as [$label, $count, $note, $target])
        <section class="card metric">
            <h2>{{ $label }}</h2><strong>{{ $count }}</strong><p>{{ $note }}</p>
            <a class="btn" aria-label="View {{ $label }}" href="{{ route('development.workspace', $target) }}">View</a>
        </section>
    @endforeach
</div>
<div class="actions">
    @foreach (['assessments' => 'Start assessment', 'learning-access' => 'Open learning', 'progress' => 'Track progress', 'referrals' => 'Refer a parent'] as $target => $label)
        <a class="btn" href="{{ route('development.workspace', $target) }}">{{ $label }}</a>
    @endforeach
</div>
<div class="split">
    <section class="card">
        <h2>My children</h2>
        @forelse ($children as $child)
            <div class="line">
                <div><strong>{{ $child->name }}</strong><p>{{ $reports->where('development_child_id', $child->id)->count() }} submitted assessments</p></div>
                <a class="btn" href="{{ route('development.journey', $child) }}">{{ $child->assessments->first()?->consented_at ? 'Review' : 'Assess' }}</a>
            </div>
        @empty
            <p>Add a child to start an assessment and receive recommendations.</p>
        @endforelse
    </section>
    <section class="card">
        <h2>Priority actions</h2>
        @foreach ([
            ['Assessments to complete', $children->filter(fn ($child) => ! $child->assessments->first()?->consented_at)->count(), 'assessments'],
            ['Provider requests awaiting a response', $connections->where('status', 'Requested')->count(), 'bookings'],
            ['Masterclass orders awaiting verification', $orders->where('status', 'pending')->count(), 'payments'],
        ] as [$label, $count, $target])
            <div class="line"><span>{{ $count }} · {{ $label }}</span><a href="{{ route('development.workspace', $target) }}">Review →</a></div>
        @endforeach
    </section>
    <section class="card">
        <h2>Development journeys</h2>
        @forelse ($connections->take(4) as $record)
            <div class="line"><div><strong>{{ $record->child->name }}</strong><p>{{ $record->provider->service }}</p></div><span class="tag">{{ $record->status }}</span></div>
        @empty
            <p>Complete an assessment to explore programs for your child.</p>
        @endforelse
        <a class="btn" href="{{ route('development.workspace', 'programs') }}">View programs</a>
    </section>
    <section class="card">
        <h2>Upcoming activities</h2>
        @forelse ($upcoming->take(4) as $appointment)
            <div class="line"><strong>{{ $appointment->title }}</strong><span>{{ $appointment->starts_at->timezone('Africa/Nairobi')->format('j M, H:i') }} EAT</span></div>
        @empty
            <p>No upcoming sessions scheduled.</p>
        @endforelse
        <a class="btn" href="{{ route('development.workspace', 'bookings') }}">View bookings</a>
    </section>
    <section class="card">
        <h2>Subscription &amp; payments</h2>
        <p>Review plan options, provider invoices and masterclass orders.</p>
        <a class="btn" href="{{ route('development.workspace', 'subscription') }}">Subscription</a>
        <a class="btn" href="{{ route('development.workspace', 'payments') }}">Transactions</a>
    </section>
    <section class="card">
        <h2>Referrals &amp; rewards</h2>
        <p>Share the public program catalogue with another parent.</p>
        <a class="btn" href="{{ route('development.workspace', 'referrals') }}">Invite a parent</a>
    </section>
</div>
<section class="card">
    <h2>Notifications &amp; support</h2>
    <a class="btn" href="{{ route('development.workspace', 'notifications') }}">Notifications</a>
    <a class="btn" href="{{ route('development.workspace', 'support') }}">Help &amp; Support</a>
    <a class="btn" href="{{ route('development.demo') }}">Try the interactive demo</a>
</section>
