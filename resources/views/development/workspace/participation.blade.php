@php
    $tabs = [
        'overview' => 'Overview', 'objectives' => 'Development objectives', 'schedule' => 'Sessions & schedule',
        'resources' => 'Learning resources', 'activities' => 'Activities & assignments', 'support' => 'Coaching & support',
        'guidance' => 'Parent guidance', 'milestones' => 'Progress & milestones', 'completion' => 'Completion & next steps',
    ];
    $tab = is_string(request('tab')) && isset($tabs[request('tab')]) ? request('tab') : 'overview';
    $tasks = collect($record->family_progress_notes ?? [])->filter(fn ($note) => filled($note['next_step'] ?? null));
    $completed = $record->appointments->where('status', 'Completed')->count();
    $progressLink = route('development.workspace', ['progress', 'child' => $record->development_child_id]).'#connection-'.$record->id;
    $plan = $reports->first(fn ($report) => $report->development_child_id === $record->development_child_id && is_array(data_get($report->answers, 'development_sections')));
@endphp
@if (!in_array($record->status, \App\Models\DevelopmentConnection::ENGAGEMENT_STATES, true) || $record->status === 'Cancelled')
    <p>Participation is available after the provider accepts your request.</p>
    <a class="btn" href="{{ route('development.workspace', 'bookings') }}#connection-{{ $record->id }}">Review booking</a>
@else
    <nav class="tabs participation-tabs" aria-label="Participation for {{ $record->child->name }} with {{ $record->provider->service }}">
        @foreach ($tabs as $key => $label)
            <a class="btn {{ $key === $tab ? 'primary' : '' }}" href="{{ route('development.workspace', ['participation', 'child' => $record->development_child_id, 'tab' => $key]) }}#connection-{{ $record->id }}" @if ($key === $tab) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <h3>{{ $tabs[$tab] }}</h3>
    @switch($tab)
        @case('objectives')
            <p>{{ $record->engagement_scope ?: 'Agree on development goals with your provider.' }}</p>
            @if ($plan)<a class="btn" href="{{ route('development.report.plan', $plan) }}">Review the child’s development plan</a>@endif
            @break
        @case('schedule')
            @include('development.workspace.sessions')
            @break
        @case('resources')
            <a class="btn" href="{{ route('development.workspace', ['reports', 'child' => $record->development_child_id]) }}">Reports &amp; plans</a>
            @if ($user->account_type === 'Family')
                <a class="btn" href="{{ route('account.family.documents') }}">Family documents</a>
            @endif
            @break
        @case('activities')
            <p>Next steps from your private progress notes. Mark each one as you work through it together.</p>
            @forelse ($tasks as $number => $task)
                <div class="line">
                    <span>{{ $task['next_step'] }} · {{ ($task['completed'] ?? false) ? 'Completed' : 'To do' }}</span>
                    <form method="post" action="{{ route('development.workspace.activity', [$record, $number]) }}">
                        @csrf @method('PATCH')
                        <button name="completed" value="{{ ($task['completed'] ?? false) ? 0 : 1 }}">{{ ($task['completed'] ?? false) ? 'Reopen' : 'Mark complete' }}</button>
                    </form>
                </div>
            @empty
                <p>No activities added yet.</p>
            @endforelse
            <a class="btn" href="{{ $progressLink }}">Add a next step</a>
            @break
        @case('support')
            @can('use-institution-inbox')
                <a class="btn" href="{{ route('account.inbox.index') }}">Open conversations</a>
            @endcan
            <a class="btn" href="{{ route('development.workspace', 'support') }}">Contact support</a>
            @break
        @case('guidance')
            <p>Choose one activity together, check what your child found useful and record a next step.</p>
            <a class="btn" href="{{ route('development.workspace', 'learning-access') }}">Review learning access</a>
            <a class="btn" href="{{ route('parent-support') }}">Parent support</a>
            @break
        @case('completion')
            <p>{{ $record->engagement_completed_at ? 'Completed on '.$record->engagement_completed_at->format('j M Y') : 'Current status · '.$record->status }}</p>
            <a class="btn" href="{{ $progressLink }}">Progress &amp; feedback</a>
            <a class="btn" href="{{ route('development.workspace', ['programs', 'view' => 'catalogue']) }}">Explore another program</a>
            @break
        @default
            <div class="summary-counts">
                <span>{{ $completed }} of {{ $record->appointments->count() }} sessions completed</span>
                <span>{{ $tasks->where('completed', true)->count() }} of {{ $tasks->count() }} activities completed</span>
            </div>
            @if ($tab === 'milestones')
                @foreach ($tasks->where('completed', true) as $task)<p>✓ {{ $task['next_step'] }}</p>@endforeach
                <a class="btn" href="{{ $progressLink }}">Review progress notes</a>
            @else
                @include('development.workspace.sessions')
            @endif
    @endswitch
@endif
