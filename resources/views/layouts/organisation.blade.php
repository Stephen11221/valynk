@extends('layouts.account')

@section('body-class', 'organisation-account')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/schools.css') }}">
    <link rel="stylesheet" href="{{ asset('css/organisations.css') }}">
@endpush

@section('content')
    <div class="org-workspace">
        <nav class="org-nav" aria-label="Organisation workspace">
            <a class="org-nav-home" href="{{ route('organisations.workspace') }}" @if(request()->routeIs('organisations.workspace')) aria-current="page" @endif>
                <i class="fa-solid fa-house" aria-hidden="true"></i> Overview
            </a>
            @foreach (config('organisations.modules') as $slug => $value)
                <a href="{{ route('organisations.modules.index', $slug) }}" @if((request()->route('module') ?? ($record->module ?? null)) === $slug) aria-current="page" @endif>
                    <i class="fa-solid fa-{{ $value['icon'] }}" aria-hidden="true"></i> {{ $value['label'] }}
                </a>
            @endforeach
            @foreach (config('organisations.workspace_pages') as $slug => $value)
                <a href="{{ route('organisations.pages.show', $slug) }}" @if(request()->route('page') === $slug) aria-current="page" @endif>
                    <i class="fa-solid fa-{{ $value['icon'] }}" aria-hidden="true"></i> {{ $value['label'] }}
                </a>
            @endforeach
            <a href="{{ route('organisations.profile.edit') }}" @if(request()->routeIs('organisations.profile.edit')) aria-current="page" @endif>
                <i class="fa-solid fa-gear" aria-hidden="true"></i> Organisation Profile
            </a>
        </nav>
        <div class="org-content">
            @if(session('status')) <p class="school-notice" role="status">{{ session('status') }}</p> @endif
            @if($errors->any())
                <div class="school-panel school-error" role="alert">
                    <ul class="org-error-list">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif
            @yield('workspace')
        </div>
    </div>
@endsection
