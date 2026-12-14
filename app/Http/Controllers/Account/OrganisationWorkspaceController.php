<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\MasterclassBooking;
use App\Models\OrganisationProfile;
use App\Models\OrganisationRequest;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganisationWorkspaceController extends Controller
{
    public function landing(): View
    {
        $home = SitePage::query()->firstWhere('slug', 'home') ?? new SitePage(['slug' => 'home']);

        return view('organisations', ['sharedCopy' => $home->publicCopy()]);
    }

    public function overview(Request $request): View|RedirectResponse
    {
        $profile = $this->profile($request);
        if (! $profile) {
            return redirect()->route('organisations.profile.edit');
        }

        $totals = $profile->requests()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $records = $profile->requests()->latest()->limit(5)->get();

        return view('account.organisation-overview', compact('profile', 'records', 'totals'));
    }

    public function editProfile(Request $request): View
    {
        return view('account.organisation-profile', [
            'profile' => $this->profile($request),
            'types' => OrganisationProfile::TYPES,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::in(OrganisationProfile::TYPES)],
            'location' => ['required', 'string', 'max:120'],
            'contact_email' => ['required', 'email', 'max:255'],
        ]);

        $request->user()->organisationProfile()->updateOrCreate([], $data);

        return redirect()->route('organisations.workspace')->with('status', 'Organisation profile saved.');
    }

    public function module(Request $request, string $module): View|RedirectResponse
    {
        $settings = $this->moduleSettings($module);
        $profile = $this->profile($request);
        if (! $profile) {
            return redirect()->route('organisations.profile.edit');
        }
        $filters = $request->validate(['status' => ['nullable', Rule::in(array_keys(OrganisationRequest::STATUSES))]]);
        $status = $filters['status'] ?? null;
        $records = $profile->requests()->where('module', $module)
            ->when($status, fn ($query) => $query->where('status', $status))->latest()->paginate(12)->withQueryString();

        return view('account.organisation-requests', compact('settings', 'module', 'records', 'status'));
    }

    public function create(Request $request, string $module): View|RedirectResponse
    {
        $settings = $this->moduleSettings($module);
        if (! $this->profile($request)) {
            return redirect()->route('organisations.profile.edit');
        }

        return view('account.organisation-request-form', ['record' => new OrganisationRequest, 'module' => $module, 'settings' => $settings]);
    }

    public function store(Request $request, string $module): RedirectResponse
    {
        $settings = $this->moduleSettings($module);
        $profile = $request->user()->organisationProfile()->firstOrFail();
        $record = $profile->requests()->create($this->validatedDraft($request, $settings) + ['module' => $module]);

        return redirect()->route('organisations.requests.show', $record)->with('status', 'Draft created.');
    }

    public function show(Request $request, string $record): View
    {
        $record = $this->ownedRecord($request, $record);

        return view('account.organisation-request-details', ['record' => $record, 'settings' => $this->moduleSettings($record->module)]);
    }

    public function edit(Request $request, string $record): View
    {
        $record = $this->ownedRecord($request, $record);
        abort_unless($record->status === 'draft', 409);

        return view('account.organisation-request-form', ['record' => $record, 'module' => $record->module, 'settings' => $this->moduleSettings($record->module)]);
    }

    public function update(Request $request, string $record): RedirectResponse
    {
        $record = $this->ownedRecord($request, $record);
        $data = $this->validatedDraft($request, $this->moduleSettings($record->module));
        $updated = $record->newQuery()->whereKey($record->id)->where('status', 'draft')->update($data);
        abort_unless($updated || $record->refresh()->status === 'draft', 409);

        return redirect()->route('organisations.requests.show', $record)->with('status', 'Draft updated.');
    }

    public function destroy(Request $request, string $record): RedirectResponse
    {
        $record = $this->ownedRecord($request, $record);
        abort_unless($record->newQuery()->whereKey($record->id)->where('status', 'draft')->delete(), 409);

        return redirect()->route('organisations.modules.index', $record->module)->with('status', 'Draft deleted.');
    }

    public function submit(Request $request, string $record): RedirectResponse
    {
        $record = $this->ownedRecord($request, $record);
        abort_unless($record->newQuery()->whereKey($record->id)->where('status', 'draft')->update(['status' => 'submitted']), 409);

        return redirect()->route('organisations.requests.show', $record)->with('status', 'Request sent to VALYNK.');
    }

    public function readResponse(Request $request, string $record): RedirectResponse
    {
        $record = $this->ownedRecord($request, $record);
        abort_unless($record->status === 'reviewed', 404);
        $record->newQuery()->whereKey($record->id)->whereNull('response_read_at')->update(['response_read_at' => now()]);

        return redirect()->route('organisations.requests.show', $record);
    }

    public function page(Request $request, string $page): View|RedirectResponse
    {
        $profile = $this->profile($request);
        if (! $profile) {
            return redirect()->route('organisations.profile.edit');
        }

        $data = match ($page) {
            'impact' => ['totals' => $profile->requests()->whereIn('status', ['submitted', 'reviewed'])
                ->selectRaw('module, count(*) as total')->groupBy('module')->pluck('total', 'module')],
            'finance' => ['bookings' => MasterclassBooking::query()->where('user_id', $request->user()->id)
                ->where('plan', 'group')->where('status', '!=', 'draft')->latest()->paginate(12)],
            'notifications' => ['responses' => $profile->requests()->where('status', 'reviewed')->latest('reviewed_at')->paginate(12)],
            'rewards' => [],
            default => abort(404),
        };

        return view('account.organisation-information', $data + ['page' => $page]);
    }

    private function profile(Request $request): ?OrganisationProfile
    {
        return $request->user()->organisationProfile()->first();
    }

    private function ownedRecord(Request $request, string $record): OrganisationRequest
    {
        return $request->user()->organisationProfile()->firstOrFail()->requests()->findOrFail($record);
    }

    /** @return array{label: string, record: string, icon: string, description: string, quantity?: string} */
    private function moduleSettings(string $module): array
    {
        $modules = config('organisations.modules');
        abort_unless(isset($modules[$module]), 404);

        return $modules[$module];
    }

    /** @param array{quantity?: string} $settings
     * @return array{title: string, description: string, quantity: ?int}
     */
    private function validatedDraft(Request $request, array $settings): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:3000'],
            'quantity' => isset($settings['quantity']) ? ['nullable', 'integer', 'between:1,100000'] : ['prohibited'],
        ]) + ['quantity' => null];
    }
}
