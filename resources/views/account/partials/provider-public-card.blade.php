@php
    $business = $profile?->business ?? [];
    $services = $profile?->services ?? [];
@endphp
<section class="{{ $cardClass ?? 'provider-panel' }}">
    @if (!empty($business['logo']))
        <img src="{{ Storage::disk('public')->url($business['logo']) }}" class="provider-gallery-thumb" width="80" height="80" alt="Business logo">
    @endif
    <h2>{{ $business['name'] ?? $providerUser->name }}</h2>
    <p>{{ $profile?->category ?: 'Category to be confirmed' }} · {{ $providerUser->location ?: 'Location to be confirmed' }}</p>
    @if (!empty($business['description']))<p class="provider-copy-block">{{ $business['description'] }}</p>@endif
    @if (!empty($business['website']))<a href="{{ $business['website'] }}" rel="nofollow noopener">Business website</a>@endif
    <h3>Services &amp; pricing</h3>
    @if ($profile?->service)
        <ul class="provider-bullets">
            <li>{{ $profile->service }} · {{ isset($services['price_cents']) ? \App\Services\ProviderPortalMetrics::money($services['price_cents']).' per session' : 'Ask for pricing' }}</li>
            @foreach ($services['offerings'] ?? [] as $offering)
                <li>{{ $offering['title'] }} · {{ isset($offering['price_cents']) ? \App\Services\ProviderPortalMetrics::money($offering['price_cents']).' per session' : 'Ask for pricing' }}</li>
            @endforeach
        </ul>
    @else
        <p>Services have not been added.</p>
    @endif
    @foreach (['experience' => 'Experience', 'team' => 'Team', 'locations' => 'Coverage areas', 'delivery_mode' => 'Delivery mode'] as $key => $label)
        @if (!empty($business[$key]))<h3>{{ $label }}</h3><p class="provider-copy-block">{{ $business[$key] }}</p>@endif
    @endforeach
    @if ($business['show_gallery'] ?? true)
        <div class="provider-gallery">@foreach ($business['gallery'] ?? [] as $photo)<img src="{{ Storage::disk('public')->url($photo['path']) }}" alt="{{ $photo['caption'] }}" width="120" height="90" loading="lazy">@endforeach</div>
    @endif
</section>
