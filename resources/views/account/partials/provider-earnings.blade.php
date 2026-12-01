<div class="provider-stat-grid">
    @foreach ([
        'Total invoiced in period' => \App\Services\ProviderPortalMetrics::money($billedCents),
        'Paid in period' => \App\Services\ProviderPortalMetrics::money($paidCents),
        'Outstanding balance' => \App\Services\ProviderPortalMetrics::money($pendingCents),
        'Overdue invoices' => $overdueCount,
    ] as $label => $value)
        <article><div><small>{{ $label }}</small><strong>{{ $value }}</strong></div></article>
    @endforeach
</div>
<div class="provider-content-grid">
    @include('account.partials.provider-earnings-trend')
    <section class="provider-panel">
        <h2>Payouts</h2>
        <p>{{ isset($profile?->business['payout_last4']) ? 'Account ending in '.$profile->business['payout_last4'] : 'No payout account on file.' }}</p>
        <p class="provider-note">Automated payouts are unavailable. Contact VALYNK for settlement information.</p>
        <a class="provider-text-link" href="{{ route('account.provider.section', ['section' => 'messages', 'thread' => 'support']) }}">Contact VALYNK Support →</a>
    </section>
</div>
<section class="provider-panel provider-section-gap">
    <h2>Invoices</h2>
    @forelse ($invoices as $invoice)
        @php($invoiceStatus = $invoice->paymentStatus())
        <article class="provider-record">
            <div><h3>{{ $invoice->reference }} · {{ $invoice->client }}</h3><p>Due {{ $invoice->due_on->format('j M Y') }} · Balance {{ \App\Services\ProviderPortalMetrics::money($invoice->balanceCents()) }}</p></div>
            <span class="provider-status-pill {{ str($invoiceStatus)->slug() }}">{{ $invoiceStatus }}</span>
            <strong>{{ \App\Services\ProviderPortalMetrics::money($invoice->amount_cents) }}</strong>
            <a class="provider-action secondary" href="{{ route('account.provider.invoices.show', $invoice) }}">View invoice</a>
        </article>
    @empty
        <p class="provider-empty-inline">No invoices were issued in this period.</p>
    @endforelse
    {{ $invoices->links() }}
</section>
<section class="provider-panel provider-section-gap">
    <h2>Payment history</h2>
    @forelse ($payments as $payment)
        <article class="provider-record">
            <div><h3>{{ $payment->reference }}</h3><p>{{ $payment->received_at->timezone('Africa/Nairobi')->format('j M Y') }} · {{ $payment->method }} · {{ $payment->invoice->reference }}</p></div>
            <strong>{{ \App\Services\ProviderPortalMetrics::money($payment->amount_cents) }}</strong>
        </article>
    @empty
        <p class="provider-empty-inline">No payments in this period.</p>
    @endforelse
    {{ $payments->links() }}
</section>
