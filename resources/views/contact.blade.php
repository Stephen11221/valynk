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
            <div class="contact-photo" role="img" aria-label="{{ $copy['hero']['image_description'] }}" style="--page-image: url('{{ asset($copy['hero']['image_path']) }}')"></div>
        </section>

        <section class="contact-grid">
            <form class="message-form" id="message-form" method="POST" action="{{ route('contact.send') }}">
                @csrf
                <h2>{{ $copy['message_form']['send_us_a_message'] }}</h2>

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
                    <button class="button" type="submit">{{ $copy['message_form']['send_message'] }} <i class="fa-solid fa-arrow-right"></i></button>
                    <small><i class="fa-solid fa-lock"></i> {{ $copy['message_form']['we_respect_your_privacy_your_information'] }}</small>
                </div>
            </form>

            <aside class="reach-card">
                <h2>{{ $copy['contact_details']['other_ways_to_reach_us'] }}</h2>
                <div>
                    <i class="fa-regular fa-envelope"></i>
                    <p><strong>{{ $copy['contact_details']['email'] }}</strong><a href="mailto:{{ $contactAddress }}">{{ $contactAddress }}</a></p>
                </div>
                <div>
                    <i class="fa-solid fa-phone"></i>
                    <p><strong>{{ $copy['contact_details']['phone'] }}</strong><a href="tel:{{ preg_replace('/[^+0-9]/', '', $copy['contact_details']['phone_number']) }}">{{ $copy['contact_details']['phone_number'] }}</a></p>
                </div>
                <div>
                    <i class="fa-solid fa-location-dot"></i>
                    <p>
                        <strong>{{ $copy['contact_details']['office'] }}</strong>{{ $copy['contact_details']['office_description'] }}<br>
                        {{ $copy['contact_details']['office_description_2'] }}<br>
                        {{ $copy['contact_details']['office_description_3'] }}
                    </p>
                </div>
                <div>
                    <i class="fa-regular fa-clock"></i>
                    <p><strong>{{ $copy['contact_details']['business_hours'] }}</strong>{{ $copy['contact_details']['business_hours_description'] }}</p>
                </div>
            </aside>

            <aside class="touch-card">
                <h2>{{ $copy['enquiry_topics']['get_in_touch_about'] }}</h2>
                @foreach ([
                    ['envelope', $copy['enquiry_topics']['general_enquiries_title'], $copy['enquiry_topics']['general_enquiries_description']],
                    ['handshake', $copy['enquiry_topics']['partnerships_title'], $copy['enquiry_topics']['partnerships_description']],
                    ['users', $copy['enquiry_topics']['provider_support_title'], $copy['enquiry_topics']['provider_support_description']],
                    ['building-columns', $copy['enquiry_topics']['institutional_enquiries_title'], $copy['enquiry_topics']['institutional_enquiries_description']],
                    ['camera', $copy['enquiry_topics']['media_press_title'], $copy['enquiry_topics']['media_press_description']],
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
                    <strong>{{ $copy['assurances']['quick_response'] }}</strong>
                    <p>{{ $copy['assurances']['quick_response_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>{{ $copy['assurances']['trusted_secure'] }}</strong>
                    <p>{{ $copy['assurances']['trusted_secure_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-people-group"></i>
                <div>
                    <strong>{{ $copy['assurances']['human_support'] }}</strong>
                    <p>{{ $copy['assurances']['human_support_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-globe"></i>
                <div>
                    <strong>{{ $copy['assurances']['global_reach'] }}</strong>
                    <p>{{ $copy['assurances']['global_reach_description'] }}</p>
                </div>
            </article>
            <article>
                <i class="fa-solid fa-award"></i>
                <div>
                    <strong>{{ $copy['assurances']['impact_focused'] }}</strong>
                    <p>{{ $copy['assurances']['impact_focused_description'] }}</p>
                </div>
            </article>
        </section>
    </main>
@include('partials.footer')
@include('partials.authenticated-chat')
</body></html>
