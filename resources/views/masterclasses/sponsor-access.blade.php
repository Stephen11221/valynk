@php($registration = route('masterclasses.sponsorship', $sponsor->access_code))
<dl class="mc-summary">
    <div><dt>Sponsorship access code</dt><dd>{{ $sponsor->access_code }}</dd></div>
</dl>
<label class="mc-share-label">Registration link <input readonly value="{{ $registration }}"></label>
<div class="mc-actions">
    <button type="button" class="mc-button mc-outline" data-copy="{{ $registration }}">Copy link</button>
    <a class="mc-button mc-outline" href="mailto:?subject={{ rawurlencode('Your VALYNK sponsorship') }}&amp;body={{ rawurlencode($registration) }}">Share by email</a>
    <a class="mc-button mc-outline" href="https://wa.me/?text={{ rawurlencode($registration) }}">Share via WhatsApp</a>
</div>
