<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolProgrammeRequest;
use App\Notifications\InstitutionActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolProgrammeRequestController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['status' => ['nullable', Rule::in(array_keys(SchoolProgrammeRequest::STATUSES))]]);
        $status = $filters['status'] ?? null;
        $programmeRequests = SchoolProgrammeRequest::query()->with('schoolProfile')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('id')->paginate(15)->withQueryString();

        return view('admin.school-requests', compact('programmeRequests', 'status'));
    }

    public function show(SchoolProgrammeRequest $programmeRequest): View
    {
        $programmeRequest->load('schoolProfile.owner');

        return view('admin.school-request', compact('programmeRequest'));
    }

    public function update(Request $request, SchoolProgrammeRequest $programmeRequest): RedirectResponse
    {
        $data = $request->validate(['response' => ['required', 'string', 'max:3000']]);
        $reviewed = DB::transaction(function () use ($request, $programmeRequest, $data): bool {
            $updated = SchoolProgrammeRequest::query()->whereKey($programmeRequest->id)
                ->where('status', 'submitted')->update([
                    'status' => 'reviewed',
                    'response' => $data['response'],
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                ]);

            if ($updated) {
                InstitutionActivity::record(
                    $programmeRequest->schoolProfile->owner,
                    'announcement',
                    'School request reviewed',
                    'VALYNK has replied to your school programme request.',
                    route('account.institution.school.requests.show', $programmeRequest),
                );
            }

            return (bool) $updated;
        });

        return redirect()->route('admin.school-requests.show', $programmeRequest)
            ->with('status', $reviewed ? 'Response sent to the school.' : 'This request is no longer awaiting review.');
    }
}
