@extends('masterclasses.layout')
@section('title', 'Claim Sponsored Credits')
@section('content')
<main class="mc-shell mc-document">
    @include('masterclasses.header', ['backUrl' => route('masterclasses.index'), 'backLabel' => 'Back to Masterclasses'])
    <div class="mc-body">
        <h1>Claim Your Sponsored Credits</h1>
        <p>{{ $booking->details['organisation'] }} has sponsored {{ $booking->creditsForParticipant() }} masterclass credits for each beneficiary.</p>
        <form method="post" action="{{ route('masterclasses.claim', $booking->access_code) }}" class="mc-actions">
            @csrf
            <button class="mc-button" type="submit">Claim credits for {{ auth()->user()->email }}</button>
        </form>
    </div>
</main>
@endsection
