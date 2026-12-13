@extends('masterclasses.layout')
@section('title', 'Masterclass Booking Options')
@section('content')
@php($growthSavings = $plans['single']['price'] * $plans['growth']['credits'] - $plans['growth']['price'])
<main class="mc-shell">
    @include('masterclasses.header', ['backUrl' => route('masterclasses.index'), 'backLabel' => 'Back to Masterclasses', 'step' => 1])
    <section class="mc-hero mc-package-hero">
        <img src="{{ asset($event['image']) }}" alt="" fetchpriority="high">
        <div><p class="mc-kicker">Masterclass</p><h1>{{ $event['title'] }}</h1><p>{{ $event['description'] }}</p>@include('masterclasses.event-time')</div>
    </section>
    <div class="mc-body">
        <div class="mc-heading"><h2>Choose Your Access Option</h2></div>
        <div class="mc-package-grid">
            <aside class="mc-card mc-tint">
                <h3>What You’ll Gain</h3>
                <ul class="mc-checks">@foreach ($event['outcomes'] as $outcome)<li>{{ $outcome }}</li>@endforeach</ul>
            </aside>
            @foreach ($plans as $key => $package)
                <article class="mc-card mc-option {{ $key }}">
                    <i class="fa-solid fa-{{ $package['icon'] }} mc-option-icon" aria-hidden="true"></i>
                    <h3>{{ $package['name'] }}</h3>
                    <p class="mc-price">{{ $key === 'group' ? 'KSh '.number_format($package['price']).' per credit' : 'KSh '.number_format($package['price']) }}</p>
                    <p>{{ $package['description'] }}</p>
                    <ul class="mc-checks">
                        @foreach (match ($key) {
                            'single' => ['Attend live or watch later', 'Gift one person free', 'Ask questions from your account'],
                            'growth' => [$growthSavings > 0 ? 'Save KSh '.number_format($growthSavings).' on six sessions' : 'Use credits across six sessions', 'Gift one person per masterclass', 'Credits valid for 12 months'],
                            'group' => [$discount > 0 ? $discount.'% group discount' : 'Sponsor employees, parents or members', 'Flexible allocations of 6, 12 or 24 credits', 'Track access and credit use'],
                        } as $benefit)
                            <li>{{ $benefit }}</li>
                        @endforeach
                    </ul>
                    <a class="mc-button {{ $key === 'growth' ? 'mc-teal' : ($key === 'group' ? 'mc-purple' : '') }}" href="{{ route('masterclasses.details', [$class, $key]) }}">
                        {{ match ($key) {'single' => 'Book Single', 'growth' => 'Get Growth Pass', 'group' => 'Register Organisation'} }}
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</main>
@endsection
