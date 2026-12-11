@extends('masterclasses.layout')
@php($heading = $document === 'receipt' ? 'Payment Receipt' : ($booking->status === 'paid' ? 'Booking Invoice' : 'Pro Forma Invoice'))
@section('title', $heading)
@section('content')
<main class="mc-shell mc-document">
    @include('masterclasses.header', ['backUrl' => route('masterclasses.status', $booking), 'backLabel' => 'Back to Booking', 'closeUrl' => route('masterclasses.status', $booking)])
    <div class="mc-body">
        <h1>{{ $heading }}</h1>
        <p>{{ $booking->details['organisation'] ?? $booking->details['name'] }}</p>
        <p>{{ $booking->details['organisation_email'] ?? $booking->details['email'] }}</p>
        @include('masterclasses.summary')
        <dl class="mc-summary">
            <div><dt>Booking ID</dt><dd>{{ $booking->id }}</dd></div>
            <div><dt>Date issued</dt><dd>{{ ($booking->paid_at ?? $booking->created_at)->timezone('Africa/Nairobi')->format('j M Y') }}</dd></div>
            <div><dt>Payment method</dt><dd>{{ $methods[$booking->payment_method] }}</dd></div>
            @if ($booking->paid_at)<div><dt>Payment reference</dt><dd>{{ $booking->payment_reference }}</dd></div>@endif
        </dl>
        <div class="mc-actions"><button type="button" class="mc-button" data-print>Print or Save as PDF</button></div>
    </div>
</main>
@endsection
