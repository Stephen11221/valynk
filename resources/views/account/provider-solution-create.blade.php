@extends('layouts.account')

@section('title', 'Create Solution')

@section('content')
    <div class="provider-workspace provider-reference">
        <a class="provider-text-link provider-back-link" href="{{ route('account.provider.solutions.index') }}">← Back to My Solutions</a>
        <header class="provider-page-heading">
            <div>
                <h1>Create Solution</h1>
                <p>VALYNK will review your solution before publishing it.</p>
            </div>
        </header>
        <div class="provider-panel">
            @include('partials.solution-form', [
                'action' => route('account.provider.solutions.store'),
                'details' => [],
                'isEditing' => false,
                'canPublish' => false,
                'submitLabel' => 'Submit for review',
            ])
        </div>
    </div>
@endsection
