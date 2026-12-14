@extends('layouts.admin')

@section('title', 'School Programme Requests')
@section('header_title', 'School Programme Requests')
@section('header_subtitle', 'Review requests from institution accounts and reply to schools.')

@section('content')
    <section class="rounded-xl border border-slate-200 bg-white p-5">
        <a href="{{ route('account.institution.school.index') }}" class="mb-4 inline-block text-sm font-semibold text-indigo-700 underline">Open School Workspace</a>
        <form method="GET" action="{{ route('admin.school-requests.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
            <label class="grid gap-1 text-sm font-semibold" for="request-status">Status
                <select id="request-status" name="status" class="rounded-lg border border-slate-300 p-2">
                    <option value="">All requests</option>
                    @foreach (\App\Models\SchoolProgrammeRequest::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
        <ul class="divide-y divide-slate-200">
            @forelse ($programmeRequests as $record)
                <li class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div class="min-w-0 break-words">
                        <a class="font-semibold text-indigo-700 underline" href="{{ route('admin.school-requests.show', $record) }}">{{ $record->title }}</a>
                        <p class="text-sm text-slate-600">{{ $record->schoolProfile->name }} · {{ config('schools.pathways.'.$record->pathway.'.title') }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold">{{ \App\Models\SchoolProgrammeRequest::STATUSES[$record->status] }}</span>
                </li>
            @empty
                <li class="py-4 text-slate-600">There are no requests for this selection.</li>
            @endforelse
        </ul>
        {{ $programmeRequests->links() }}
    </section>
@endsection
