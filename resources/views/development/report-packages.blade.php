@extends(auth()->user()?->can('use-family-workspace') ? 'development.workspace.flow' : 'layouts.account')
@section('title', isset($package) ? 'Subscription Review & Payment' : 'Development Report Packages')
@section('body-class', 'development-flow')
@push('styles')
    @include('development.partials.flow-styles')
@endpush
@section('content')
<div class="development-screen">
    <nav class="development-breadcrumb" aria-label="Breadcrumb"><a href="{{ (auth()->user()?->can('use-family-workspace') ? route('development.workspace', 'children') : route('development.home')) }}">My Children</a><a href="{{ route('development.report', $assessment) }}">Development Report</a><span>{{ isset($package) ? 'Payment Review' : 'Report Packages' }}</span></nav>
    <h1>{{ isset($package) ? 'Subscription Review & Payment' : 'Development Report Packages' }}</h1>
    <p>Preview access options for {{ $assessment->child->name }}’s development report.</p>
    <div class="development-notice" role="status"><strong>Payment preview</strong><p>Payments and subscriptions are currently unavailable. No charge or activation will occur.</p></div>
    @isset($package)
        <div class="development-pair">
            <section class="development-card">
                <h2>Selected Package</h2>
                <div class="development-profile"><div>@include('development.partials.profile-summary', ['child' => $assessment->child])</div></div>
                <dl class="development-details">
                    <div><dt>Package</dt><dd>{{ $package['name'] }}</dd></div>
                    <div><dt>Child profiles</dt><dd>{{ $package['profiles'] }}</dd></div>
                    <div><dt>Access period</dt><dd>12 months</dd></div>
                    <div class="development-warm"><dt>Preview total</dt><dd>KSh {{ number_format($package['fee']) }}</dd></div>
                </dl>
            </section>
            <section class="development-card">
                <h2>Payment Method Preview</h2>
                <nav class="development-actions" aria-label="Payment methods">
                    @foreach (['M-PESA', 'Card', 'Bank transfer'] as $value)
                        <a class="development-action secondary" @if($method === $value) aria-current="true" @endif href="{{ route('development.checkout', ['assessment' => $assessment->id, 'plan' => $plan, 'method' => $value]) }}">{{ $value }}</a>
                    @endforeach
                </nav>
                <p>You selected {{ $method }}. You can contact VALYNK to ask about availability.</p>
                <a href="{{ route('contact') }}">Contact VALYNK →</a>
            </section>
        </div>
        <div class="development-actions">
            <a class="development-action secondary" href="{{ route('development.plans', ['assessment' => $assessment->id, 'plan' => $plan, 'method' => $method]) }}">Change Package</a>
            <a class="development-action" href="{{ route('development.report', $assessment) }}">Back to Development Report</a>
        </div>
    @else
        <form method="GET" action="{{ route('development.checkout') }}">
            <input type="hidden" name="assessment" value="{{ $assessment->id }}">
            <input type="hidden" name="method" value="{{ request('method', 'M-PESA') }}">
            <fieldset>
                <legend>Choose a package to review</legend>
                <div class="development-package-grid">
                    @foreach (config('development.development_packages') as $key => $option)
                        <label class="development-card development-package">
                            <span><input type="radio" name="plan" value="{{ $key }}" required @checked(request('plan', 'child-access') === $key)>{{ $option['name'] }}</span>
                            <strong>KSh {{ number_format($option['fee']) }}</strong>
                            <span>{{ $option['profiles'] }} {{ Str::plural('child profile', $option['profiles']) }} · 12 months</span>
                        </label>
                    @endforeach
                    <section class="development-card development-tint"><h2>Group Impact Access</h2><p>For schools, organisations and parent groups.</p><a href="{{ route('contact') }}">Request a Group Plan →</a></section>
                </div>
            </fieldset>
            <div class="development-actions"><a class="development-action secondary" href="{{ route('development.report.plan', $assessment) }}">View Starter Plan</a><button class="development-action" type="submit">Review &amp; Select Payment Method →</button></div>
        </form>
    @endisset
</div>
@endsection
