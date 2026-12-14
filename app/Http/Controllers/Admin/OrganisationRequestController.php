<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganisationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganisationRequestController extends Controller
{
    public function index(): View
    {
        $records = OrganisationRequest::query()->whereIn('status', ['submitted', 'reviewed'])
            ->with('organisationProfile')->latest()->paginate(15);

        return view('admin.organisation-requests', compact('records'));
    }

    public function show(OrganisationRequest $record): View
    {
        abort_if($record->status === 'draft', 404);
        $record->load('organisationProfile');

        return view('admin.organisation-request', compact('record'));
    }

    public function update(Request $request, OrganisationRequest $record): RedirectResponse
    {
        abort_if($record->status === 'draft', 404);
        $data = $request->validate(['response' => ['required', 'string', 'max:3000']]);
        $reviewed = OrganisationRequest::query()->whereKey($record->id)->where('status', 'submitted')->update([
            'status' => 'reviewed',
            'response' => $data['response'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);
        abort_unless($reviewed, 409);

        return redirect()->route('admin.organisation-requests.show', $record)->with('status', 'Response sent to the organisation.');
    }
}
