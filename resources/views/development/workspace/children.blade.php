@if ($section === 'personal')
    <section class="hero">
        <small class="eyebrow">Parent &amp; adult support</small>
        <h2>Make time for your own development</h2>
        <p>Explore parent workshops and personal support separately from your children’s assessments.</p>
        <a class="btn primary" href="{{ route('parent-support') }}">Explore support</a>
    </section>
    <div class="split">
        <section class="card"><h2>Masterclasses &amp; webinars</h2><p>Browse available topics and upcoming sessions.</p><a class="btn" href="{{ route('masterclasses.index') }}">View masterclasses</a></section>
        <section class="card"><h2>My learning</h2><p>{{ $orders->count() }} masterclass orders in your account.</p><a class="btn" href="{{ route('masterclasses.dashboard') }}">Manage bookings</a></section>
    </div>
@else
    <div class="row">
        <p>{{ $section === 'children' ? 'Manage profiles and continue each child’s assessment.' : 'Enable a supervised view for each confirmed program. Stay with your child while using your signed-in account.' }}</p>
        <a class="btn primary" href="{{ route('development.workspace', ['children', 'add' => 1, 'solution' => $solution ?? null]) }}">+ Add a child</a>
    </div>
    @if ($section === 'children' && (request()->boolean('add') || old('profile_id') === 'new'))
        <section class="card">
            <h2>Add a child</h2>
            @include('development.workspace.profile', ['profile' => null])
        </section>
    @endif
    @if ($section === 'children' && $children->isNotEmpty())
        <div class="row">
            <h2>Child profiles · {{ $children->count() }}</h2>
            <input type="search" aria-label="Search children" placeholder="Search by child or school" data-profile-search>
        </div>
        <p role="status" data-no-profiles hidden>No matching profiles.</p>
    @endif
    <div class="split">
        @forelse ($children as $child)
            @php($latest = $child->assessments->first())
            <article class="card" data-profile-name="{{ $child->name }} {{ $child->school }}">
                <div class="row">
                    <h2>{{ $child->name }}</h2>
                    <span class="tag">{{ $section === 'learning-access' ? 'Parent managed' : ($latest?->consented_at ? 'Report ready' : 'Assessment pending') }}</span>
                </div>
                @if ($section === 'children')
                    <p>Age {{ $child->age }} · {{ $child->grade }} @if ($child->school) · {{ $child->school }} @endif</p>
                    @if ($child->learning_profile)
                        <p>{{ $child->learning_profile['curriculum'] }} · {{ $child->learning_profile['language'] }}</p>
                        <details @if ((int) old('profile_id') === $child->id) open @endif>
                            <summary>Edit profile</summary>
                            @include('development.workspace.profile', ['profile' => $child])
                        </details>
                    @else
                    @php($editing = (int) old('editing') === $child->id)
                    <details @if ($editing) open @endif>
                        <summary>Edit profile</summary>
                        <form class="profile-edit" action="{{ route('development.workspace.child', $child) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="editing" value="{{ $child->id }}">
                            <label>Name<input name="name" maxlength="120" required value="{{ $editing ? old('name') : $child->name }}"></label>
                            <label>Age<input name="age" type="number" min="5" max="25" required value="{{ $editing ? old('age') : $child->age }}"></label>
                            <label>Grade<input name="grade" maxlength="60" required value="{{ $editing ? old('grade') : $child->grade }}"></label>
                            <label>School<input name="school" maxlength="150" value="{{ $editing ? old('school') : $child->school }}"></label>
                            <button class="primary">Save profile</button>
                        </form>
                    </details>
                    @endif
                @elseif ($latest?->consented_at && is_array(data_get($latest->answers, 'development_sections')))
                    <p>Use the suggested activities in your child’s development plan.</p>
                    <a class="btn" href="{{ route('development.report.plan', $latest) }}">Open learning plan</a>
                @else
                    <p>Review your child’s assessment and suggested next steps together.</p>
                @endif
                @if ($section === 'learning-access')
                    @forelse ($connections->where('development_child_id', $child->id)->whereIn('status', \App\Models\DevelopmentConnection::SCHEDULABLE_STATES) as $record)
                        <div class="line">
                            <strong>{{ $record->provider->service }}</strong>
                            @if ($record->learning_enabled_at)
                                <a class="btn primary" href="{{ route('development.workspace.learner', $record) }}">Open learning view</a>
                            @endif
                            <form method="post" action="{{ route('development.workspace.access', $record) }}">
                                @csrf @method('PATCH')
                                <button name="enabled" value="{{ $record->learning_enabled_at ? 0 : 1 }}">{{ $record->learning_enabled_at ? 'Revoke access' : 'Enable learning view' }}</button>
                            </form>
                        </div>
                    @empty
                        <p>No active programs for this child yet.</p>
                    @endforelse
                @endif
                @if ($latest?->consented_at)
                    <a class="btn primary" href="{{ route('development.matches', $latest) }}">Find programs</a>
                @else
                    <a class="btn primary" href="{{ route('development.journey', $child) }}">{{ $latest ? 'Continue' : 'Start' }} assessment</a>
                @endif
            </article>
        @empty
            <section class="card"><h2>No profiles yet</h2><p>Add your first child to see their learning journey here.</p></section>
        @endforelse
    </div>
@endif
