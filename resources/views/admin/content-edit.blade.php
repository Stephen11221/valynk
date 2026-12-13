@extends('layouts.admin')

@section('title', $sitePage->slug === 'solutions' ? 'Edit Solutions Landing Page' : 'Edit '.\Illuminate\Support\Str::headline($sitePage->slug))
@section('header_title', $sitePage->slug === 'solutions' ? 'Edit Solutions Landing Page' : 'Edit '.\Illuminate\Support\Str::headline($sitePage->slug))
@section('header_subtitle', 'Changes to published pages appear on the public website.')

@section('content')
<div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5">
    <a href="{{ route($sitePage->slug === 'solutions' ? 'admin.solutions.index' : 'admin.content') }}" class="text-xs text-indigo-700">← {{ $sitePage->slug === 'solutions' ? 'All Solutions' : 'All Content' }}</a>
    @if (! in_array($sitePage->slug, ['how-it-works', 'pricing'], true))
        <a href="{{ route($sitePage->slug === 'solutions' ? 'development.landing' : $sitePage->slug) }}" target="_blank" rel="noopener" class="ml-4 text-sm text-indigo-700">View public page ↗</a>
    @endif
    <h2 class="mt-3 text-lg font-bold text-slate-900">{{ $sitePage->title }}</h2>
    @if ($sitePage->slug === 'home')
        <section class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-indigo-100 bg-indigo-50 p-4">
            <div>
                <h3 class="font-bold text-slate-900">Homepage featured solutions</h3>
                <p class="mt-1 text-sm text-slate-600">Edit homepage wording here. Manage featured solution cards, visibility and details separately.</p>
            </div>
            <a href="{{ route('admin.solutions.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Manage solutions</a>
        </section>
    @elseif ($sitePage->slug === 'solutions')
        <section class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-indigo-100 bg-indigo-50 p-4">
            <div>
                <h3 class="font-bold text-slate-900">Child Development support catalog</h3>
                <p class="mt-1 text-sm text-slate-600">Edit page copy below. Create, edit, publish, or delete support solutions in the catalog.</p>
            </div>
            <a href="{{ route('admin.solutions.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Manage solutions</a>
        </section>
    @endif
    @if (session('status')) <p role="status" class="my-3 text-sm text-emerald-700">{{ session('status') }}</p> @endif
    @if($errors->any()) <p role="alert" class="my-3 text-sm text-rose-700">Please correct the fields below.</p> @endif
    <form method="POST" action="{{ route('admin.pages.update', $sitePage->slug) }}" class="mt-5 grid gap-4">
        @csrf
        @method('PUT')
        <label class="grid gap-1 text-sm font-semibold">Page title <input name="title" value="{{ old('title', $sitePage->title) }}" required maxlength="255" class="rounded-lg border border-slate-300 p-2 font-normal"></label>
        @error('title') <p class="text-xs text-rose-700">{{ $message }}</p> @enderror
        <label class="grid gap-1 text-sm font-semibold">Search description <textarea name="meta_description" maxlength="500" rows="2" class="rounded-lg border border-slate-300 p-2 font-normal">{{ old('meta_description', $sitePage->meta_description) }}</textarea></label>
        @error('meta_description') <p class="text-xs text-rose-700">{{ $message }}</p> @enderror
        @if(!in_array($sitePage->slug, ['login', 'register', 'families'], true))
        <label class="grid gap-1 text-sm font-semibold">Eyebrow <input name="eyebrow" value="{{ old('eyebrow', data_get($sitePage, 'content.eyebrow')) }}" maxlength="255" class="rounded-lg border border-slate-300 p-2 font-normal"></label>
        @endif
        <label class="grid gap-1 text-sm font-semibold">Main heading <textarea name="heading" required maxlength="500" rows="2" class="rounded-lg border border-slate-300 p-2 font-normal">{{ old('heading', data_get($sitePage, 'content.heading')) }}</textarea></label>
        @error('heading') <p class="text-xs text-rose-700">{{ $message }}</p> @enderror
        <label class="grid gap-1 text-sm font-semibold">Introduction <textarea name="intro" required maxlength="2000" rows="4" class="rounded-lg border border-slate-300 p-2 font-normal">{{ old('intro', data_get($sitePage, 'content.intro')) }}</textarea></label>
        @error('intro') <p class="text-xs text-rose-700">{{ $message }}</p> @enderror
        @error('copy') <p class="text-xs text-rose-700">{{ $message }}</p> @enderror
        @if ($sitePage->slug === 'pricing')
            @php
                $monthlyPrices = [
                    'individual_monthly_price' => 'Individual',
                    'family_monthly_price' => 'Family',
                    'provider_monthly_price' => 'Provider',
                    'institution_monthly_price' => 'Institution',
                ];
                $masterclassFields = [
                    'single' => ['Single Masterclass (KES)', 1, 1000000],
                    'growth' => ['Growth Pass (KES)', 1, 1000000],
                    'group' => ['Group Impact Pass per credit (KES)', 1, 10000],
                    'group_discount' => ['Group Impact Pass discount (%)', 0, 99],
                ];
            @endphp
            <fieldset class="grid gap-3 rounded-lg border border-slate-200 p-3 sm:grid-cols-2">
                <legend class="px-1 text-sm font-bold">Monthly Plan Prices</legend>
                @foreach ($monthlyPrices as $field => $label)
                    @php
                        $savedPrice = $copy['plans'][$field];
                        $price = old('copy.plans.'.$field, $savedPrice);
                    @endphp
                    <label class="grid gap-1 text-sm font-semibold">
                        {{ $label }}
                        <input name="copy[plans][{{ $field }}]" value="{{ is_string($price) ? $price : $savedPrice }}" required maxlength="2000" class="rounded-lg border border-slate-300 p-2 font-normal">
                        @error('copy.plans.'.$field)<span class="text-xs text-rose-700">{{ $message }}</span>@enderror
                    </label>
                @endforeach
            </fieldset>
            <fieldset class="grid gap-3 rounded-lg border border-slate-200 p-3 sm:grid-cols-2">
                <legend class="px-1 text-sm font-bold">Masterclass Prices</legend>
                <p class="text-sm text-slate-600 sm:col-span-2">These rates apply when booking details are saved. Submitted bookings keep their saved totals.</p>
                @error('masterclass_rates')<p class="text-xs text-rose-700 sm:col-span-2">{{ $message }}</p>@enderror
                @foreach ($masterclassFields as $field => [$label, $minimum, $maximum])
                    @php
                        $savedRate = $masterclassRates[$field];
                        $rate = old('masterclass_rates.'.$field, $savedRate);
                    @endphp
                    <label class="grid gap-1 text-sm font-semibold">
                        {{ $label }}
                        <input type="number" name="masterclass_rates[{{ $field }}]" value="{{ is_scalar($rate) ? $rate : $savedRate }}" min="{{ $minimum }}" max="{{ $maximum }}" step="1" required class="rounded-lg border border-slate-300 p-2 font-normal">
                        @error('masterclass_rates.'.$field)<span class="text-xs text-rose-700">{{ $message }}</span>@enderror
                    </label>
                @endforeach
                <a class="text-sm text-indigo-700 sm:col-span-2" href="{{ route('masterclasses.index') }}">View masterclasses</a>
            </fieldset>
        @endif
        @foreach ($copy as $section => $fields)
            @if ($sitePage->slug === 'pricing' && $section === 'plans')
                @php
                    $fields = array_diff_key($fields, $monthlyPrices);
                @endphp
            @endif
            <details class="rounded-lg border border-slate-200 p-3" @if($errors->has('copy.'.$section) || $errors->has('copy.'.$section.'.*')) open @endif>
                <summary class="cursor-pointer text-sm font-semibold">{{ \Illuminate\Support\Str::headline($section) }}</summary>
                <div class="mt-3 grid gap-3">
                    @error('copy.'.$section) <p class="text-xs text-rose-700">{{ $message }}</p> @enderror
                    @foreach ($fields as $field => $value)
                        @php
                            $inputName = "copy[$section][$field]";
                            $errorKey = "copy.$section.$field";
                            $fieldLabelId = 'field-label-'.str_replace('.', '-', $errorKey);
                            $oldValue = old($errorKey, $value);
                            $inputValue = is_string($oldValue) ? $oldValue : $value;
                        @endphp
                        <div class="grid gap-1 text-sm font-semibold">
                            <span id="{{ $fieldLabelId }}">{{ \Illuminate\Support\Str::headline($field) }}</span>
                            @if ($sitePage->slug === 'solutions' && $section === 'solutions' && $field === 'card_descriptions')
                                <span class="text-xs font-normal text-slate-500">Set the description shown on each solution card.</span>
                                @foreach (is_array($value) ? $value : [] as $solutionKey => $description)
                                    @php
                                        $description = is_string($description) ? $description : '';
                                        $descriptionPath = "copy.solutions.card_descriptions.$solutionKey";
                                        $descriptionValue = old($descriptionPath, $description);
                                        $descriptionValue = is_string($descriptionValue) ? $descriptionValue : $description;
                                    @endphp
                                    <label class="mt-2 grid gap-1 text-xs font-semibold">{{ \Illuminate\Support\Str::headline($solutionKey) }}
                                        <textarea name="copy[solutions][card_descriptions][{{ $solutionKey }}]" maxlength="2000" rows="2" required class="rounded-lg border border-slate-300 p-2 text-sm font-normal">{{ $descriptionValue }}</textarea>
                                    </label>
                                    @error($descriptionPath) <span class="text-xs text-rose-700">{{ $message }}</span> @enderror
                                @endforeach
                            @elseif ($sitePage->slug === 'solutions' && $section === 'solutions' && $field === 'promise_items')
                                <span class="text-xs font-normal text-slate-500">Edit the trust-point titles and descriptions shown with the solutions page.</span>
                                @foreach (is_array($value) ? $value : [] as $index => $item)
                                    @php
                                        $item = is_array($item) ? $item : [];
                                        $titlePath = "copy.solutions.promise_items.$index.title";
                                        $descriptionPath = "copy.solutions.promise_items.$index.description";
                                        $title = is_string($item['title'] ?? null) ? $item['title'] : '';
                                        $description = is_string($item['description'] ?? null) ? $item['description'] : '';
                                        $titleValue = old($titlePath, $title);
                                        $descriptionValue = old($descriptionPath, $description);
                                        $titleValue = is_string($titleValue) ? $titleValue : $title;
                                        $descriptionValue = is_string($descriptionValue) ? $descriptionValue : $description;
                                    @endphp
                                    <fieldset class="mt-2 grid gap-2 rounded-lg border border-slate-200 p-3">
                                        <legend class="px-1 text-xs font-semibold">Trust point {{ $index + 1 }}</legend>
                                        <label class="grid gap-1 text-xs font-semibold">Title
                                            <input name="copy[solutions][promise_items][{{ $index }}][title]" value="{{ $titleValue }}" maxlength="180" required class="rounded-lg border border-slate-300 p-2 text-sm font-normal">
                                        </label>
                                        @error($titlePath) <span class="text-xs text-rose-700">{{ $message }}</span> @enderror
                                        <label class="grid gap-1 text-xs font-semibold">Description
                                            <textarea name="copy[solutions][promise_items][{{ $index }}][description]" maxlength="2000" rows="2" required class="rounded-lg border border-slate-300 p-2 text-sm font-normal">{{ $descriptionValue }}</textarea>
                                        </label>
                                        @error($descriptionPath) <span class="text-xs text-rose-700">{{ $message }}</span> @enderror
                                    </fieldset>
                                @endforeach
                            @elseif (str_ends_with($field, '_path'))
                                <input name="{{ $inputName }}" value="{{ $inputValue }}" aria-labelledby="{{ $fieldLabelId }}" maxlength="255" required class="rounded-lg border border-slate-300 p-2 font-normal">
                                <span class="text-xs font-normal text-slate-500">Enter a public image path such as images/home-hero.webp.</span>
                            @elseif ($section === 'contact_details' && $field === 'email_address')
                                <input type="email" name="{{ $inputName }}" value="{{ $inputValue }}" aria-labelledby="{{ $fieldLabelId }}" maxlength="254" class="rounded-lg border border-slate-300 p-2 font-normal">
                                <span class="text-xs font-normal text-slate-500">Leave blank to use the configured contact address.</span>
                            @else
                                <textarea name="{{ $inputName }}" aria-labelledby="{{ $fieldLabelId }}" maxlength="2000" rows="{{ strlen($value ?? '') > 80 ? 3 : 1 }}" required class="rounded-lg border border-slate-300 p-2 font-normal">{{ $inputValue }}</textarea>
                            @endif
                        </div>
                        @error($errorKey) <p class="text-xs text-rose-700">{{ $message }}</p> @enderror
                    @endforeach
                </div>
            </details>
        @endforeach
        <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" {{ old('is_published', $sitePage->is_published) ? 'checked' : '' }}> Published</label>
        <button class="w-fit rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white" type="submit">Save page</button>
    </form>
</div>
@endsection
