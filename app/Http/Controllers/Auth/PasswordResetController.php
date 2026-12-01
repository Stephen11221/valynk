<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function requestForm(): View
    {
        return view('auth.forgot-password', $this->pageCopy());
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::sendResetLink($request->only('email'));

        return back()->with('status', 'If this email has an account, a password reset link has been sent.');
    }

    public function resetForm(string $token, Request $request): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ] + $this->pageCopy());
    }

    /** @return array{copy: array<string, array<string, string|null>>, sharedCopy: array<string, array<string, string|null>>} */
    private function pageCopy(): array
    {
        $pages = SitePage::query()->whereIn('slug', ['home', 'login'])->get()->keyBy('slug');

        return [
            'copy' => ($pages->get('login') ?? new SitePage(['slug' => 'login']))->publicCopy(),
            'sharedCopy' => ($pages->get('home') ?? new SitePage(['slug' => 'home']))->publicCopy(),
        ];
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $status = Password::reset($data, function (User $user, string $password): void {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
        }

        return redirect()->route('login')->with('status', 'Password reset. You can log in now.');
    }
}
