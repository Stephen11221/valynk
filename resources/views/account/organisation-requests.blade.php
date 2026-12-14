@extends('layouts.organisation')

@section('title', $settings['label'])
@section('workspace')
    <header class="school-dashboard-hero">
        <div>
            <h1>{{ $settings['label'] }}</h1>
            <p>{{ $settings['description'] }}</p>
        </div>
        <a class="school-button" href="{{ route('organisations.modules.create', $module) }}">New {{ $settings['record'] }}</a>
    </header>
    <nav class="school-tabs" aria-label="Filter requests by status">
        <a href="{{ route('organisations.modules.index', $module) }}" @if(!$status) aria-current="page" @endif>All</a>
        @foreach (\App\Models\OrganisationRequest::STATUSES as $value => $label)
            <a href="{{ route('organisations.modules.index', ['module' => $module, 'status' => $value]) }}" @if($status === $value) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    @include('account.partials.organisation-request-list', ['records' => $records])
    {{ $records->links() }}
@endsection
