@extends('layouts.admin')

@section('title', 'School Programme Request')
@section('header_title', 'School Programme Request')

@section('content')
    <section class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5">
        <a class="text-sm font-semibold text-indigo-700 underline" href="{{ route('admin.school-requests.index') }}">← School Programme Requests</a>
        @if(session('status')) <p class="mt-4 text-sm font-semibold text-emerald-700" role="status">{{ session('status') }}</p> @endif
        <h2 class="mt-4 break-words text-xl font-bold">{{ $programmeRequest->title }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ $programmeRequest->schoolProfile->name }} · {{ config('schools.pathways.'.$programmeRequest->pathway.'.title') }} · {{ \App\Models\SchoolProgrammeRequest::STATUSES[$programmeRequest->status] }}</p>
        <p class="mt-2 break-words text-sm">{{ $programmeRequest->schoolProfile->owner->name }} · {{ $programmeRequest->schoolProfile->owner->email }}</p>
        <p class="my-4 whitespace-pre-wrap break-words">{{ $programmeRequest->details }}</p>
        @if($programmeRequest->group_size) <p class="text-sm">Estimated group size {{ $programmeRequest->group_size }}</p> @endif
        @if($programmeRequest->preferred_date) <p class="text-sm">Preferred date {{ $programmeRequest->preferred_date->format('j M Y') }}</p> @endif

        @if($programmeRequest->status === 'submitted')
            <form class="mt-5 grid gap-2" method="POST" action="{{ route('admin.school-requests.update', $programmeRequest) }}">
                @csrf
                @method('PATCH')
                <label class="font-semibold" for="school-response">Response to the school</label>
                <textarea class="rounded-lg border border-slate-300 p-3" id="school-response" name="response" rows="5" required maxlength="3000">{{ old('response') }}</textarea>
                @error('response') <p class="text-sm text-rose-700">{{ $message }}</p> @enderror
                <button class="w-fit rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white" type="submit">Send Response</button>
            </form>
        @elseif($programmeRequest->response)
            <h3 class="mt-5 font-semibold">Response sent {{ $programmeRequest->reviewed_at?->timezone('Africa/Nairobi')->format('j M Y, g:i a') }}</h3>
            <p class="mt-2 whitespace-pre-wrap break-words">{{ $programmeRequest->response }}</p>
        @endif
    </section>
@endsection
