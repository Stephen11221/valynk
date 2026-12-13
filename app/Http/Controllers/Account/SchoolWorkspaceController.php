<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\InstitutionEngagement;
use App\Models\SchoolProfile;
use App\Models\SchoolProgrammeRequest;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolWorkspaceController extends Controller
{
    public function landing(): View
    {
        $home = SitePage::query()->firstWhere('slug', 'home') ?? new SitePage(['slug' => 'home']);

        return view('schools', ['pathways' => config('schools.pathways'), 'sharedCopy' => $home->publicCopy()]);
    }

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $school = $user->schoolProfile()->first();

        if (! $school) {
            return redirect()->route('account.institution.school.profile.edit');
        }

        $pathways = config('schools.pathways');
        $filters = $request->validate(['pathway' => ['nullable', Rule::in(array_keys($pathways))]]);
        $pathway = $filters['pathway'] ?? null;
        $requests = $school->programmeRequests();
        $metrics = [
            'Awaiting review' => (clone $requests)->where('status', 'submitted')->count(),
            'Active engagements' => InstitutionEngagement::query()
                ->whereIn('institution_program_id', $user->institutionPrograms()->select('id')->getQuery())
                ->whereIn('status', InstitutionEngagement::ACTIVE_STATUSES)->count(),
            'Learner referrals' => $user->institutionReferrals()->count(),
        ];
        $programmeRequests = $requests->when($pathway, fn ($query) => $query->where('pathway', $pathway))
            ->latest('id')->paginate(10)->withQueryString();

        return view('account.school-workspace', compact('user', 'school', 'programmeRequests', 'metrics', 'pathways', 'pathway')
            + ['section' => 'school']);
    }

    public function editProfile(Request $request): View
    {
        $context = $request->validate(['pathway' => ['nullable', Rule::in(array_keys(config('schools.pathways')))]]);

        return view('account.school-profile', [
            'user' => $request->user(),
            'school' => $request->user()->schoolProfile()->first(),
            'levels' => SchoolProfile::LEVELS,
            'pathway' => $context['pathway'] ?? null,
            'section' => 'school',
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $context = $request->validate(['pathway' => ['nullable', Rule::in(array_keys(config('schools.pathways')))]]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'county' => ['required', 'string', 'max:100'],
            'level' => ['required', Rule::in(array_keys(SchoolProfile::LEVELS))],
            'contact_role' => ['required', 'string', 'max:100'],
        ]);

        $request->user()->schoolProfile()->updateOrCreate([], $data);

        if (isset($context['pathway'])) {
            return redirect()->route('account.institution.school.requests.create', $context['pathway'])->with('status', 'School profile saved.');
        }

        return redirect()->route('account.institution.school.index')->with('status', 'School profile saved.');
    }

    public function createRequest(Request $request, string $pathway): View|RedirectResponse
    {
        $pathwayDetails = $this->pathway($pathway);
        if (! $request->user()->schoolProfile()->exists()) {
            $request->session()->flash('status', 'Save your school profile before requesting support.');

            return redirect()->route('account.institution.school.profile.edit', ['pathway' => $pathway]);
        }

        return view('account.school-request', [
            'user' => $request->user(),
            'pathway' => $pathway,
            'pathwayDetails' => $pathwayDetails,
            'submissionKey' => (string) Str::uuid(),
            'section' => 'school',
        ]);
    }

    public function storeRequest(Request $request, string $pathway): RedirectResponse
    {
        $this->pathway($pathway);
        $school = $request->user()->schoolProfile()->firstOrFail();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'details' => ['required', 'string', 'max:3000'],
            'group_size' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'preferred_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:'.today('Africa/Nairobi')->toDateString()],
        ]);

        $submission = $request->validate(['submission_key' => ['required', 'uuid']]);
        $record = $school->programmeRequests()->firstOrCreate($submission, $data + ['pathway' => $pathway]);

        return redirect()->route('account.institution.school.index', ['pathway' => $record->pathway])
            ->with('status', 'Request sent to VALYNK for review.');
    }

    public function showRequest(Request $request, int $programmeRequest): View
    {
        $school = $request->user()->schoolProfile()->firstOrFail();
        $record = $school->programmeRequests()->findOrFail($programmeRequest);

        return view('account.school-request-details', [
            'user' => $request->user(),
            'record' => $record,
            'statusLabel' => SchoolProgrammeRequest::STATUSES[$record->status],
            'section' => 'school',
        ]);
    }

    public function withdrawRequest(Request $request, int $programmeRequest): RedirectResponse
    {
        $school = $request->user()->schoolProfile()->firstOrFail();
        $record = $school->programmeRequests()->findOrFail($programmeRequest);
        $withdrawn = $school->programmeRequests()->whereKey($record->id)->where('status', 'submitted')->update(['status' => 'withdrawn']);

        return redirect()->route('account.institution.school.index', ['pathway' => $record->pathway])
            ->with('status', $withdrawn ? 'Request withdrawn.' : 'This request is no longer awaiting review.');
    }

    /** @return array{title: string, heading: string, description: string, topics: list<string>, icon: string} */
    private function pathway(string $pathway): array
    {
        $pathways = config('schools.pathways');
        abort_unless(isset($pathways[$pathway]), 404);

        return $pathways[$pathway];
    }
}
