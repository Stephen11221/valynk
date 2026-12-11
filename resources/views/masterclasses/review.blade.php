@extends('masterclasses.layout')
@section('title', 'Review Your Booking')
@section('content')
<main class="mc-shell">
    @include('masterclasses.header', [
        'backUrl' => $booking->status === 'draft' ? route('masterclasses.details', ['class' => $class, 'plan' => $plan, 'draft' => $booking->id]) : route('masterclasses.status', $booking),
        'backLabel' => $booking->status === 'draft' ? 'Back to Details' : 'Back to Booking',
        'step' => 3,
    ])
    <div class="mc-body">
        <div class="mc-heading"><h1>{{ $plan === 'group' ? 'Review, Confirm & Pay' : 'Confirm Your Booking & Pay' }}</h1><p>Review your details and choose a payment method.</p></div>
        @include('masterclasses.feedback')
        <form method="post" action="{{ route('masterclasses.place', $booking) }}" class="mc-checkout">
            @csrf
            <div class="mc-stack">
                <section class="mc-card mc-review-hero">
                    <img src="{{ asset($plan === 'group' ? 'images/institutions-hero.webp' : $event['image']) }}" alt="">
                    <div>
                        <h2>{{ $plans[$plan]['name'] }}</h2>
                        @if ($plan === 'group')
                            <p>{{ $booking->details['organisation'] }} · {{ $booking->details['organisation_type'] }}</p>
                            <p>{{ $booking->details['organisation_email'] }}</p>
                        @else
                            <h3>{{ $event['title'] }}</h3>
                            @include('masterclasses.event-time')
                        @endif
                    </div>
                </section>
                <section class="mc-card">
                    <h2>{{ $plan === 'group' ? 'Account Administrator' : 'Your Details' }}</h2>
                    <dl class="mc-summary">
                        @foreach (['name' => 'Full name', 'designation' => 'Designation', 'email' => 'Email', 'phone' => 'Mobile'] as $key => $label)
                            @if (isset($booking->details[$key]))<div><dt>{{ $label }}</dt><dd>{{ $booking->details[$key] }}</dd></div>@endif
                        @endforeach
                    </dl>
                </section>
                <fieldset class="mc-card">
                    <legend><i class="fa-regular fa-credit-card" aria-hidden="true"></i> Choose Your Payment Method</legend>
                    <div class="mc-grid mc-three">
                        @foreach ($methods as $key => $method)
                            <label class="mc-radio">
                                <input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method', $booking->payment_method ?? 'mpesa') === $key) required>
                                <i class="fa-solid fa-{{ match ($key) {'mpesa' => 'mobile-screen', 'card' => 'credit-card', 'bank' => 'building-columns'} }}" aria-hidden="true"></i> {{ $method }}
                            </label>
                        @endforeach
                    </div>
                    <p>VALYNK will provide payment instructions and activate your booking after verifying the payment.</p>
                </fieldset>
            </div>
            <aside class="mc-stack">
                <section class="mc-card mc-tint">
                    <h2>{{ $plan === 'group' ? 'Investment Summary' : 'Booking Summary' }}</h2>
                    @include('masterclasses.summary')
                </section>
                <button class="mc-button" type="submit">Save booking &amp; continue <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                <button class="mc-button mc-outline" type="submit" name="destination" value="dashboard">Pay Later &amp; Go to Dashboard</button>
            </aside>
        </form>
    </div>
</main>
@endsection
