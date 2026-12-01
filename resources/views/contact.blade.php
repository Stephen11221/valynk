<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ data_get($page, 'meta_description', 'Contact VALYNK for support, partnerships, and enquiries.') }}">
    <title>{{ data_get($page, 'title', 'Contact Us | VALYNK') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact-form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}?v={{ filemtime(public_path('css/marketing.css')) }}">
</head>
<body class="marketing-page">
    @include('partials.navbar')

    <main id="top">
        <section class="contact-hero">
            <div>
                <p class="eyebrow">{{ data_get($page, 'content.eyebrow', 'Contact us') }}</p>
                <h1>{!! nl2br(e(data_get($page, 'content.heading', "We're Here to Help.\nLet's Connect."))) !!}</h1>
                <div class="rule"></div>
                <p>{!! nl2br(e(data_get($page, 'content.intro', "Have a question, need support, or want to explore a partnership?\nReach out to us, we'd love to hear from you."))) !!}</p>
            </div>
            <div class="contact-photo" role="img" aria-label="Two people collaborating at a laptop"></div>
        </section>

        <section class="contact-grid">
            <form class="message-form" id="message-form" method="POST" action="{{ route('contact.send') }}">
                @csrf
                <h2>Send Us a Message</h2>

                @if (session('contact_status'))
                    <p class="contact-feedback" role="status">{{ session('contact_status') }}</p>
                @endif

                @if ($errors->any())
                    <ul class="contact-feedback contact-errors" role="alert">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                @php
                    $contactValue = static fn (string $field, mixed $default = ''): string => is_string($value = old($field, $default)) ? $value : '';
                @endphp
                <div class="form-fields">
                    <input name="name" type="text" aria-label="Your name" placeholder="Your Name*" autocomplete="name" value="{{ $contactValue('name') }}" maxlength="120" required>
                    <input name="email" type="email" aria-label="Email address" placeholder="Email Address*" autocomplete="email" value="{{ $contactValue('email') }}" maxlength="254" required>
                    <input name="phone" type="tel" aria-label="Phone number" placeholder="Phone Number" autocomplete="tel" value="{{ $contactValue('phone') }}" maxlength="40">
                    <input name="organisation" type="text" aria-label="Role or organisation" placeholder="Your Role / Organisation" value="{{ $contactValue('organisation') }}" maxlength="150">
                    <input class="full" name="subject" type="text" aria-label="Subject" placeholder="Subject*" value="{{ $contactValue('subject', request()->query('subject')) }}" maxlength="150" required>
                    <textarea class="full" name="message" aria-label="Your message" placeholder="Your Message*" maxlength="5000" required>{{ $contactValue('message') }}</textarea>
                </div>
                <div class="form-actions">
                    <button class="button" type="submit">Send Message <i class="fa-solid fa-arrow-right"></i></button>
                    <small><i class="fa-solid fa-lock"></i> We respect your privacy. Your information is safe with us.</small>
                </div>
            </form>

            <aside class="reach-card">
                <h2>Other Ways to Reach Us</h2>
                <div>
                    <i class="fa-regular fa-envelope"></i>
                    <p><strong>Email</strong><a href="mailto:{{ config('mail.contact_address') }}">{{ config('mail.contact_address') }}</a></p>
                </div>
                <div>
                    <i class="fa-solid fa-phone"></i>
                    <p><strong>Phone</strong><a href="tel:+254700123456">+254 700 123 456</a></p>
                </div>
                <div>
                    <i class="fa-solid fa-location-dot"></i>
                    <p>
                        <strong>Office</strong>VALYNK HQ, 5th Floor, Westpoint Mall<br>
                        Mahiga Mairu Avenue, Westlands<br>
                        Nairobi, Kenya
                    </p>
                </div>
                <div>
                    <i class="fa-regular fa-clock"></i>
                    <p><strong>Business Hours</strong>Monday - Friday: 8:30 AM - 5:30 PM EAT</p>
                </div>
            </aside>

            <aside class="touch-card">
                <h2>Get in Touch About</h2>
                @foreach ([
                    ['envelope', 'General Enquiries', 'Questions about VALYNK'],
                    ['handshake', 'Partnerships', 'Work with us'],
                    ['users', 'Provider Support', 'Join or get help as a Provider'],
                    ['building-columns', 'Institutional Enquiries', 'Solutions for your organisation'],
                    ['camera', 'Media & Press', 'Press, media and interviews'],
                ] as [$icon, $topic, $description])
                    <a href="{{ route('contact', ['subject' => $topic]) }}#message-form">
                        <i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i>
                        <span><strong>{{ $topic }}</strong>{{ $description }}</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </a>
                @endforeach
            </aside>
        </section>

        <section class="contact-assurances">
            <article>
                <i class="fa-solid fa-headset"></i>
                <div>
                    <strong>Quick Response</strong>
                    <p>We aim to respond within 24 business hours.</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>Trusted &amp; Secure</strong>
                    <p>Your information is kept safe and confidential.</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-people-group"></i>
                <div>
                    <strong>Human Support</strong>
                    <p>Real people ready to help you succeed.</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-globe"></i>
                <div>
                    <strong>Global Reach</strong>
                    <p>Local support with a global outlook.</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-award"></i>
                <div>
                    <strong>Impact Focused</strong>
                    <p>We're committed to making a real difference.</p>
                </div>
            </article>
        </section>
    </main>
@include('partials.footer')
@include('partials.authenticated-chat')
</body></html>
