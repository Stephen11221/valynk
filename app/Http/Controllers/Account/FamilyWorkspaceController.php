<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\FamilyProfileRequest;
use App\Models\DevelopmentChild;
use App\Models\DevelopmentConnection;
use App\Models\MasterclassBooking;
use App\Models\ProviderInvoice;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FamilyWorkspaceController extends Controller
{
    public function show(Request $request, string $section = 'overview'): View
    {
        $user = $request->user();
        $titles = array_merge(...array_values(config('development.workspace_navigation')));
        abort_unless(isset($titles[$section]), 404);
        $panel = match ($section) {
            'overview' => 'overview',
            'children', 'learning-access', 'personal' => 'children',
            'programs', 'assessments', 'reports' => 'learning',
            'bookings', 'participation', 'progress' => 'activity',
            'subscription', 'payments', 'referrals' => 'commercial',
            default => 'account',
        };
        $data = [
            'section' => $section, 'title' => $titles[$section],
            'panel' => $panel, 'user' => $user,
        ];

        if (in_array($panel, ['overview', 'learning', 'activity'], true) || in_array($section, ['children', 'learning-access', 'safeguarding'], true)) {
            $children = DevelopmentChild::query()->where('user_id', $user->id)
                ->with(['assessments' => fn ($query) => $query->latest('id')])->orderBy('name')->get();
            $reports = $children->flatMap->assessments->whereNotNull('consented_at')->sortByDesc('consented_at');
            $data += compact('children', 'reports');
        }
        if (in_array($panel, ['learning', 'activity'], true)) {
            $data['profiles'] = $children;
            if ($request->filled('child')) {
                $selected = $children->find($request->integer('child'));
                abort_unless($selected, 404);
                $children = $children->only([$selected->id]);
                $reports = $reports->where('development_child_id', $selected->id);
                $data['children'] = $children;
                $data['reports'] = $reports;
            }
        }

        if (in_array($section, ['overview', 'learning-access', 'programs', 'bookings', 'participation', 'progress'], true)) {
            $connections = DevelopmentConnection::query()->where('user_id', $user->id)
                ->whereIn('development_child_id', $children->modelKeys())
                ->with(['provider.user', 'child', 'appointments'])->latest()->get();
            $upcoming = $connections->flatMap->appointments->where('status', 'Scheduled')
                ->filter(fn ($session): bool => $session->starts_at->isFuture())->sortBy('starts_at');
            $data += compact('connections', 'upcoming');
        }

        if (in_array($section, ['overview', 'payments', 'subscription', 'personal'], true)) {
            $data['orders'] = MasterclassBooking::query()->where('user_id', $user->id)->latest()->get();
        }
        if (in_array($section, ['overview', 'children', 'programs', 'assessments'], true)) {
            $catalogue = SitePage::familyPrograms();
            $solution = $request->query('solution');
            abort_if($solution !== null && (! is_string($solution) || ! isset($catalogue[$solution])), 404);
            $data += compact('catalogue', 'solution');
        }
        if ($section === 'payments') {
            $data['invoices'] = ProviderInvoice::query()->whereIn('development_connection_id',
                DevelopmentConnection::query()->select('id')->where('user_id', $user->id)
            )->with('payments')->latest('issued_on')->get();
        }
        if ($section === 'notifications') {
            $data['notifications'] = ($request->boolean('unread') ? $user->unreadNotifications() : $user->notifications())
                ->paginate(15)->withQueryString();
            $data['replies'] = $user->supportMessages()->where('sender_id', '!=', $user->id)->latest()->limit(5)->get();
        }

        return view('development.workspace.index', $data);
    }

    public function storeChild(FamilyProfileRequest $request): RedirectResponse
    {
        $child = DB::transaction(function () use ($request): DevelopmentChild {
            $child = new DevelopmentChild;
            $child->user_id = $request->user()->id;
            $child->solution = $request->validated('solution');
            $this->saveProfile($request, $child);
            if ($child->solution === 'performance-confidence') {
                $child->assessments()->create(['answers' => ['development_sections' => []], 'step' => 1]);
            }

            return $child;
        });

        return to_route('development.workspace', ['assessments', 'child' => $child->id])
            ->with('status', 'Child profile saved. You can start the assessment now or return later.');
    }

    private function saveProfile(FamilyProfileRequest $request, DevelopmentChild $child): void
    {
        $child->fill($request->safe()->only(['name', 'grade', 'school', 'support_notes']));
        $child->age = $request->date('birth_date')->age;
        $child->learning_profile = $request->safe()->only(['birth_date', 'country', 'relationship', 'education', 'curriculum', 'language'])
            + ['guardian_confirmed_at' => now()->toIso8601String()];
        $child->save();
    }

    public function updateProfile(FamilyProfileRequest $request, int $child): RedirectResponse
    {
        $profile = DevelopmentChild::query()->where('user_id', $request->user()->id)->whereNotNull('learning_profile')->findOrFail($child);
        $this->saveProfile($request, $profile);

        return to_route('development.workspace', 'children')->with('status', 'Child profile updated.');
    }

    public function updateChild(Request $request, int $child): RedirectResponse
    {
        $profile = DevelopmentChild::query()->where('user_id', $request->user()->id)->whereNull('learning_profile')->findOrFail($child);
        $profile->update($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'age' => ['required', 'integer', 'between:5,25'],
            'grade' => ['required', 'string', 'max:60'],
            'school' => ['nullable', 'string', 'max:150'],
        ]));

        return to_route('development.workspace', 'children')->with('status', 'Child profile updated.');
    }

    public function rate(Request $request, int $connection): RedirectResponse
    {
        $engagement = DevelopmentConnection::query()->whereKey($connection)
            ->where('user_id', $request->user()->id)->where('status', 'Completed')->whereNull('client_rating');
        $rating = $request->validate(['rating' => ['required', 'integer', 'between:1,5']]);
        abort_unless($engagement->update(['client_rating' => $rating['rating']]) === 1, 404);

        return to_route('development.workspace', 'progress')->with('status', 'Your rating has been saved.');
    }

    public function readNotification(Request $request, string $notification): RedirectResponse
    {
        $request->user()->notifications()->findOrFail($notification)->markAsRead();

        return back()->with('status', 'Notification marked as read.');
    }

    public function readNotifications(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return to_route('development.workspace', 'notifications')->with('status', 'All notifications marked as read.');
    }
}
