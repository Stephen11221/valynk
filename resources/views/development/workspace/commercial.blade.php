@if ($section === 'subscription')
    <section class="hero">
        <small class="eyebrow">Child development</small>
        <h2>Review development plans</h2>
        <p>Compare options before choosing support. Development checkout is a preview and does not collect payments or activate coverage.</p>
        <a class="btn primary" href="{{ route('development.plans') }}">Compare plans</a>
    </section>
    <section class="card">
        <h2>Active masterclass passes</h2>
        @forelse ($orders->filter(fn ($order) => $order->isActive()) as $order)
            <div class="line"><strong>{{ config('masterclasses.plans.'.$order->plan.'.name') }}</strong><span>Expires {{ $order->expires_at->format('j M Y') }}</span></div>
        @empty
            <p>No active passes on this account.</p>
        @endforelse
        <a class="btn" href="{{ route('masterclasses.dashboard') }}">Manage masterclasses</a>
    </section>
@elseif ($section === 'payments')
    <div class="row"><p>Provider invoices and masterclass orders · Kenyan shillings</p><button type="button" data-print>Print statement</button></div>
    <div class="summary-counts">
        <span>Invoiced · KSh {{ number_format($invoices->sum('amount_cents') / 100, 2) }}</span>
        <span>Received · KSh {{ number_format($invoices->sum(fn ($invoice) => $invoice->paidCents()) / 100, 2) }}</span>
        <span>Outstanding · KSh {{ number_format($invoices->sum(fn ($invoice) => $invoice->balanceCents()) / 100, 2) }}</span>
    </div>
    <section class="card">
        <h2>Provider invoices</h2>
        @forelse ($invoices as $invoice)
            <div class="line">
                <div>
                    <strong>{{ $invoice->reference }} · {{ $invoice->paymentStatus() }}</strong>
                    <p>Issued {{ $invoice->issued_on->format('j M Y') }} · Due {{ $invoice->due_on->format('j M Y') }}</p>
                    @foreach ($invoice->payments as $payment)
                        <p>{{ $payment->received_at->format('j M Y') }} · {{ $payment->method }} · KSh {{ number_format($payment->amount_cents / 100, 2) }} received</p>
                    @endforeach
                </div>
                <div><strong>KSh {{ number_format($invoice->amount_cents / 100, 2) }}</strong><p>Balance KSh {{ number_format($invoice->balanceCents() / 100, 2) }}</p></div>
            </div>
        @empty
            <p>No provider invoices issued for your connections.</p>
        @endforelse
    </section>
    <section class="card">
        <h2>Masterclass orders</h2>
        @forelse ($orders as $order)
            <div class="line">
                <div><strong>{{ config('masterclasses.plans.'.$order->plan.'.name') }}</strong><p>{{ ucfirst($order->status) }} · KSh {{ number_format($order->amount) }}</p></div>
                <a class="btn" href="{{ route($order->status === 'draft' ? 'masterclasses.review' : 'masterclasses.status', $order) }}">View order</a>
            </div>
        @empty
            <p>No masterclass orders yet.</p>
        @endforelse
    </section>
@else
    <section class="hero">
        <small class="eyebrow">Invite a parent</small>
        <h2>Share Child Development</h2>
        <p>This public link includes no family details. Copy it to share the program catalogue.</p>
        <div class="row">
            <input id="share-link" aria-label="Public program link" readonly value="{{ route('development.landing') }}">
            <button class="primary" type="button" data-copy>Copy link</button>
        </div>
        <p role="status" id="copy-status"></p>
    </section>
    <section class="card">
        <h2>Rewards activity</h2>
        <p>Referral tracking and rewards are unavailable. Sharing this link does not earn credit or commission.</p>
    </section>
@endif
