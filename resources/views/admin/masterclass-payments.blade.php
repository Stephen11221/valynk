@extends('layouts.admin')
@section('title', 'Masterclass Payments')
@section('header_title', 'Masterclass Payments')
@section('header_subtitle', 'Verify funds received before activating bookings or sponsorships.')
@section('content')
<div class="space-y-4">
    @include('masterclasses.feedback')
    @forelse ($orders as $booking)
        <article class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="font-bold">{{ $plans[$booking->plan]['name'] }} · {{ $booking->details['organisation'] ?? $booking->details['name'] }}</h2>
            <p class="mt-1 text-sm">{{ $booking->id }} · KSh {{ number_format($booking->amount) }} · {{ $methods[$booking->payment_method] }} · {{ $booking->status }}</p>
            @if ($booking->status === 'pending')
                <form class="mt-4 flex flex-wrap items-end gap-3" action="{{ route('admin.masterclass-payments.verify', $booking) }}" method="post">
                    @csrf
                    <input type="hidden" name="method" value="{{ $booking->payment_method }}">
                    <label class="grid gap-1 text-sm">Verified reference <input class="rounded border border-slate-300 px-3 py-2" name="reference" maxlength="80" required></label>
                    <label class="grid gap-1 text-sm">Amount received (KSh) <input class="rounded border border-slate-300 px-3 py-2" type="number" name="amount" min="1" required></label>
                    <button class="rounded bg-indigo-700 px-4 py-2 text-white" type="submit">Verify and Activate</button>
                </form>
            @else
                <p class="mt-2 text-sm">Verified reference {{ $booking->payment_reference }}</p>
            @endif
        </article>
    @empty
        <p>No masterclass payments have been submitted.</p>
    @endforelse
    {{ $orders->links() }}
</div>
@endsection
