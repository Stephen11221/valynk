<footer class="public-footer" id="site-footer">
    <div class="shell">
        <div class="footer-grid">
            <div>
                <a class="brand footer-brand" href="{{ route('home') }}" aria-label="VALYNK home">
                    <img src="{{ asset(request()->routeIs('home', 'about', 'how-it-works', 'families', 'providers', 'institutions', 'pricing', 'contact') ? 'images/valynk-marketing-logo.webp' : 'logo/logo.jpeg') }}" alt="VALYNK" class="brand-logo footer-logo">
                </a>
                <p class="footer-copy">Evidence-backed matching that connects people and organisations with the right Providers for better outcomes.</p>
            </div>

            <div class="footer-column">
                <h3>Platform</h3>
                <a href="{{ route('get-connected') }}">Find the Right Provider</a>
                <a href="{{ route('how-it-works') }}">How It Works</a>
                <a href="{{ route('solutions') }}">Solutions</a>
                <a href="{{ route('development.sample') }}">Match Evidence Report</a>
            </div>

            <div class="footer-column">
                <h3>For Families</h3>
                <a href="{{ route('families') }}">For Families Overview</a>
                <a href="{{ route('development.landing') }}">Child Development Journey</a>
                <a href="{{ route('families') }}#family-solutions">All Family Solutions</a>
            </div>

            <div class="footer-column">
                <h3>For Providers</h3>
                <a href="{{ route('providers') }}">For Providers Overview</a>
                <a href="{{ route('providers') }}#provider-benefits">Provider Benefits</a>
                <a href="{{ route('register', ['account_type' => 'Provider']) }}">Apply as a Provider</a>
            </div>

            <div class="footer-column">
                <h3>For Institutions</h3>
                <a href="{{ route('institutions') }}">For Institutions Overview</a>
                <a href="{{ route('institutions') }}#institution-benefits">Institutional Benefits</a>
                <a href="{{ route('contact', ['subject' => 'Partnerships']) }}#message-form">Partnership Enquiry</a>
            </div>

            <div class="footer-column">
                <h3>Company</h3>
                <a href="{{ route('about') }}">About VALYNK</a>
                <a href="{{ route('pricing') }}">Pricing</a>
                <a href="{{ route('contact') }}">Contact Us</a>
            </div>

            <div class="footer-column">
                <h3>Help &amp; Resources</h3>
                <a href="{{ route('contact', ['subject' => 'General Enquiries']) }}#message-form">Help Centre</a>
                <a href="{{ route('contact', ['subject' => 'Media & Press']) }}#message-form">Media &amp; Press</a>
                <a href="{{ route('contact', ['subject' => 'Privacy enquiry']) }}#message-form">Privacy Enquiries</a>
            </div>

            <div class="footer-column">
                <h3>Stay Connected</h3>
                <p class="footer-copy">Ask to receive VALYNK updates.</p>
                <a class="footer-updates" href="{{ route('contact', ['subject' => 'Newsletter subscription request']) }}#message-form">Request Updates <span aria-hidden="true">→</span></a>
            </div>
        </div>

        <div class="copyright">
            <span>© {{ now()->year }} VALYNK. All rights reserved.</span>
            <span>English</span>
        </div>
    </div>
</footer>
