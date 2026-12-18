<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FamilyAccessController extends Controller
{
    public function show(Request $request, string $solution): View|RedirectResponse
    {
        $program = SitePage::familyPrograms()[$solution] ?? null;
        abort_unless($program, 404);

        if ($request->user()) {
            if (! $request->user()->can('use-family-workspace')) {
                return to_route('dashboard');
            }

            return to_route('development.workspace', ['overview', 'solution' => $solution]);
        }

        $request->session()->put('url.intended', route('development.family.access', $solution));

        return view('development.workspace.access', [
            'solution' => $solution,
            'program' => $program,
            'signIn' => $request->query('step') === 'login',
        ]);
    }

    public function store(Request $request, string $solution): RedirectResponse
    {
        abort_unless(isset(SitePage::familyPrograms()[$solution]), 404);
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'location' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'terms' => ['accepted'],
        ]);
        User::create([
            'account_type' => 'Family',
            'name' => $data['first_name'].' '.$data['last_name'],
            'location' => $data['location'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        return to_route('development.family.access', [$solution, 'step' => 'login'])
            ->with('status', 'Your family account is ready. Sign in to continue.')
            ->withInput(['email' => $data['email']]);
    }
}
