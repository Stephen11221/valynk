@extends('layouts.account')

@section('title', 'My Solutions')

@section('content')
    <div class="provider-workspace provider-reference">
        @include('account.partials.status')
        <header class="provider-page-heading">
            <h1>My Solutions</h1>
            <a class="provider-action" href="{{ route('account.provider.solutions.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Create Solution</a>
        </header>

        <div class="provider-main-column">
            @forelse ($solutions as $slug => $solution)
                <article class="provider-panel">
                    <header class="provider-panel-heading">
                        <h2>{{ $solution['title'] }}</h2>
                        <span class="provider-status-pill {{ $solution['is_published'] && $catalogPublished ? 'approved' : 'pending' }}">
                            {{ $solution['is_published'] ? ($catalogPublished ? 'Published' : 'Hidden') : 'Pending review' }}
                        </span>
                    </header>
                    <p class="break-words">{{ $solution['description'] }}</p>
                    @if ($solution['is_published'] && $catalogPublished)
                        <a class="provider-text-link mt-3 inline-block" href="{{ route('development.landing') }}#solution-card-{{ $slug }}">View on Child Development →</a>
                    @endif
                </article>
            @empty
                <div class="provider-panel"><p>You haven’t submitted any solutions yet.</p></div>
            @endforelse
        </div>
    </div>
@endsection
