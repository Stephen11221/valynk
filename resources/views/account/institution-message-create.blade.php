@extends('layouts.institution')

@section('title', 'New Message')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    $enteredEmail = old('email');
    $enteredBody = old('body');
    $selectedProgram = old('institution_program_id');
@endphp

@section('content')
    <div class="institution-workspace">
        <header class="institution-page-heading institution-records-heading">
            <div class="institution-heading-label">
                <button class="institution-menu-toggle" type="button" aria-label="Open institution navigation" aria-expanded="false" aria-controls="institution-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
                <h1>New Message</h1>
            </div>
            <a class="institution-outline-button" href="{{ route('account.institution.messages.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Messages</a>
        </header>
        <section class="institution-panel institution-record-editor">
            @if ($errors->any())
                <ul role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            @endif
            <form method="POST" enctype="multipart/form-data" action="{{ route('account.institution.messages.start') }}" data-institution-compose>
                @csrf
                <div class="institution-editor-fields">
                    <label class="institution-editor-field"><span>Recipient type</span>
                        <select name="recipient_type" required>
                            @foreach (['Provider' => 'Provider', 'Family' => 'Parent', 'Support' => 'VALYNK Support'] as $choice => $label)
                                <option value="{{ $choice }}" @selected(old('recipient_type', 'Provider') === $choice)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="institution-editor-field" data-direct-only><span>Recipient’s account email</span>
                        <input type="email" name="email" maxlength="255" value="{{ is_string($enteredEmail) ? $enteredEmail : '' }}">
                    </label>
                    <label class="institution-editor-field" data-direct-only><span>Program (optional)</span>
                        <select name="institution_program_id"><option value="">No linked program</option>
                            @foreach ($programs as $id => $label)<option value="{{ $id }}" @selected(is_scalar($selectedProgram) && (string) $selectedProgram === (string) $id)>{{ $label }}</option>@endforeach
                        </select>
                    </label>
                    <label class="institution-editor-field" data-direct-only><span>Attachment (up to 5 MB)</span>
                        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp,.docx,.xlsx">
                    </label>
                    <label class="institution-editor-field sm:col-span-2"><span>Message</span>
                        <textarea class="w-full rounded-lg border border-slate-200 p-3 font-normal" name="body" rows="5" maxlength="2000">{{ is_string($enteredBody) ? $enteredBody : '' }}</textarea>
                    </label>
                </div>
                <div class="institution-editor-actions"><button class="institution-primary-button" type="submit"><i class="fa-regular fa-paper-plane" aria-hidden="true"></i> Send Message</button></div>
            </form>
        </section>
    </div>
    <script src="{{ asset('js/institution-inbox.js') }}?v={{ filemtime(public_path('js/institution-inbox.js')) }}" defer></script>
@endsection
