@extends('layouts.admin')
@section('title', 'Organisation Request')
@section('header_title', 'Organisation Request')
@section('header_subtitle', 'Read request details and reply to the organisation.')
@section('content')
    <section class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5">
        <a class="text-sm font-semibold text-indigo-700 underline" href="{{ route('admin.organisation-requests.index') }}">← Organisation Requests</a>
        @if(session('status')) <p class="mt-4 text-sm font-semibold text-emerald-700" role="status">{{ session('status') }}</p> @endif
        <h2 class="mt-4 break-words text-xl font-bold">{{ $record->title }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ $record->organisationProfile->name }} · {{ config('organisations.modules.'.$record->module.'.label') }} · {{ \App\Models\OrganisationRequest::STATUSES[$record->status] }}</p>
        <p class="my-4 whitespace-pre-wrap break-words">{{ $record->description }}</p>
        @if($record->quantity)
            <p>{{ config('organisations.modules.'.$record->module.'.quantity') }} <strong>{{ $record->quantity }}</strong></p>
        @endif

        @if($record->status === 'submitted')
            <form class="mt-5 grid gap-2" method="POST" action="{{ route('admin.organisation-requests.update', $record) }}">
                @csrf
                @method('PATCH')
                <label class="font-semibold" for="org-review-response">Response to the organisation</label>
                <textarea class="rounded-lg border border-slate-300 p-3" id="org-review-response" name="response" rows="5" required maxlength="3000">{{ old('response') }}</textarea>
                @error('response') <p class="text-sm text-rose-700">{{ $message }}</p> @enderror
                <button class="w-fit rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white" type="submit">Send Response</button>
            </form>
        @else
            <h3 class="mt-5 font-semibold">Response sent {{ $record->reviewed_at?->timezone('Africa/Nairobi')->format('j M Y, g:i a') }}</h3>
            <p class="mt-2 whitespace-pre-wrap break-words">{{ $record->response }}</p>
        @endif
    </section>
@endsection
