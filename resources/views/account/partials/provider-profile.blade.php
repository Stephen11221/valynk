@php
    $business = $profile?->business ?? [];
    $services = $profile?->services ?? [];
    $formValue = function (string $name, mixed $fallback = ''): mixed {
        $value = old($name, $fallback);

        return is_scalar($value) || $value === null ? $value : $fallback;
    };
    $tabs = ['business' => 'Business Profile', 'services' => 'Services & Pricing', 'credentials' => 'Experience & Credentials', 'locations' => 'Locations', 'team' => 'Team', 'gallery' => 'Gallery'];
@endphp
<nav class="provider-tabs provider-tab-strip" aria-label="Profile sections">
    @foreach ($tabs as $key => $label)
        <a href="{{ route('account.provider.section', ['section' => 'profile', 'tab' => $key]) }}" @if ($tab === $key) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
<div class="provider-content-grid">
    <section class="provider-panel">
        <h2>{{ $tabs[$tab] }}</h2>
        <form class="provider-form" method="POST" action="{{ route('account.provider.profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <input type="hidden" name="tab" value="{{ $tab }}">
            @switch($tab)
                @case('business')
                    @if (!empty($business['logo']))
                        <img class="provider-gallery-thumb" src="{{ Storage::disk('public')->url($business['logo']) }}" alt="Current business logo" width="80" height="80">
                    @endif
                    <label>Business name<input name="name" maxlength="150" value="{{ $formValue('name', $business['name'] ?? $user->name) }}" required></label>
                    <label>About the business<textarea name="description" maxlength="2000" rows="4" required>{{ $formValue('description', $business['description'] ?? '') }}</textarea></label>
                    <label>Contact phone<input name="phone" type="tel" maxlength="30" value="{{ $formValue('phone', $user->phone) }}" required></label>
                    <label>Website<input name="website" type="url" maxlength="255" value="{{ $formValue('website', $business['website'] ?? '') }}"></label>
                    <label>Business logo<input name="logo" type="file" accept="image/png,image/jpeg,image/webp"><small>PNG, JPG or WebP, up to 2 MB.</small></label>
                    @if ($profile?->isVerified())
                        <label class="provider-checkbox"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked($formValue('is_published', $profile->is_published))> Publish profile in the provider directory</label>
                    @else
                        <p>VALYNK approval and verification are required before publication.</p>
                    @endif
                    @break
                @case('services')
                    <label>Primary service<input name="service" value="{{ $formValue('service', $profile?->service) }}" maxlength="160" required></label>
                    <label>Category<input name="category" value="{{ $formValue('category', $profile?->category) }}" maxlength="100" required></label>
                    <label>Price per session (KSh)<input name="price" type="number" min="0" step=".01" max="1000000" value="{{ $formValue('price', isset($services['price_cents']) ? $services['price_cents'] / 100 : '') }}"></label>
                    <label class="provider-checkbox"><input type="hidden" name="service_active" value="0"><input type="checkbox" name="service_active" value="1" @checked($formValue('service_active', $profile?->service_active ?? true))> Accept new service requests</label>
                    <fieldset class="provider-fieldset">
                        <legend>Additional services</legend>
                        @foreach (range(0, min(7, count($services['offerings'] ?? []) + 1)) as $index)
                            @php($offering = $services['offerings'][$index] ?? [])
                            <div class="provider-field-row">
                                <label>Service {{ $index + 1 }}<input name="offerings[{{ $index }}][title]" maxlength="160" value="{{ $formValue('offerings.'.$index.'.title', $offering['title'] ?? '') }}"></label>
                                <label>Price (KSh)<input name="offerings[{{ $index }}][price]" type="number" step=".01" min="0" max="1000000" value="{{ $formValue('offerings.'.$index.'.price', isset($offering['price_cents']) ? $offering['price_cents'] / 100 : '') }}"></label>
                            </div>
                        @endforeach
                        <p>Clear a row to remove the service. Save to open more rows.</p>
                    </fieldset>
                    <a class="provider-text-link" href="{{ route('account.provider.solutions.index') }}">Manage catalogue submissions →</a>
                    @break
                @case('credentials')
                    <label>Experience summary<textarea name="experience" maxlength="2000" rows="6" required>{{ $formValue('experience', $business['experience'] ?? '') }}</textarea></label>
                    <a class="provider-text-link" href="{{ route('account.provider.section', 'documents') }}">Upload credentials privately →</a>
                    @break
                @case('locations')
                    <label>Primary city or area<input name="location" maxlength="100" value="{{ $formValue('location', $user->location) }}" required></label>
                    <label>Delivery mode<select name="delivery_mode">@foreach (\App\Models\ProviderOpportunity::MODES as $mode)<option @selected($formValue('delivery_mode', $business['delivery_mode'] ?? '') === $mode)>{{ $mode }}</option>@endforeach</select></label>
                    <label>Other coverage areas<textarea name="locations" maxlength="800" rows="3">{{ $formValue('locations', $business['locations'] ?? '') }}</textarea></label>
                    @break
                @case('team')
                    <label>Public team information<textarea name="team" maxlength="2000" rows="6">{{ $formValue('team', $business['team'] ?? '') }}</textarea></label>
                    @break
                @case('gallery')
                    <label>Photo<input type="file" name="photo" accept="image/png,image/jpeg,image/webp" required><small>PNG, JPG or WebP, up to 2 MB per image.</small></label>
                    <label>Description<input name="caption" maxlength="140" required></label>
                    @break
            @endswitch
            <button class="provider-action" type="submit">{{ $tab === 'gallery' ? 'Add photo' : 'Save changes' }}</button>
        </form>
        @if ($tab === 'gallery')
            <ul class="provider-gallery">
                @foreach ($business['gallery'] ?? [] as $key => $photo)
                    <li><img src="{{ Storage::disk('public')->url($photo['path']) }}" alt="{{ $photo['caption'] }}" width="120" height="90" loading="lazy">
                        <form method="POST" action="{{ route('account.provider.profile.update') }}">@csrf @method('PUT')
                            <input type="hidden" name="tab" value="gallery"><input type="hidden" name="remove" value="{{ $key }}">
                            <button class="provider-action secondary" type="submit" aria-label="Remove {{ $photo['caption'] }}">Remove</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
    <aside class="provider-panel">
        <h2>Profile completion</h2>
        <p><strong>{{ $completion['percent'] }}%</strong></p>
        <progress class="provider-meter" value="{{ $completion['percent'] }}" max="100" aria-label="Profile completion"></progress>
        @if ($completion['missing'])
            <p class="provider-note">Required information still to add</p>
            <ul class="provider-bullets">@foreach ($completion['missing'] as $item)<li>{{ $item }}</li>@endforeach</ul>
        @else
            <p class="provider-note">All required profile fields are complete.</p>
        @endif
        <div class="provider-page-actions"><a class="provider-action secondary" href="{{ route('account.provider.section', 'verification') }}">Application &amp; Verification</a></div>
    </aside>
</div>
