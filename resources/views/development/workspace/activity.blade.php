@if ($section === 'bookings')
    <div class="row">
        <p>{{ $upcoming->count() }} upcoming sessions · All times in East Africa Time</p>
        <a class="btn primary" href="{{ route('development.providers') }}">Find providers</a>
    </div>
    @foreach ($reports as $report)
        @if ($program = data_get($report->answers, 'programme_enquiry.programme'))
            <section class="card row">
                <div>
                    <h2>{{ config('development.programmes.'.$program.'.name', 'Program enquiry') }}</h2>
                    <p>{{ $children->find($report->development_child_id)->name }} · Enquiry only. Booking unconfirmed.</p>
                </div>
                <a class="btn" href="{{ route('development.enquiry', [$report, data_get($report->answers, 'programme_enquiry.requested_at') ? 'confirmation' : 'selection']) }}">Review enquiry</a>
            </section>
        @endif
    @endforeach
@elseif ($section === 'progress')
    <div class="split">
        @foreach ($children as $child)
            <section class="card">
                <h2>{{ $child->name }}</h2>
                <p>{{ $reports->where('development_child_id', $child->id)->count() }} submitted assessments · {{ $connections->where('development_child_id', $child->id)->where('status', 'Completed')->count() }} completed engagements</p>
                <a class="btn" href="{{ route('development.journey', $child) }}">Review journey</a>
            </section>
        @endforeach
    </div>
    <p>Rate completed engagements to give feedback on the support received.</p>
@else
    <p>Review each provider’s scope, session times and recorded session status.</p>
@endif
@forelse ($connections as $record)
    <article class="card" id="connection-{{ $record->id }}">
        <div class="row">
            <div><h2>{{ $record->child->name }} · {{ $record->provider->service }}</h2><p>{{ $record->provider->user->name }}</p></div>
            <span class="tag">{{ $record->status }}</span>
        </div>
        @if ($record->engagement_scope)
            <p>{{ $record->engagement_scope }}</p>
        @endif
        @if ($section === 'participation')
            @include('development.workspace.participation')
        @elseif ($section === 'progress')
            <p>{{ $record->appointments->where('status', 'Completed')->count() }} of {{ $record->appointments->count() }} sessions marked complete</p>
            @if (in_array($record->status, \App\Models\DevelopmentConnection::ENGAGEMENT_STATES, true) && $record->status !== 'Cancelled')
                <details @if ((int) old('engagement') === $record->id) open @endif>
                    <summary>Private progress notes ({{ count($record->family_progress_notes ?? []) }})</summary>
                    <form class="profile-edit" method="post" action="{{ route('development.workspace.notes', $record) }}">
                        @csrf
                        <input type="hidden" name="engagement" value="{{ $record->id }}">
                        <label>What has changed?<textarea name="observation" rows="3" maxlength="1000" required>{{ (int) old('engagement') === $record->id ? old('observation') : '' }}</textarea></label>
                        <label>Next step<input name="next_step" maxlength="300" value="{{ (int) old('engagement') === $record->id ? old('next_step') : '' }}"></label>
                        <button class="primary">Save note</button>
                    </form>
                    @foreach (array_reverse($record->family_progress_notes ?? []) as $note)
                        <div class="line"><div><strong>{{ $note['date'] }} EAT</strong><p>{{ $note['observation'] }}</p>
                            @if (!empty($note['next_step']))<p>Next step · {{ $note['next_step'] }}</p>@endif
                        </div></div>
                    @endforeach
                </details>
            @endif
            @if ($record->client_rating)
                <strong>Your rating · {{ $record->client_rating }} / 5</strong>
            @elseif ($record->status === 'Completed')
                <form class="row" method="post" action="{{ route('development.workspace.rate', $record) }}">
                    @csrf
                    <label>Rate this engagement
                        <select name="rating" required>
                            <option value="">Choose a rating</option>
                            @foreach (range(1, 5) as $score)
                                <option value="{{ $score }}">{{ $score }} / 5</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="primary">Submit rating</button>
                </form>
            @endif
        @else
            @include('development.workspace.sessions')
            <a class="btn" href="{{ route('development.workspace', ['participation', 'child' => $record->development_child_id]) }}#connection-{{ $record->id }}">Open participation</a>
            @if ($user->account_type === 'Family' && in_array($record->status, \App\Models\DevelopmentConnection::ENGAGEMENT_STATES, true))
                <a class="btn" href="{{ route('account.inbox.index') }}">Open conversations</a>
            @endif
        @endif
    </article>
@empty
    <section class="card"><h2>No provider connections yet</h2><p>Choose a program and review recommended providers for your child.</p><a class="btn" href="{{ route('development.workspace', 'programs') }}">Find a program</a></section>
@endforelse
