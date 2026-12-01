<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\ProviderActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $request->session()->regenerate();
        $user = $request->user();
        if ($user->can('manage-provider') && ($user->providerProfile?->business['login_alerts'] ?? false)) {
            $user->notify(new ProviderActivity('system', 'Successful sign-in to your account', route('account.provider.section', 'settings')));
        }

        if (! $request->user()->is_admin) {
            $intendedPath = parse_url((string) $request->session()->get('url.intended'), PHP_URL_PATH);
            if (is_string($intendedPath) && str_starts_with($intendedPath, '/admin')) {
                $request->session()->forget('url.intended');
            }
        }

        return redirect()->intended($request->user()->is_admin ? route('admin.dashboard') : route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
