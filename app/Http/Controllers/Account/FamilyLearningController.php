<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\DevelopmentConnection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FamilyLearningController extends Controller
{
    private function owned(Request $request, int $connection): Builder
    {
        return DevelopmentConnection::query()->whereKey($connection)
            ->where('user_id', $request->user()->id)
            ->whereRelation('child', 'user_id', $request->user()->id);
    }

    public function access(Request $request, int $connection): RedirectResponse
    {
        $request->validate(['enabled' => ['required', 'boolean']]);
        $enabled = $request->boolean('enabled');
        $query = $this->owned($request, $connection);
        if ($enabled) {
            $query->whereIn('status', DevelopmentConnection::SCHEDULABLE_STATES);
        }
        abort_unless($query->update(['learning_enabled_at' => $enabled ? now() : null]), 404);

        return to_route('development.workspace', 'learning-access')->with('status', $enabled ? 'Learning view enabled.' : 'Learning view revoked.');
    }

    public function show(Request $request, int $connection): View
    {
        $record = $this->owned($request, $connection)->whereNotNull('learning_enabled_at')
            ->whereIn('status', DevelopmentConnection::SCHEDULABLE_STATES)
            ->with(['provider', 'child', 'appointments' => fn ($query) => $query->whereIn('status', ['Scheduled', 'Completed'])->orderBy('starts_at')])
            ->firstOrFail();

        return view('development.workspace.learner', compact('record'));
    }

    public function completeActivity(Request $request, int $connection, int $activity): RedirectResponse
    {
        $request->validate(['completed' => ['required', 'boolean']]);
        DB::transaction(function () use ($request, $connection, $activity): void {
            $record = $this->owned($request, $connection)
                ->whereIn('status', array_merge(DevelopmentConnection::SCHEDULABLE_STATES, ['Completed', 'On Hold']))
                ->lockForUpdate()->firstOrFail();
            $notes = $record->family_progress_notes ?? [];
            abort_if(blank($notes[$activity]['next_step'] ?? null), 404);
            $notes[$activity]['completed'] = $request->boolean('completed');
            $record->family_progress_notes = $notes;
            $record->save();
        });

        return to_route('development.workspace', ['participation', 'tab' => 'activities'])
            ->withFragment('connection-'.$connection)->with('status', 'Activity updated.');
    }

    public function store(Request $request, int $connection): RedirectResponse
    {
        $data = $request->validate([
            'observation' => ['required', 'string', 'max:1000'],
            'next_step' => ['nullable', 'string', 'max:300'],
        ]);
        DB::transaction(function () use ($request, $connection, $data): void {
            $record = $this->owned($request, $connection)
                ->whereIn('status', array_merge(DevelopmentConnection::SCHEDULABLE_STATES, ['Completed', 'On Hold']))
                ->lockForUpdate()->firstOrFail();
            $notes = $record->family_progress_notes ?? [];
            $notes[] = ['date' => now('Africa/Nairobi')->format('j M Y, H:i')] + $data;
            $record->family_progress_notes = $notes;
            $record->save();
        });

        return to_route('development.workspace', 'progress')->withFragment('connection-'.$connection)->with('status', 'Progress note saved.');
    }
}
