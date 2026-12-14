<link rel="stylesheet" href="{{ asset('css/site-footer.css') }}?v={{ filemtime(public_path('css/site-footer.css')) }}">
<footer class="valynk-footer" id="site-footer">
    <div class="valynk-footer-inner">
        <div class="valynk-footer-grid">
            <div>
                <a class="valynk-footer-brand" href="{{ route('home') }}" aria-label="VALYNK home">
                    <x-valynk-logo />
                </a>
                <p class="valynk-footer-copy">{{ $footer['description'] }}</p>
            </div>

            <div class="valynk-footer-column">
                <h3>{{ $footer['platform'] }}</h3>
                <a href="{{ route('get-connected') }}">{{ $footer['find_the_right_provider'] }}</a>
                <a href="{{ route('development.landing') }}#solutions">{{ $footer['child_development_journey'] }}</a>
                <a href="{{ route('development.sample') }}">{{ $footer['match_evidence_report'] }}</a>
                @if (auth()->user()?->account_type === 'Family')
                    <a href="{{ route('account.family.documents') }}">Family Resources</a>
                @endif
            </div>

            <div class="valynk-footer-column">
                <h3>{{ $footer['for_providers'] }}</h3>
                <a href="{{ route('providers') }}">{{ $footer['for_providers_overview'] }}</a>
                <a href="{{ route('providers') }}#provider-benefits">{{ $footer['provider_benefits'] }}</a>
                <a href="{{ route('register', ['account_type' => 'Provider']) }}">{{ $footer['apply_as_a_provider'] }}</a>
                @if (auth()->user()?->can('manage-provider'))
                    <a href="{{ route('account.provider.section', 'messages') }}">Provider Support</a>
                @endif
            </div>

            <div class="valynk-footer-column">
                <h3>{{ $footer['for_schools'] }}</h3>
                <a href="{{ route('schools') }}">{{ $footer['schools_overview'] }}</a>
                <a href="{{ route('schools') }}#programmes">{{ $footer['school_programmes'] }}</a>
                <a href="{{ route('contact', ['subject' => 'Partnerships']) }}#message-form">{{ $footer['partnership_enquiry'] }}</a>
            </div>

            <div class="valynk-footer-column">
                <h3>{{ $footer['company'] }}</h3>
                <a href="{{ route('about') }}">{{ $footer['about_valynk'] }}</a>
                <a href="{{ route('contact') }}">{{ $footer['contact_us'] }}</a>
            </div>

            <div class="valynk-footer-column">
                <h3>{{ $footer['help_resources'] }}</h3>
                <a href="{{ route('contact', ['subject' => 'General Enquiries']) }}#message-form">{{ $footer['help_centre'] }}</a>
                <a href="{{ route('contact', ['subject' => 'Media & Press']) }}#message-form">{{ $footer['media_press'] }}</a>
                <a href="{{ route('contact', ['subject' => 'Privacy enquiry']) }}#message-form">{{ $footer['privacy_enquiries'] }}</a>
            </div>

            <div class="valynk-footer-column">
                <h3>{{ $footer['stay_connected'] }}</h3>
                <p class="valynk-footer-copy">{{ $footer['stay_connected_description'] }}</p>
                <a class="valynk-footer-updates" href="{{ route('contact', ['subject' => 'Newsletter subscription request']) }}#message-form">{{ $footer['request_updates'] }} <span aria-hidden="true">→</span></a>
            </div>
        </div>

        <div class="valynk-footer-bottom">
            <span>© {{ now()->year }} {{ $footer['valynk_all_rights_reserved'] }}</span>
            <span>{{ $footer['english'] }}</span>
        </div>
    </div>
</footer>
