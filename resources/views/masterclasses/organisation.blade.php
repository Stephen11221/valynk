<div class="mc-stats" id="impact">
    @foreach ([
        ['users', $group?->details['beneficiaries'] ?? 0, 'Beneficiaries allocated'],
        ['layer-group', $group?->credits ?? 0, 'Total package credits'],
        ['circle-play', $used, 'Credits used'],
        ['user-check', $participating, 'Active participants'],
        ['wallet', $group?->isActive() ? $group->credits - $used : 0, 'Credits remaining'],
    ] as [$icon, $value, $label])
        <div class="mc-card"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><div><strong>{{ number_format($value) }}</strong><span>{{ $label }}</span></div></div>
    @endforeach
</div>
<div class="mc-grid mc-two">
    <section class="mc-card" id="sponsorship">
        <div class="mc-panel-heading"><h2>My Sponsorship</h2>@if ($group)<span class="mc-pill">{{ $group->isActive() ? 'Active' : ($group->status === 'paid' ? 'Expired' : 'Pending') }}</span>@endif</div>
        @if ($groups->count() > 1)
            <form method="get" action="{{ route('masterclasses.dashboard') }}" class="mc-actions">
                <input type="hidden" name="view" value="organisation">
                <label>Choose sponsorship <select name="sponsorship">@foreach ($groups as $option)<option value="{{ $option->id }}" @selected($group->id === $option->id)>{{ $option->details['organisation'] }} · {{ $option->created_at->format('j M Y') }}</option>@endforeach</select></label>
                <button type="submit" class="mc-button mc-outline">View</button>
            </form>
        @endif
        @if ($group)
            <dl class="mc-summary">
                <div><dt>Package</dt><dd>Group Impact Pass</dd></div>
                <div><dt>Organisation</dt><dd>{{ $group->details['organisation'] }}</dd></div>
                <div><dt>Beneficiaries</dt><dd>{{ number_format($group->details['beneficiaries']) }}</dd></div>
                <div><dt>Credits per beneficiary</dt><dd>{{ $group->creditsForParticipant() }}</dd></div>
                @if ($group->expires_at)<div><dt>Valid until</dt><dd>{{ $group->expires_at->timezone('Africa/Nairobi')->format('j M Y') }}</dd></div>@endif
            </dl>
            @if ($group->isActive())
                <div class="mc-card mc-success">@include('masterclasses.sponsor-access', ['sponsor' => $group])</div>
            @else
                <a class="mc-button mc-outline" href="{{ route('masterclasses.status', $group) }}">View Sponsorship Status</a>
            @endif
        @else
            <p>Sponsor masterclass credits for your parents, employees or members.</p><a class="mc-button" href="{{ route('masterclasses.details', [array_key_first($sessions), 'group']) }}">Get a Group Impact Pass</a>
        @endif
    </section>
    <section class="mc-card mc-tint">
        <h2>Beneficiary Engagement</h2>
        @if ($group)
            @php($usagePercent = (int) round($used * 100 / $group->credits))
            <dl class="mc-summary">
                <div><dt>Active participants</dt><dd>{{ number_format($participating) }}</dd></div>
                <div><dt>Registered, not started</dt><dd>{{ number_format($registered - $participating) }}</dd></div>
                <div><dt>Places unclaimed</dt><dd>{{ number_format($group->details['beneficiaries'] - $registered) }}</dd></div>
            </dl>
            <label class="mc-progress">Credit utilisation · {{ $usagePercent }}%<progress max="{{ $group->credits }}" value="{{ $used }}">{{ $usagePercent }}%</progress></label>
        @else
            <p>Participation and credit use will appear after a sponsorship is activated.</p>
        @endif
        <div class="mc-actions"><a class="mc-button mc-outline" href="{{ route('masterclasses.index') }}">Explore Masterclasses</a></div>
    </section>
</div>
@if ($beneficiaries)
    <section class="mc-card" id="beneficiaries">
        <h2>Beneficiaries</h2>
        <dl class="mc-summary">
            @forelse ($beneficiaries as $beneficiary)
                <div><dt>{{ $beneficiary->name }}</dt><dd>{{ \Illuminate\Support\Carbon::parse($beneficiary->created_at)->timezone('Africa/Nairobi')->format('j M Y') }}</dd></div>
            @empty
                <div><dt>No registrations yet</dt></div>
            @endforelse
        </dl>
        {{ $beneficiaries->withQueryString()->fragment('beneficiaries')->links() }}
    </section>
@endif
