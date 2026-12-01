<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\InstitutionActivity;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstitutionNotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'month' => ['nullable', 'date_format:Y-m'],
            'tab' => ['nullable', Rule::in(['unread', 'important', 'announcement', 'system'])],
            'category' => ['nullable', Rule::in(array_keys(InstitutionActivity::CATEGORIES))],
            'per_page' => ['nullable', Rule::in([10, 25, 50])],
        ]);
        $records = $this->records($user);
        if ($month = $filters['month'] ?? null) {
            $start = CarbonImmutable::parse($month.'-01', 'Africa/Nairobi');
            $records->where('created_at', '>=', $start->utc())->where('created_at', '<', $start->addMonth()->utc());
        }
        $total = (clone $records)->count();
        $unread = (clone $records)->whereNull('read_at')->count();
        $important = (clone $records)->where('data->important', true)->count();
        $categories = (clone $records)->toBase()->select('data->category as category')->selectRaw('COUNT(*) AS total')
            ->groupBy('data->category')->pluck('total', 'category');

        match ($filters['tab'] ?? '') {
            'unread' => $records->whereNull('read_at'),
            'important' => $records->where('data->important', true),
            'announcement', 'system' => $records->where('data->category', $filters['tab']),
            default => $records,
        };
        if (filled($filters['category'] ?? null)) {
            $records->where('data->category', $filters['category']);
        }
        if (filled($filters['q'] ?? null)) {
            $search = '%'.$filters['q'].'%';
            $records->where(fn (Builder $query): Builder => $query->whereLike('data->title', $search)
                ->orWhereLike('data->description', $search));
        }
        $notifications = $records->latest()->orderByDesc('id')->paginate((int) ($filters['per_page'] ?? 10))->appends($filters);
        $preferences = $this->preferencesFor($user);

        return view('account.institution-notifications', compact(
            'user', 'filters', 'total', 'unread', 'important', 'categories', 'notifications', 'preferences',
        ) + ['section' => 'notifications']);
    }

    public function open(Request $request, string $notification): RedirectResponse
    {
        $record = $this->records($request->user())->findOrFail($notification);
        $record->markAsRead();
        $path = $record->data['url'] ?? '';
        if (! str_starts_with($path, '/dashboard/institution/')) {
            return redirect()->route('account.institution.notifications.index');
        }

        return redirect()->to($path);
    }

    public function update(Request $request, string $notification): RedirectResponse
    {
        $record = $this->records($request->user())->findOrFail($notification);
        $action = $request->validate(['action' => ['required', Rule::in(['read', 'unread', 'important', 'unimportant'])]])['action'];
        match ($action) {
            'read' => $record->markAsRead(),
            'unread' => $record->markAsUnread(),
            'important', 'unimportant' => $record->update(['data->important' => $action === 'important']),
        };

        return back();
    }

    public function markAll(Request $request): RedirectResponse
    {
        $this->records($request->user())->whereNull('read_at')->update(['read_at' => now()]);

        return redirect()->route('account.institution.notifications.index')->with('status', 'All notifications marked as read.');
    }

    public function settings(Request $request): View
    {
        $user = $request->user();
        $preferences = $this->preferencesFor($user);

        return view('account.institution-notification-settings', compact('user', 'preferences') + ['section' => 'notifications']);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (array_keys(InstitutionActivity::PREFERENCES) as $category) {
            $rules[$category] = ['required', 'boolean'];
        }

        $user = $request->user();
        $user->forceFill(['institution_notification_preferences' => array_map(
            static fn ($value): bool => (bool) $value, $request->validate($rules),
        )])->save();

        return redirect()->route('account.institution.notifications.settings')->with('status', 'Notification settings saved.');
    }

    /** @return Builder<DatabaseNotification> */
    private function records(User $user): Builder
    {
        return $user->notifications()->getQuery()->reorder()->where('type', InstitutionActivity::class);
    }

    /** @return array<string, bool> */
    private function preferencesFor(User $user): array
    {
        return array_replace(array_fill_keys(array_keys(InstitutionActivity::PREFERENCES), true), $user->institution_notification_preferences ?? []);
    }
}
