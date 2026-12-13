<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use App\Services\SolutionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SolutionController extends Controller
{
    public function index(): View
    {
        $solutionPage = SitePage::query()->where('slug', 'solutions')->first();
        $solutions = ($solutionPage ?? new SitePage)->solutionDetails();

        return view('admin.solutions', compact('solutions', 'solutionPage'));
    }

    public function create(Request $request): View
    {
        return view('admin.solution-edit', [
            'solution' => null,
            'details' => ['show_on_homepage' => $request->boolean('show_on_homepage')],
        ]);
    }

    public function edit(string $solution): View
    {
        $solutions = (SitePage::query()->where('slug', 'solutions')->first() ?? new SitePage)->solutionDetails();
        abort_unless(isset($solutions[$solution]), 404);

        return view('admin.solution-edit', ['solution' => $solution, 'details' => $solutions[$solution]]);
    }

    public function store(Request $request, SolutionCatalog $catalog): RedirectResponse
    {
        $catalog->save($request);

        return redirect()->route('admin.solutions.index')->with('status', 'Solution details saved.');
    }

    public function update(Request $request, SolutionCatalog $catalog, string $solution): RedirectResponse
    {
        $catalog->save($request, $solution);

        return redirect()->route('admin.solutions.index')->with('status', 'Solution details saved.');
    }

    public function destroy(SolutionCatalog $catalog, string $solution): RedirectResponse
    {
        $catalog->delete($solution);

        return redirect()->route('admin.solutions.index')->with('status', 'Solution deleted.');
    }
}
