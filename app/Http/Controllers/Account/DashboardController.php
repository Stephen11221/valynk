<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\DevelopmentChild;
use App\Models\DevelopmentConnection;
use App\Models\SitePage;
use App\Models\User;
use App\Services\InstitutionSessions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const DASHBOARD_VIEWS = [
        'Individual' => 'account.individual-dashboard',
        'Family' => 'account.family-dashboard',
        'Provider' => 'account.provider-dashboard',
        'Institution' => 'account.institution-dashboard',
        'Partner / Other' => 'account.dashboard',
    ];

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $user->load('providerProfile');

        if ($user->account_type === 'Institution') {
            return $this->institutionPortal($user, 'overview');
        }

        if ($user->account_type === 'Provider') {
            $profile = $user->providerProfile;
            $providerConnections = DevelopmentConnection::query()->where('provider_profile_id', $profile?->id);
            $connections = (clone $providerConnections)->latest()->orderByDesc('id')->limit(5)->get(['id', 'status', 'created_at']);
            $statusCounts = $providerConnections->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')->orderByDesc('total')->pluck('total', 'status');

            return view('account.provider-dashboard', compact('user', 'profile', 'connections', 'statusCounts'));
        }

        $dashboardView = self::DASHBOARD_VIEWS[$user->account_type] ?? 'account.dashboard';
        $dashboardData = ['user' => $user];
        if (in_array($dashboardView, ['account.dashboard', 'account.family-dashboard'], true)) {
            $dashboardData += $this->familyData($user);
        }

        return view($dashboardView, $dashboardData);
    }

    public function section(Request $request, string $page): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        abort_unless(in_array($user->account_type, ['Family', 'Partner / Other'], true), 403);
        abort_unless(in_array($page, ['assessments', 'payments', 'progress', 'settings', 'help'], true), 404);

        return view('account.sections', ['user' => $user, 'page' => $page] + $this->familyData($user));
    }

    public function institutionSection(Request $request, string $section): View|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->can('manage-institution'), 403);
        abort_unless(in_array($section, ['payments'], true), 404);

        return $this->institutionPortal($user, $section);
    }

    private function institutionPortal(User $user, string $section): View
    {
        $supportMessages = $user->supportMessages()->with('sender')->latest()->limit(3)->get();
        $supportMessageCount = $user->supportMessages()->count();

        $studentCount = $section === 'overview' ? $user->institutionStudents()->count() : null;

        return view('account.institution-portal', compact('user', 'section', 'supportMessages', 'supportMessageCount', 'studentCount'));
    }

    /** @return array<string, mixed> */
    private function familyData(User $user): array
    {
        $children = DevelopmentChild::query()->where('user_id', $user->id)->with('assessments')->latest()->get();
        $connections = DevelopmentConnection::query()->where('user_id', $user->id)
            ->whereHas('child', fn (Builder $query) => $query->where('user_id', $user->id))
            ->with(['provider.user', 'child'])->latest()->limit(5)->get();
        $selectedChild = $children->first();
        $latestAssessment = $selectedChild?->assessments->sortByDesc('id')->first();
        $assessmentProgress = $latestAssessment?->consented_at ? 100 : min(100, max(0, (($latestAssessment?->step ?? 1) - 1) * 25));
        $solutionPage = SitePage::query()->where('slug', 'solutions')->first();
        $solutions = ($solutionPage ?? new SitePage)->solutionDetails();
        $selectedSolution = $solutions[$selectedChild?->solution ?? 'performance-confidence'] ?? null;
        $publishedSolutions = $solutionPage && ! $solutionPage->is_published ? [] : array_filter($solutions, fn (array $solution): bool => $solution['is_published']);

        return compact('children', 'connections', 'selectedChild', 'latestAssessment', 'assessmentProgress', 'selectedSolution', 'publishedSolutions');
    }

    public function edit(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->is_admin) {
            return redirect()->route('admin.users.edit', $user);
        }

        return view('account.profile', ['user' => $user->load('providerProfile')]);
    }

    public function update(Request $request, InstitutionSessions $sessions): RedirectResponse
    {
        $user = $request->user();
        abort_if($user->is_admin, 403);
        $emailChanged = strcasecmp((string) $request->input('email'), $user->email) !== 0;
        $passwordChanged = filled($request->input('password'));

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:100'],
            'current_password' => [Rule::requiredIf($emailChanged || $passwordChanged), 'nullable', 'current_password'],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ];
        if ($user->account_type === 'Provider') {
            $rules['service'] = ['required', 'string', 'max:255'];
            $rules['category'] = ['required', 'string', 'max:255'];
        }
        $data = $request->validate($rules);

        $revokeSessions = $user->account_type === 'Institution' && $passwordChanged;
        DB::transaction(function () use ($data, $emailChanged, $user, $revokeSessions, $request, $sessions): void {
            $updates = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'location' => $data['location'] ?? null,
            ];
            if (filled($data['password'] ?? null)) {
                $updates['password'] = $data['password'];
            }
            $user->update($updates);
            if ($emailChanged) {
                $user->forceFill(['email_verified_at' => null])->save();
            }
            if ($user->account_type === 'Provider') {
                $user->providerProfile()->updateOrCreate([], [
                    'service' => $data['service'],
                    'category' => $data['category'],
                ]);
            }
            if ($revokeSessions) {
                $sessions->revokeOthers($request);
            }
        });

        if ($revokeSessions) {
            $request->session()->regenerate(true);
        }

        return redirect()->route('dashboard')->with('status', 'Your profile was updated.');
    }
}
