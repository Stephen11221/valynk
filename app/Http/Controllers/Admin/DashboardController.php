<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterclassBooking;
use App\Models\OrganisationRequest;
use App\Models\SchoolProgrammeRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const ACCOUNT_TYPES = ['Individual', 'Family', 'Provider', 'Institution', 'Partner / Other', 'Admin'];

    public function index(): View
    {
        $accounts = User::query()
            ->selectRaw('account_type, count(*) as total')
            ->groupBy('account_type')
            ->pluck('total', 'account_type');

        return view('admin.dashboard', [
            'accounts' => $accounts,
            'schoolRequests' => SchoolProgrammeRequest::query()->where('status', 'submitted')->count(),
            'organisationRequests' => OrganisationRequest::query()->where('status', 'submitted')->count(),
            'pendingPayments' => MasterclassBooking::query()->where('status', 'pending')->count(),
        ]);
    }

    /**
     * Manage all registered user accounts.
     */
    public function users(Request $request): View
    {
        $role = $request->query('role', 'all');
        $search = $request->query('search', '');

        $accountTypes = self::ACCOUNT_TYPES;

        abort_unless($role === 'all' || in_array(ucfirst($role), $accountTypes, true), 404);

        $users = User::query()
            ->when($role !== 'all', fn ($query) => $query->where('account_type', ucfirst($role)))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->latest()
            ->get();

        return view('admin.users', [
            'users' => $users,
            'currentRole' => $role,
            'search' => $search,
            'accountTypes' => $accountTypes,
            'accountCounts' => User::query()
                ->selectRaw('account_type, count(*) as total')
                ->groupBy('account_type')
                ->pluck('total', 'account_type'),
        ]);
    }

    public function editUser(User $user): View
    {
        return view('admin.users-edit', [
            'user' => $user,
            'accountTypes' => self::ACCOUNT_TYPES,
        ]);
    }

    public function createUser(): View
    {
        return view('admin.users-create', ['accountTypes' => self::ACCOUNT_TYPES]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:30'],
            'account_type' => ['required', Rule::in(self::ACCOUNT_TYPES)],
            'location' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $user = new User($validated);
        $user->forceFill(['is_admin' => $validated['account_type'] === 'Admin'])->save();

        return redirect()
            ->route('admin.users')
            ->with('status', "{$user->name}'s account was created.");
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:30'],
            'account_type' => ['required', Rule::in(self::ACCOUNT_TYPES)],
            'location' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        if ($user->is(auth()->user()) && $validated['account_type'] !== 'Admin') {
            throw ValidationException::withMessages([
                'account_type' => 'You cannot remove your own administrator access.',
            ]);
        }

        $user->fill($validated)->forceFill(['is_admin' => $validated['account_type'] === 'Admin'])->save();

        return redirect()
            ->route('admin.users')
            ->with('status', "{$user->name}'s account was updated.");
    }
}
