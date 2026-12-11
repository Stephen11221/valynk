@extends('masterclasses.layout')
@php
    $paid = $booking->status === 'paid';
    $group = $plan === 'group';
@endphp
@section('title', $paid ? ($group ? 'Payment Successful' : 'Booking Confirmed') : 'Awaiting Payment')
@section('content')
<main class="mc-shell">
    @include('masterclasses.header', ['backUrl' => route('masterclasses.index'), 'backLabel' => 'Back to Masterclasses', 'step' => $paid ? 4 : 3])
    <section class="mc-hero mc-package-hero">
        <img src="{{ asset($group ? 'images/institutions-hero.webp' : 'images/families-hero.webp') }}" alt="">
        <div>
            <p class="mc-kicker">{{ $plans[$plan]['name'] }}</p>
            <h1><i class="fa-solid fa-{{ $paid ? 'circle-check' : 'clock' }}" aria-hidden="true"></i> {{ $paid ? ($group ? 'Payment Successful!' : 'Your Booking is Confirmed!') : 'Booking Saved' }}</h1>
            <p>{{ $booking->isActive() ? 'Your '.$plans[$plan]['name'].' is active and ready to use.' : ($paid ? 'Payment was recorded for this booking.' : 'Your booking is awaiting payment verification.') }}</p>
        </div>
    </section>
    <div class="mc-body">
        <div class="mc-checkout">
            <section class="mc-card">
                <h2>{{ $group ? 'Account & Package Summary' : 'Booking Summary' }}</h2>
                @include('masterclasses.summary')
                <dl class="mc-summary">
                    <div><dt>Booking ID</dt><dd>{{ $booking->id }}</dd></div>
                    <div><dt>Payment method</dt><dd>{{ $methods[$booking->payment_method] }}</dd></div>
                    @if ($paid)
                        <div><dt>Payment reference</dt><dd>{{ $booking->payment_reference }}</dd></div>
                        <div><dt>Valid until</dt><dd>{{ $booking->expires_at->timezone('Africa/Nairobi')->format('j M Y') }}</dd></div>
                    @endif
                </dl>
            </section>
            <div class="mc-stack">
                @if ($group && $booking->isActive())
                    <section class="mc-card mc-success"><h2>Your Sponsorship Is Active</h2><p>Share your registration link with your beneficiaries so they can claim their credits.</p>@include('masterclasses.sponsor-access', ['sponsor' => $booking])</section>
                    <section class="mc-card mc-tint"><h2>Next Steps for Your Team</h2><ol><li>Share the registration link.</li><li>Beneficiaries sign in and claim their credits.</li><li>Track participation on your dashboard.</li></ol></section>
                @elseif ($paid && ! $group)
                    <section class="mc-card mc-tint"><h2>Your Masterclass</h2><h3>{{ $event['title'] }}</h3>@include('masterclasses.event-time')<div class="mc-actions"><a class="mc-button mc-outline" href="{{ route('masterclasses.calendar', $class) }}">Add to Calendar</a></div></section>
                    <section class="mc-card"><h2>What Happens Next?</h2><ul class="mc-checks"><li>Payment verified</li><li>Booking added to your dashboard</li><li>Open your session when it becomes available</li></ul></section>
                @elseif (! $paid)
                    <section class="mc-card mc-tint"><h2>Complete Your Payment</h2><p>Contact VALYNK with the booking ID to get {{ $methods[$booking->payment_method] }} instructions. If you’ve paid, share your transaction reference through the contact form.</p><div class="mc-actions"><a class="mc-button" href="{{ route('contact', ['subject' => 'Masterclass payment '.$booking->id]) }}#message-form">Get Payment Instructions</a><a class="mc-button mc-outline" href="{{ route('masterclasses.review', $booking) }}">Change Payment Method</a></div></section>
                @endif
            </div>
        </div>
        <div class="mc-actions">
            <a class="mc-button" href="{{ route('masterclasses.dashboard', ['view' => $group ? 'organisation' : 'family']) }}">Go to My {{ $group ? 'Organisation' : 'Family Growth' }} Dashboard <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="mc-button mc-outline" href="{{ route('masterclasses.document', [$booking, 'invoice']) }}">{{ $paid ? 'View Invoice' : 'View Pro Forma Invoice' }}</a>
            @if ($paid)<a class="mc-button mc-outline" href="{{ route('masterclasses.document', [$booking, 'receipt']) }}">View Receipt</a>@endif
        </div>
    </div>
</main>
@endsection
