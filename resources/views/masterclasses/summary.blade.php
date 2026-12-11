<dl class="mc-summary">
    <div><dt>Package</dt><dd>{{ $plans[$plan]['name'] }}</dd></div>
    @if ($plan === 'group')
        <div><dt>Beneficiaries</dt><dd>{{ number_format($booking->details['beneficiaries']) }}</dd></div>
        <div><dt>Credits per beneficiary</dt><dd>{{ $booking->creditsForParticipant() }}</dd></div>
    @else
        <div><dt>Attendance</dt><dd>{{ $booking->details['attendance'] === 'live' ? 'Live attendance' : 'Watch recording' }}</dd></div>
        @if (filled($booking->details['guest_email'] ?? null))
            <div><dt>Gifted access</dt><dd>{{ $booking->details['guest_email'] }}</dd></div>
        @endif
    @endif
    <div><dt>Masterclass credits</dt><dd>{{ number_format($booking->credits) }}</dd></div>
    @if ($booking->standard_amount > $booking->amount)
        <div><dt>Standard investment</dt><dd>KSh {{ number_format($booking->standard_amount) }}</dd></div>
        <div><dt>Savings</dt><dd>KSh {{ number_format($booking->standard_amount - $booking->amount) }}</dd></div>
    @endif
    <div class="mc-total"><dt>{{ $booking->status === 'paid' ? 'Amount paid' : 'Total to pay' }}</dt><dd>KSh {{ number_format($booking->amount) }}</dd></div>
</dl>
