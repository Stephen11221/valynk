@extends('layouts.admin')
@section('title', 'Organisation Requests')
@section('header_title', 'Organisation Requests')
@section('header_subtitle', 'Review submitted requests and respond to organisations.')
@section('content')
    <section class="rounded-xl border border-slate-200 bg-white p-5">
        <ul class="divide-y divide-slate-200">
            @forelse ($records as $record)
                <li class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div class="min-w-0 break-words">
                        <a class="font-semibold text-indigo-700 underline" href="{{ route('admin.organisation-requests.show', $record) }}">{{ $record->title }}</a>
                        <p class="text-sm text-slate-600">{{ $record->organisationProfile->name }} · {{ config('organisations.modules.'.$record->module.'.label') }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold">{{ \App\Models\OrganisationRequest::STATUSES[$record->status] }}</span>
                </li>
            @empty
                <li class="py-4 text-slate-600">There are no submitted requests.</li>
            @endforelse
        </ul>
        {{ $records->links() }}
    </section>
@endsection
