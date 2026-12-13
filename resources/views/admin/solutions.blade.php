@extends('layouts.admin')
@section('title', 'Child Development Solutions')
@section('header_title', 'Child Development Solutions')
@section('header_subtitle', 'Manage the support catalog displayed on the Child Development page.')
@section('content')
<div class="rounded-xl border border-slate-200 bg-white p-5">
    @if(session('status')) <p role="status" class="mb-4 text-emerald-700">{{ session('status') }}</p> @endif
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('development.landing') }}" class="text-indigo-700">View Child Development page →</a>
            <a href="{{ route('home') }}#featured-solutions" class="text-indigo-700">View homepage solutions →</a>
        </div>
        <a href="{{ route('admin.solutions.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">Add solution</a>
    </div>
        <section class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-slate-200 p-4">
            <div><h2 class="font-bold text-slate-900">Child Development page content</h2><p class="mt-1 text-sm text-slate-500">Edit the page copy and its publication settings.</p></div>
            <a href="{{ route('admin.pages.edit', 'solutions') }}" class="rounded-lg border border-indigo-200 px-4 py-2 text-sm font-semibold text-indigo-700">Edit page content</a>
        </section>
    <h2 class="text-base font-bold text-slate-900">Solution details</h2>
    <div class="mt-4 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
    @forelse($solutions as $key => $details)
        <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white">
            @include('admin.solution-image', ['details' => $details])
            <div class="flex flex-1 flex-col gap-3 p-4">
                <p class="text-xs font-semibold text-indigo-700">{{ $details['is_published'] ? 'Published' : 'Draft' }} · {{ count($details['areas']) }} support areas @if (!empty($details['show_on_homepage'])) · Featured on homepage when published @endif @if (!empty($details['provider_user_id'])) · Provider submission @endif</p>
                <h3 class="font-bold text-slate-900">{{ $details['title'] }}</h3>
                <p class="text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($details['description'], 150) }}</p>
                <div class="mt-auto flex gap-2">
                    <a href="{{ route('admin.solutions.edit', $key) }}" class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white">Edit solution<span class="sr-only">: {{ $details['title'] }}</span></a>
                    <form method="POST" action="{{ route('admin.solutions.destroy', $key) }}" onsubmit="return confirm('Delete this solution?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700">Delete<span class="sr-only">: {{ $details['title'] }}</span></button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <p class="text-sm text-slate-600">No solutions yet. Add a solution to start building the support catalog.</p>
    @endforelse
    </div>
</div>
@endsection
