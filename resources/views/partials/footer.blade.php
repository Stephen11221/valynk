@php
    $navigation = $sharedCopy['navigation'];
    $footer = $sharedCopy['footer'];
@endphp

<footer class="public-footer" id="site-footer">
    <div class="shell">
        <div class="footer-grid">
            <div>
                <a class="brand footer-brand" href="{{ route('home') }}" aria-label="VALYNK home">
                    <img src="{{ asset(request()->routeIs('home', 'about', 'how-it-works', 'families', 'providers', 'institutions', 'pricing', 'contact') ? $navigation['marketing_logo_path'] : $navigation['standard_logo_path']) }}" alt="VALYNK" class="brand-logo footer-logo">
                </a>
                <p class="footer-copy">{{ $footer['description'] }}</p>
            </div>

            <div class="footer-column">
                <h3>{{ $footer['platform'] }}</h3>
                <a href="{{ route('get-connected') }}">{{ $footer['find_the_right_provider'] }}</a>
                <a href="{{ route('how-it-works') }}">{{ $footer['how_it_works'] }}</a>
                <a href="{{ route('solutions') }}">{{ $footer['solutions'] }}</a>
                <a href="{{ route('development.sample') }}">{{ $footer['match_evidence_report'] }}</a>
            </div>

            <div class="footer-column">
                <h3>{{ $footer['for_families'] }}</h3>
                <a href="{{ route('families') }}">{{ $footer['for_families_overview'] }}</a>
                <a href="{{ route('development.landing') }}">{{ $footer['child_development_journey'] }}</a>
                <a href="{{ route('families') }}#family-solutions">{{ $footer['all_family_solutions'] }}</a>
            </div>

            <div class="footer-column">
                <h3>{{ $footer['for_providers'] }}</h3>
                <a href="{{ route('providers') }}">{{ $footer['for_providers_overview'] }}</a>
                <a href="{{ route('providers') }}#provider-benefits">{{ $footer['provider_benefits'] }}</a>
                <a href="{{ route('register', ['account_type' => 'Provider']) }}">{{ $footer['apply_as_a_provider'] }}</a>
            </div>

            <div class="footer-column">
                <h3>{{ $footer['for_institutions'] }}</h3>
                <a href="{{ route('institutions') }}">{{ $footer['for_institutions_overview'] }}</a>
                <a href="{{ route('institutions') }}#institution-benefits">{{ $footer['institutional_benefits'] }}</a>
                <a href="{{ route('contact', ['subject' => 'Partnerships']) }}#message-form">{{ $footer['partnership_enquiry'] }}</a>
            </div>

            <div class="footer-column">
                <h3>{{ $footer['company'] }}</h3>
                <a href="{{ route('about') }}">{{ $footer['about_valynk'] }}</a>
                <a href="{{ route('pricing') }}">{{ $footer['pricing'] }}</a>
                <a href="{{ route('contact') }}">{{ $footer['contact_us'] }}</a>
            </div>

            <div class="footer-column">
                <h3>{{ $footer['help_resources'] }}</h3>
                <a href="{{ route('contact', ['subject' => 'General Enquiries']) }}#message-form">{{ $footer['help_centre'] }}</a>
                <a href="{{ route('contact', ['subject' => 'Media & Press']) }}#message-form">{{ $footer['media_press'] }}</a>
                <a href="{{ route('contact', ['subject' => 'Privacy enquiry']) }}#message-form">{{ $footer['privacy_enquiries'] }}</a>
            </div>

            <div class="footer-column">
                <h3>{{ $footer['stay_connected'] }}</h3>
                <p class="footer-copy">{{ $footer['stay_connected_description'] }}</p>
                <a class="footer-updates" href="{{ route('contact', ['subject' => 'Newsletter subscription request']) }}#message-form">{{ $footer['request_updates'] }} <span aria-hidden="true">→</span></a>
            </div>
        </div>

        <div class="copyright">
            <span>© {{ now()->year }} {{ $footer['valynk_all_rights_reserved'] }}</span>
            <span>{{ $footer['english'] }}</span>
        </div>
    </div>
</footer>
