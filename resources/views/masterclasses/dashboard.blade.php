@extends('masterclasses.layout', ['dashboardLayout' => true])
@section('title', $organisation ? 'Organisation Dashboard' : 'Family Growth Dashboard')
@section('content')
<header class="mc-dashboard-header">
    <a href="{{ route('home') }}" aria-label="VALYNK home"><x-valynk-logo class="mc-logo" /></a>
    <strong>{{ $organisation ? 'Organisation Dashboard' : 'Family Growth Dashboard' }}</strong>
    <div class="mc-account-name"><span>{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><a href="{{ route('account.profile.edit') }}">{{ auth()->user()->name }}</a></div>
</header>
<div class="mc-dashboard">
    <aside class="mc-sidebar">
        <nav aria-label="Masterclass dashboard">
            <a href="{{ route('masterclasses.dashboard', ['view' => $organisation ? 'organisation' : 'family']) }}" aria-current="page"><i class="fa-solid fa-house" aria-hidden="true"></i> Dashboard</a>
            @if ($organisation)
                <a href="#sponsorship"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> My Sponsorship</a>
                @if ($group?->isActive())<a href="#beneficiaries"><i class="fa-solid fa-users" aria-hidden="true"></i> Beneficiaries</a>@endif
                <a href="#impact"><i class="fa-solid fa-chart-column" aria-hidden="true"></i> Reports &amp; Impact</a>
            @else
                <a href="#my-masterclasses"><i class="fa-solid fa-circle-play" aria-hidden="true"></i> My Masterclasses</a>
                <a href="#children"><i class="fa-solid fa-users" aria-hidden="true"></i> My Children &amp; Programmes</a>
                <a href="#credits"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> My Credits &amp; Gifted Access</a>
            @endif
            <a href="#bookings"><i class="fa-regular fa-credit-card" aria-hidden="true"></i> Payments &amp; Invoices</a>
            <a href="{{ route('account.chat.index') }}"><i class="fa-regular fa-comments" aria-hidden="true"></i> Help &amp; Support</a>
            <a href="{{ route('dashboard') }}"><i class="fa-regular fa-user" aria-hidden="true"></i> VALYNK Account</a>
        </nav>
        <a class="mc-button mc-outline" href="{{ route('masterclasses.dashboard', ['view' => $organisation ? 'family' : 'organisation']) }}">{{ $organisation ? 'Family Growth' : 'Organisation Dashboard' }}</a>
    </aside>
    <main class="mc-dashboard-content">
        @include('masterclasses.feedback')
        <section class="mc-hero">
            <div>
                <h1>Welcome, <em>{{ $organisation ? ($group?->details['organisation'] ?? auth()->user()->name) : auth()->user()->name }}!</em></h1>
                <p>{{ $organisation ? 'Manage your sponsorship and follow beneficiary participation.' : 'Learn, grow and manage your family’s development journey with VALYNK.' }}</p>
            </div>
            <img src="{{ asset($organisation ? 'images/institutions-hero.webp' : 'images/families-hero.webp') }}" alt="">
        </section>

        @if ($organisation)
            @include('masterclasses.organisation')
        @else
            <div class="mc-feature-strip">
                <a href="{{ route('masterclasses.index') }}"><i class="fa-solid fa-circle-play" aria-hidden="true"></i> Explore Masterclasses</a>
                <a href="#credits"><i class="fa-solid fa-gift" aria-hidden="true"></i> Manage Gifted Access</a>
                <a href="{{ route('account.chat.index') }}"><i class="fa-regular fa-comments" aria-hidden="true"></i> Ask for Support</a>
                <a href="{{ route('development.landing') }}"><i class="fa-solid fa-seedling" aria-hidden="true"></i> Explore Programmes</a>
            </div>
            <div class="mc-grid mc-two">
                <section class="mc-card" id="my-masterclasses">
                    <h2>My Masterclasses</h2>
                    @forelse ($passes as $pass)
                        @php
                            $participantAccesses = $accesses->get($pass->id, collect());
                            $remaining = $pass->creditsForParticipant() - $participantAccesses->count();
                            $availableSessions = $pass->plan === 'single' ? array_intersect_key($sessions, [$pass->session_key => true]) : $sessions;
                        @endphp
                        @foreach ($availableSessions as $key => $event)
                            @php($unlocked = $participantAccesses->contains('session_key', $key))
                            <article class="mc-session-row">
                                <img src="{{ asset($event['image']) }}" alt="" loading="lazy">
                                <div><h3>{{ $event['title'] }}</h3><p>{{ $plans[$pass->plan]['name'] }} · {{ $unlocked ? 'Unlocked' : 'One credit to unlock' }}</p>@include('masterclasses.event-time')</div>
                                <div class="mc-actions">
                                    @foreach (['live' => 'Join Live', 'recording' => 'Watch Recording'] as $mode => $label)
                                        @if ($event[$mode.'_available'] && ($unlocked || $remaining > 0))
                                            <form method="post" action="{{ route('masterclasses.access', [$pass, $key, $mode]) }}">@csrf<button type="submit" class="mc-button">{{ $label }}</button></form>
                                        @endif
                                    @endforeach
                                    @if ($event['start']->isFuture())<a class="mc-button mc-outline" href="{{ route('masterclasses.calendar', $key) }}">Add to Calendar</a>@endif
                                    @if ($unlocked && $pass->plan !== 'group' && filled($pass->details['guest_email'] ?? null))
                                        @php($giftLink = URL::temporarySignedRoute('masterclasses.gift', $pass->expires_at, ['booking' => $pass, 'class' => $key, 'version' => $pass->details['guest_version'] ?? 'initial']))
                                        <a class="mc-button mc-outline" href="mailto:{{ rawurlencode($pass->details['guest_email']) }}?subject={{ rawurlencode($event['title'].' · VALYNK Gifted Access') }}&amp;body={{ rawurlencode($giftLink) }}">Email Guest Invite</a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    @empty
                        <p>After your booking is activated, its masterclasses will appear here.</p><a class="mc-button" href="{{ route('masterclasses.index') }}">Explore Masterclasses</a>
                    @endforelse
                </section>
                <section class="mc-card mc-tint" id="children">
                    <div class="mc-panel-heading"><h2>My Children &amp; Programmes</h2><a class="mc-button mc-outline" href="{{ route('development.child') }}">Add Child</a></div>
                    @forelse ($children as $child)
                        <article class="mc-child">
                            <span aria-hidden="true">{{ mb_strtoupper(mb_substr($child->name, 0, 1)) }}</span>
                            <div><h3>{{ $child->name }}</h3><p>{{ $child->age }} years @if ($child->grade) · {{ $child->grade }} @endif</p></div>
                            <a href="{{ route('development.journey', $child) }}">View development journey</a>
                        </article>
                    @empty
                        <p>Add a child to connect their development journey to your family dashboard.</p>
                    @endforelse
                </section>
            </div>
            <section class="mc-card" id="credits">
                <h2>My Credits &amp; Gifted Access</h2>
                @forelse ($passes as $pass)
                    <article class="mc-credit-row">
                        <h3>{{ $plans[$pass->plan]['name'] }}</h3>
                        <p><strong>{{ $pass->creditsForParticipant() - $accesses->get($pass->id, collect())->count() }}</strong> available · Valid until {{ $pass->expires_at->timezone('Africa/Nairobi')->format('j M Y') }}</p>
                        @if ($pass->plan !== 'group')
                            <details @if ($errors->any()) open @endif>
                                <summary>{{ filled($pass->details['guest_email'] ?? null) ? 'Update Guest' : 'Add Guest' }}</summary>
                                <form method="post" action="{{ route('masterclasses.guest', $pass) }}" class="mc-stack">
                                    @csrf @method('PATCH')
                                    @include('masterclasses.guest-fields', ['saved' => $pass->details])
                                    <button class="mc-button mc-outline" type="submit">Save Guest Details</button>
                                </form>
                            </details>
                        @endif
                    </article>
                @empty
                    <p>You have no active passes.</p>
                @endforelse
            </section>
        @endif

        <section class="mc-card" id="bookings">
            <h2>Bookings, Payments &amp; Invoices</h2>
            @forelse ($orders->filter(fn ($order) => ($order->plan === 'group') === $organisation) as $order)
                <article class="mc-order-row">
                    <div><h3>{{ $plans[$order->plan]['name'] }}</h3><p>{{ match ($order->status) {'paid' => 'Payment confirmed', 'pending' => 'Awaiting verification', default => 'Awaiting review'} }} · KSh {{ number_format($order->amount) }}</p></div>
                    <a class="mc-button mc-outline" href="{{ route($order->status === 'draft' ? 'masterclasses.review' : 'masterclasses.status', $order) }}">View Booking</a>
                </article>
            @empty
                <p>There are no bookings to display.</p>
            @endforelse
        </section>
    </main>
</div>
@endsection
