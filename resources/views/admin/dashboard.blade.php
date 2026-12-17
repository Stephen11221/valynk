@extends('layouts.admin')

@section('title', 'Overview')
@section('header_title', 'Overview')
@section('header_subtitle', 'Review incoming requests, verify payments and manage accounts.')

@section('content')
<div class="space-y-6">
    <section>
        <h2 class="mb-3 text-lg font-bold text-slate-900">Awaiting review</h2>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach ([
                ['School requests', $schoolRequests, 'school', route('admin.school-requests.index', ['status' => 'submitted'])],
                ['Organisation requests', $organisationRequests, 'building', route('admin.organisation-requests.index')],
                ['Masterclass payments', $pendingPayments, 'credit-card', route('admin.masterclass-payments.index')],
            ] as [$label, $count, $icon, $url])
                <a href="{{ $url }}" class="rounded-xl border border-slate-200 bg-white p-5 hover:border-indigo-500">
                    <div class="flex items-center justify-between gap-3 text-sm font-semibold text-slate-600">
                        {{ $label }}
                        <i class="fa-solid fa-{{ $icon }} text-indigo-600" aria-hidden="true"></i>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-indigo-700">
                        <strong class="text-3xl text-slate-900">{{ number_format($count) }}</strong>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    <section class="rounded-xl border border-slate-200 bg-white p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-slate-900">Platform Activity</h2>
            <a href="{{ route('admin.users') }}" class="text-sm font-semibold text-indigo-700">View all accounts ({{ number_format($accounts->sum()) }})</a>
        </div>
        <dl class="mt-4 divide-y divide-slate-100 text-sm">
            @foreach ($accounts->sortKeys() as $type => $total)
                <div class="flex justify-between gap-3 py-3">
                    <dt class="text-slate-600">{{ $type ?: 'Unassigned' }}</dt>
                    <dd class="font-bold text-slate-900">{{ number_format($total) }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
</div>
@endsection
