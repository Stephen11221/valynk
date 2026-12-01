<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Notifications\InstitutionActivity;
use App\Services\InstitutionSessions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstitutionSettingsController extends Controller
{
    private const TABS = [
        'account' => 'Account Settings', 'organization' => 'Organization', 'roles' => 'Users & Roles',
        'preferences' => 'Preferences', 'security' => 'Security', 'integrations' => 'Integrations', 'billing' => 'Billing',
    ];

    private const SEARCH_OPTIONS = [
        ['Profile Information', 'account', 'profile', 'email phone account administrator contact'],
        ['Change Password', 'security', 'change-password', 'credentials reset sign-in'],
        ['Session Management', 'security', 'sessions', 'devices revoke sign out browser other sessions'],
        ['Organization Information', 'organization', 'organization-form', 'school address registration website contact'],
        ['Users & Roles', 'roles', 'settings-tab', 'administrator permissions staff team'],
        ['Notification Preferences', 'preferences', 'notification-preferences', 'alerts notification feeds'],
        ['Theme and Language', 'preferences', 'appearance', 'dark light system language display'],
        ['Two-Factor Authentication', 'security', 'two-factor', '2fa mfa verification authentication'],
        ['Integrations', 'integrations', 'settings-tab', 'connection external'],
        ['Billing', 'billing', 'settings-tab', 'subscriptions plan payments invoices'],
    ];

    public function index(Request $request, InstitutionSessions $sessions): View
    {
        $filters = $request->validate([
            'tab' => ['nullable', Rule::in(array_keys(self::TABS))],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $user = $request->user();
        $tab = $filters['tab'] ?? 'account';
        $tabs = self::TABS;
        $organization = $user->institution_organization ?? [];
        $theme = $user->institution_theme ?? 'light';
        $notificationPreferences = array_replace(
            array_fill_keys(array_keys(InstitutionActivity::PREFERENCES), true),
            $user->institution_notification_preferences ?? [],
        );
        $query = trim($filters['q'] ?? '');
        $matches = $query === '' ? [] : array_filter(
            self::SEARCH_OPTIONS,
            fn (array $item): bool => mb_stripos($item[0].' '.$item[3], $query) !== false,
        );
        $activeSessions = in_array($tab, ['account', 'security'], true) ? $sessions->list($request) : collect();
        $sessionManagement = $sessions->available();

        return view('account.institution-settings', compact(
            'user', 'filters', 'tab', 'tabs', 'organization', 'theme', 'notificationPreferences', 'query', 'matches', 'activeSessions', 'sessionManagement',
        ) + ['section' => 'settings']);
    }

    public function organization(Request $request): RedirectResponse
    {
        $details = $request->validateWithBag('organization', [
            'type' => ['nullable', 'string', 'max:100'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
        ]);
        $request->user()->forceFill(['institution_organization' => $details])->save();

        return $this->backTo('organization', 'Organization details updated.');
    }

    public function appearance(Request $request): RedirectResponse
    {
        $details = $request->validateWithBag('appearance', [
            'theme' => ['required', Rule::in(['light', 'dark', 'system'])],
        ]);
        $request->user()->forceFill(['institution_theme' => $details['theme']])->save();

        return back()->with('status', 'Theme updated.');
    }

    public function password(Request $request, InstitutionSessions $sessions): RedirectResponse
    {
        $details = $request->validateWithBag('changePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);
        DB::transaction(function () use ($request, $sessions, $details): void {
            $request->user()->update(['password' => $details['password']]);
            $sessions->revokeOthers($request);
        });
        $request->session()->regenerate(true);

        return back()->with('status', 'Your password was updated.');
    }

    public function revokeSession(Request $request, InstitutionSessions $sessions, string $handle): RedirectResponse
    {
        abort_unless($sessions->available(), 404);
        $request->validateWithBag('sessions', ['current_password' => ['required', 'current_password']]);
        abort_unless(DB::transaction(fn (): bool => $sessions->revoke($request, $handle)), 404);

        return $this->backTo('security', 'Session signed out.');
    }

    public function revokeOtherSessions(Request $request, InstitutionSessions $sessions): RedirectResponse
    {
        abort_unless($sessions->available(), 404);
        $request->validateWithBag('sessions', ['current_password' => ['required', 'current_password']]);
        DB::transaction(fn () => $sessions->revokeOthers($request));

        return $this->backTo('security', 'All other sessions were signed out.');
    }

    private function backTo(string $tab, string $status): RedirectResponse
    {
        return redirect()->route('account.institution.settings.index', ['tab' => $tab])->with('status', $status);
    }
}
