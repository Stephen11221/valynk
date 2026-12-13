@extends('masterclasses.layout')
@section('title', $plans[$plan]['name'].' Registration')
@section('content')
@php
    $package = $plans[$plan];
    $group = $plan === 'group';
    $saved = $draft?->details ?? [];
@endphp
<main class="mc-shell">
    @include('masterclasses.header', ['backUrl' => route('masterclasses.packages', $class), 'backLabel' => 'Back to Packages', 'step' => 2])
    <nav class="mc-plan-tabs" aria-label="Booking packages">
        @foreach ($plans as $key => $option)
            <a href="{{ route('masterclasses.details', [$class, $key]) }}" @if ($key === $plan) aria-current="page" @endif>
                <i class="fa-solid fa-{{ $option['icon'] }}" aria-hidden="true"></i>
                <span><strong>{{ $option['name'] }}</strong><small>{{ $option['description'] }}</small></span>
            </a>
        @endforeach
    </nav>
    <div class="mc-body">
        <div @class(['mc-heading', 'mc-left', 'mc-sponsor-heading' => $group])>
            @if ($group)<img src="{{ asset('images/institutions-hero.webp') }}" alt="">@endif
            <div>
                <h1>{{ $group ? (auth()->check() ? 'Set Up Your Organisation Booking' : 'Create Your Organisation Account') : $package['name'].' Registration' }}</h1>
                <p>{{ $group ? 'Set up your Group Impact Pass and allocate credits to your beneficiaries.' : 'Choose how to attend and invite one person to learn with you.' }}</p>
            </div>
        </div>
        @include('masterclasses.feedback')
        <form action="{{ route('masterclasses.save', ['class' => $class, 'plan' => $plan, 'draft' => $draft?->id]) }}" method="post" class="mc-checkout">
            @csrf
            <div class="mc-stack">
                @if ($group)
                    <fieldset class="mc-card mc-fields">
                        <legend><i class="fa-solid fa-building" aria-hidden="true"></i> Organisation Details</legend>
                        <label>Organisation name<input name="organisation" value="{{ old('organisation', $saved['organisation'] ?? '') }}" autocomplete="organization" required maxlength="150"></label>
                        <label>Organisation type<select name="organisation_type" required><option value="">Select type</option>@foreach (['School', 'Employer', 'Association', 'Other'] as $type)<option @selected(old('organisation_type', $saved['organisation_type'] ?? '') === $type)>{{ $type }}</option>@endforeach</select></label>
                        <label>Organisation email<input type="email" name="organisation_email" value="{{ old('organisation_email', $saved['organisation_email'] ?? '') }}" required></label>
                        <label>Designation<input name="designation" value="{{ old('designation', $saved['designation'] ?? '') }}" autocomplete="organization-title" required maxlength="120"></label>
                    </fieldset>
                @else
                    <fieldset class="mc-card">
                        <legend><i class="fa-regular fa-calendar" aria-hidden="true"></i> Attendance Preference</legend>
                        <div class="mc-grid mc-two">
                            @foreach (['live' => ['tower-broadcast', 'Live Attendance', 'Join live and ask questions.'], 'recording' => ['circle-play', 'Watch Recording', 'Watch after the session.']] as $choice => [$icon, $label, $description])
                                <label class="mc-radio">
                                    <input type="radio" name="attendance" value="{{ $choice }}" @checked(old('attendance', $saved['attendance'] ?? 'live') === $choice) required>
                                    <i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><span><strong>{{ $label }}</strong><small>{{ $description }}</small></span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endif

                <fieldset class="mc-card mc-fields">
                    <legend><i class="fa-regular fa-user" aria-hidden="true"></i> {{ $group ? 'Account Administrator' : 'Your Details' }}</legend>
                    <label>Full name<input name="name" value="{{ old('name', $saved['name'] ?? auth()->user()?->name) }}" autocomplete="name" maxlength="120" required></label>
                    <label>Mobile number<input type="tel" name="phone" value="{{ old('phone', $saved['phone'] ?? auth()->user()?->phone) }}" placeholder="+254 712 345 678" autocomplete="tel" maxlength="25" required></label>
                    @guest
                        <label class="mc-span">Email address<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
                        <label>Create password<input type="password" name="password" autocomplete="new-password" minlength="12" maxlength="72" required><small>Use at least 12 characters.</small></label>
                        <label>Confirm password<input type="password" name="password_confirmation" autocomplete="new-password" minlength="12" maxlength="72" required></label>
                        <p class="mc-span"><a href="{{ route('login') }}">Already registered? Sign in</a> to book with your existing account.</p>
                    @else
                        <p class="mc-span">Booking as {{ auth()->user()->email }}</p>
                    @endguest
                </fieldset>

                @if ($group)
                    <fieldset class="mc-card mc-fields" data-sponsorship data-rate="{{ $plans['group']['price'] }}" data-discount="{{ $discount }}">
                        <legend><i class="fa-solid fa-layer-group" aria-hidden="true"></i> Sponsorship Package</legend>
                        <label>Number of beneficiaries<input type="number" name="beneficiaries" min="1" max="10000" value="{{ old('beneficiaries', $saved['beneficiaries'] ?? 100) }}" required></label>
                        <label>Credits per beneficiary<select name="credits_per_beneficiary">@foreach ([6,12,24] as $count)<option value="{{ $count }}" @selected((int) old('credits_per_beneficiary', $saved['credits_per_beneficiary'] ?? 6) === $count)>{{ $count }} Masterclasses</option>@endforeach</select></label>
                        <label class="mc-span">Additional information (optional)<textarea name="notes" maxlength="1000" rows="2">{{ old('notes', $saved['notes'] ?? '') }}</textarea></label>
                    </fieldset>
                @else
                    <fieldset class="mc-card mc-gold">
                        <legend><i class="fa-solid fa-gift" aria-hidden="true"></i> Your Free Gift Access</legend>
                        <p>Invite a spouse, co-parent or friend. You can add their details later.</p>
                        @include('masterclasses.guest-fields')
                    </fieldset>
                @endif
                <div class="mc-consent">
                    <label><input type="checkbox" name="terms" value="1" required @checked(old('terms', $saved['terms'] ?? false))> I agree to reserve this package and use these details to manage the booking.</label>
                    <label><input type="checkbox" name="updates" value="1" @checked(old('updates', $saved['updates'] ?? false))> Send me relevant learning opportunities and resources.</label>
                </div>
            </div>
            <aside class="mc-stack">
                <section class="mc-card mc-tint">
                    <h2>{{ $group ? 'Investment Summary' : 'Your Booking at a Glance' }}</h2>
                    @if ($group)
                        @php
                            $previewCredits = (int) old('beneficiaries', $saved['beneficiaries'] ?? 100) * (int) old('credits_per_beneficiary', $saved['credits_per_beneficiary'] ?? 6);
                            $previewStandard = $previewCredits * $plans['group']['price'];
                        @endphp
                        <dl class="mc-summary">
                            <div><dt>Total credits</dt><dd data-summary="credits">{{ number_format($previewCredits) }}</dd></div>
                            <div><dt>Standard rate per credit</dt><dd>KSh {{ number_format($plans['group']['price']) }}</dd></div>
                            <div><dt>Standard investment</dt><dd data-summary="standard">KSh {{ number_format($previewStandard) }}</dd></div>
                            <div><dt>Volume discount ({{ $discount }}%)</dt><dd data-summary="savings">KSh {{ number_format(intdiv($previewStandard * $discount, 100)) }}</dd></div>
                            <div class="mc-total"><dt>Total to pay</dt><dd data-summary="total" aria-live="polite">KSh {{ number_format($previewStandard - intdiv($previewStandard * $discount, 100)) }}</dd></div>
                        </dl>
                    @else
                        <img class="mc-card-photo" src="{{ asset($event['image']) }}" alt="">
                        <h3>{{ $event['title'] }}</h3>
                        @include('masterclasses.event-time')
                        <dl class="mc-summary">
                            <div><dt>Masterclass credits</dt><dd>{{ $package['credits'] }}</dd></div>
                            <div><dt>Gift access</dt><dd>One guest per masterclass</dd></div>
                            <div class="mc-total"><dt>Total to pay</dt><dd>KSh {{ number_format($package['price']) }}</dd></div>
                        </dl>
                    @endif
                </section>
                <section class="mc-card {{ $group ? 'mc-gold' : '' }}">
                    <h2>{{ $group ? 'What’s Included' : 'What You’ll Gain' }}</h2>
                    <ul class="mc-checks">
                        @foreach ($group ? ['Unique sponsorship access code', 'Individual beneficiary registration', 'Live sessions and recordings', 'Reporting on participation and credit use'] : $event['outcomes'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </section>
                <button class="mc-button" type="submit">Next: Review &amp; Pay <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </aside>
        </form>
    </div>
</main>
@endsection
