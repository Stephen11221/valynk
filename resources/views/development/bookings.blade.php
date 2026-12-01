@extends('development.layout')
@section('title','My Bookings & Connections')
@section('content')<div class="page-heading"><div><h1>My Bookings & Connections</h1><p>Follow your family’s support requests.</p></div><a class="button" href="{{ route('development.providers') }}">Find Providers →</a></div>@foreach($enquiries as $enquiry)<article class="card programme-row"><div><h2>{{ config('development.programmes.'.data_get($enquiry->answers, 'programme_enquiry.programme').'.name', 'Programme Enquiry') }}</h2><p>{{ $enquiry->child->name }} · Saved programme enquiry</p><p>No booking or payment has been confirmed.</p></div><a class="button secondary" href="{{ route('development.enquiry', [$enquiry, data_get($enquiry->answers, 'programme_enquiry.requested_at') ? 'confirmation' : 'selection']) }}">Review Enquiry →</a></article>@endforeach @forelse($connections as $connection)<article class="card programme-row"><div><h2>{{ $connection->provider->user->name }}</h2><p>{{ $connection->child->name }} · Requested {{ $connection->created_at->format('d M Y') }}</p>@if ($connection->status === 'Requested')<p>Awaiting provider follow-up.</p>@endif
    @if ($connection->engagement_scope)<p>{{ $connection->engagement_scope }}</p>@endif
    @if (in_array($connection->status, \App\Models\DevelopmentConnection::ENGAGEMENT_STATES, true))
        <a href="{{ route('account.inbox.index') }}">Open conversations →</a>
    @endif
    @foreach ($connection->appointments->sortBy('starts_at') as $session)
        <p><strong>{{ $session->title }}</strong> · {{ $session->starts_at->timezone('Africa/Nairobi')->format('j M Y, H:i') }} EAT · {{ $session->status }}
            @if ($session->status === 'Scheduled')
                @if ($session->delivery_mode === 'Online') <a href="{{ $session->venue }}" rel="noopener noreferrer">Join session</a>
                @else · {{ $session->venue }}
                @endif
            @endif
        </p>
    @endforeach</div><span class="pill">{{ $connection->status }}</span></article>@empty<div class="card empty"><h2>No bookings or connections yet</h2><p>Explore providers to find support for your child.</p><a href="{{ route('development.providers') }}">Browse providers →</a></div>@endforelse<section class="card lavender"><h2>Explore Programme Tracking</h2><p>See an example of session attendance, feedback and programme progress.</p><a href="{{ route('development.screens.show', 'tracking') }}">Preview tracking →</a></section>@endsection
