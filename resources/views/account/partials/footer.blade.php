<footer class="account-footer">
    <div class="account-footer-grid">
        <div class="account-footer-brand"><a href="{{ route('home') }}"><img src="{{ asset($footerLogo ?? 'logo/logo.jpeg') }}" alt="VALYNK home"></a><p>Connecting people and organisations with the right support for better outcomes.</p></div>
        <div><h2>Platform</h2><a href="{{ route('solutions') }}">Explore solutions</a><a href="{{ route('how-it-works') }}">How it works</a><a href="{{ route('pricing') }}">Pricing</a></div>
        <div><h2>For Families</h2><a href="{{ route('families') }}">Find Support</a><a href="{{ route('development.home') }}">Child Development Journey</a><a href="{{ route('solutions') }}">All Family Solutions</a>@if(auth()->user()?->account_type === 'Family')<a href="{{ route('account.family.documents') }}">Family Resources</a>@endif</div>
        <div><h2>For Providers</h2><a href="{{ route('providers') }}">Provider Overview</a><a href="{{ route('register') }}">Apply as a Provider</a>@if ($showProviderSupport ?? false)<a href="{{ route('account.provider.section', 'messages') }}">Provider Support</a>@else<a href="{{ route('contact') }}">Provider Resources</a>@endif</div>
        <div><h2>For Institutions</h2><a href="{{ route('institutions') }}">Institution Overview</a><a href="{{ route('contact') }}">Partnerships Enquiry</a><a href="{{ route('contact') }}">Resources</a></div>
        <div><h2>Company</h2><a href="{{ route('about') }}">About VALYNK</a><a href="{{ route('contact') }}">Contact us</a></div>
        <div><h2>Resources</h2><a href="{{ route('how-it-works') }}">Guides &amp; Insights</a><a href="{{ route('contact') }}">FAQs &amp; Help Centre</a></div>
        <div><h2>Legal &amp; Trust</h2><a href="{{ route('contact') }}">Privacy &amp; Security</a><a href="{{ route('contact') }}">Terms &amp; Accessibility</a></div>
    </div>
    <div class="account-footer-bottom">© {{ date('Y') }} VALYNK. All rights reserved.<span>The link that delivers.</span></div>
</footer>
