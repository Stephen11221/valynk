@extends('layouts.institution')

@section('title', 'Notification Settings')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@section('content')
    <div class="institution-workspace">
        <header class="institution-page-heading institution-records-heading">
            <div class="institution-heading-label"><button class="institution-menu-toggle" type="button" aria-label="Open institution navigation" aria-expanded="false" aria-controls="institution-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button><h1>Notification Settings</h1></div>
            <a class="institution-outline-button" href="{{ route('account.institution.notifications.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Notifications</a>
        </header>
        @include('account.partials.status')
        <section class="institution-panel institution-record-editor">
            <h2 class="mb-2 text-base font-bold">In-app notifications</h2>
            <form action="{{ route('account.institution.notifications.settings.update') }}" method="POST">
                @csrf @method('PUT')
                @foreach (\App\Notifications\InstitutionActivity::PREFERENCES as $category => $label)
                    <label class="institution-notification-preference">
                        <span>{{ $label }}</span>
                        <input type="hidden" name="{{ $category }}" value="0">
                        <input class="institution-checkbox-switch" type="checkbox" role="switch" name="{{ $category }}" value="1" @checked((bool) old($category, $preferences[$category]))>
                    </label>
                    @error($category)<p class="institution-field-error">{{ $message }}</p>@enderror
                @endforeach
                <div class="institution-editor-actions"><button type="submit" class="institution-primary-button">Save Settings</button></div>
            </form>
        </section>
    </div>
@endsection
