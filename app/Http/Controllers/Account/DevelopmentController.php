<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SitePageController;
use App\Models\DevelopmentAssessment;
use App\Models\DevelopmentChild;
use App\Models\DevelopmentConnection;
use App\Models\ProviderProfile;
use App\Models\SitePage;
use App\Models\User;
use App\Notifications\ProviderActivity;
use App\Services\PersonalDevelopmentReport;
use App\Services\ProviderReportPdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DevelopmentController extends Controller
{
    public function landing(): View
    {
        $pages = SitePage::query()->whereIn('slug', ['home', 'solutions'])->get()->keyBy('slug');
        $page = $pages->get('solutions') ?? SitePage::query()->make(['slug' => 'solutions']);
        $home = $pages->get('home') ?? SitePage::query()->make(['slug' => 'home']);
        $copy = $page->publicCopy();
        $legacyOverviewDefaults = [
            'browser_title' => 'Performance, Confidence & Personal Development',
            'eyebrow' => 'OUR SOLUTIONS',
            'heading' => 'Performance, Confidence',
            'heading_accent' => 'Personal Development',
            'introduction' => 'Build the mindset, habits and personal capabilities for consistent high performance and a fulfilling life.',
            'find_support' => 'Find support for my child →',
            'image_path' => 'images/about/family.png',
            'image_description' => 'A family spending time together',
        ];
        $previousHero = [
            'image_path' => 'images/child-development-hero.webp',
            'heading' => 'Unleash Your Child’s',
            'heading_accent' => 'Full Potential.',
            'introduction' => 'Help your child build the confidence, focus and resilience to thrive in school and everyday life.',
        ];
        $copy['performance_confidence_landing'] = array_replace(
            config('site-page-copy.solutions.performance_confidence_landing'),
            array_diff_assoc($copy['performance_confidence_landing'], $legacyOverviewDefaults, $previousHero),
        );
        $solutions = $page->publicSolutionDetails();

        return view('development.landing', ['copy' => $copy, 'sharedCopy' => $home->publicCopy(), 'solutions' => $solutions]);
    }

    public function access(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('development.home');
        }

        $home = SitePage::query()->firstWhere('slug', 'home') ?? SitePage::query()->make(['slug' => 'home']);

        return view('development.access', ['sharedCopy' => $home->publicCopy()]);
    }

    public function login(Request $request, SitePageController $sitePages): View|RedirectResponse
    {
        $request->validate(['solution' => ['nullable', 'string', 'max:180']]);
        $destination = $request->filled('solution')
            ? route('get-connected', ['solution' => $request->query('solution')])
            : route('development.home');
        if ($request->user()) {
            return redirect()->to($destination);
        }

        $request->session()->put('url.intended', $destination);

        return $sitePages->show('login');
    }

    public function getConnected(Request $request): View
    {
        $request->validate(['solution' => ['nullable', 'string', 'max:180']]);
        $solutionKey = $request->query('solution') ?: 'performance-confidence';
        $page = SitePage::query()->where('slug', 'solutions')->first();
        $solutions = ($page ?? new SitePage)->solutionDetails();
        abort_if(($page && ! $page->is_published) || ! isset($solutions[$solutionKey]) || ! $solutions[$solutionKey]['is_published'], 404);

        return view('development.child', [
            'register' => ! $request->user(),
            'solutionKey' => $solutionKey,
            'solution' => $solutions[$solutionKey],
            'sectionedAssessment' => $solutionKey === 'performance-confidence' && $request->query('flow') === 'development',
        ]);
    }

    public function register(Request $request): View
    {
        return $this->getConnected($request);
    }

    public function storeAccount(Request $r): RedirectResponse
    {
        $data = $this->validateChildCreation($r, ['name' => 'required|string|max:255', 'email' => 'required|email|max:255|unique:users,email', 'phone' => 'required|string|max:30', 'password' => 'required|string|min:12|confirmed', 'terms' => 'accepted', 'location' => 'nullable|string|max:100', 'country_code' => ['nullable', Rule::in(['+254', '+256', '+255', '+250', '+1', '+44'])]]);
        $user = DB::transaction(function () use ($data) {
            $u = User::create(['name' => $data['name'], 'email' => $data['email'], 'phone' => isset($data['country_code']) && ! str_starts_with($data['phone'], '+') ? $data['country_code'].ltrim($data['phone'], '0 ') : $data['phone'], 'location' => $data['location'] ?? null, 'password' => $data['password'], 'account_type' => 'Family']);
            $this->newChild($u->id, $data);

            return $u;
        });
        Auth::login($user);
        $r->session()->regenerate();

        $child = DevelopmentChild::where('user_id', $user->id)->firstOrFail();

        if (($data['flow'] ?? null) === 'development') {
            return redirect()->route('development.home')->with('status', 'Your account and child profile are ready.');
        }

        return redirect()->route('development.assessment', [$child, 1])->with('account_created_child', $child->id);
    }

    private function childRules(): array
    {
        $page = SitePage::query()->where('slug', 'solutions')->first();
        $solutions = $page && ! $page->is_published ? [] : array_filter(($page ?? new SitePage)->solutionDetails(), fn (array $solution): bool => $solution['is_published']);

        return [
            'flow' => ['nullable', 'in:development', 'prohibited_unless:solution,performance-confidence'],
            'connection_form' => ['nullable', 'in:1'],
            'quick_questions' => ['required_if:connection_form,1', 'nullable', 'array:reasons,current_level,timeline,relationship'],
            'quick_questions.reasons' => ['required_with:quick_questions', 'array', 'min:3', 'max:6'],
            'quick_questions.reasons.*' => ['string', 'distinct', Rule::in(config('development.connection.reasons'))],
            'quick_questions.current_level' => ['required_with:quick_questions', Rule::in(config('development.connection.levels'))],
            'quick_questions.timeline' => ['required_with:quick_questions', Rule::in(config('development.connection.timelines'))],
            'quick_questions.relationship' => ['required_with:quick_questions', Rule::in(['Parent', 'Guardian'])],
            'child_name' => ['required', 'string', 'max:120'],
            'age' => ['required', 'integer', 'min:5', 'max:25'],
            'grade' => ['required', 'string', 'max:60'],
            'school' => ['nullable', 'string', 'max:150'],
            'solution' => ['nullable', 'string', Rule::in(array_keys($solutions))],
            'pwd_status' => ['required_with:solution', 'nullable', Rule::in(['yes', 'no', 'prefer_not_to_say'])],
            'pwd_details' => ['exclude_unless:pwd_status,yes', 'nullable', 'string', 'max:250'],
            'support_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @param  array<string, mixed>  $accountRules
     * @return array<string, mixed>
     */
    private function validateChildCreation(Request $request, array $accountRules = []): array
    {
        $rules = $accountRules + $this->childRules();
        $nameFields = ['child_first_name', 'child_second_name'];
        if ($request->has('child_name') && ! $request->hasAny($nameFields)) {
            return $request->validate($rules);
        }

        unset($rules['child_name']);
        $data = $request->validate($rules + array_fill_keys($nameFields, ['required', 'string', 'max:120']), [], [
            'child_first_name' => 'child’s first name',
            'child_second_name' => 'child’s second name',
        ]);
        $data['child_name'] = $data['child_first_name'].' '.$data['child_second_name'];
        if (mb_strlen($data['child_name']) > 120) {
            throw ValidationException::withMessages(['child_second_name' => 'The child’s first and second names must fit within 120 characters combined.']);
        }

        return $data;
    }

    private function newChild(int $userId, array $data): DevelopmentChild
    {
        $child = DevelopmentChild::create(['user_id' => $userId, 'name' => $data['child_name'], 'age' => $data['age'], 'grade' => $data['grade'], 'school' => $data['school'] ?? null, 'solution' => $data['solution'] ?? null, 'pwd_status' => $data['pwd_status'] ?? null, 'pwd_details' => $data['pwd_details'] ?? null, 'support_notes' => $data['support_notes'] ?? null]);
        if (($data['flow'] ?? null) === 'development') {
            $child->assessments()->create(['answers' => ['development_sections' => [], 'connection' => $data['quick_questions'] ?? []], 'step' => 1]);
        } elseif (isset($data['quick_questions'])) {
            $child->assessments()->create(['answers' => ['connection' => $data['quick_questions']], 'step' => 1]);
        }

        return $child;
    }

    public function home(Request $r): View
    {
        return view('development.home', [
            'children' => DevelopmentChild::where('user_id', $r->user()->id)->with('assessments')->get(),
            'showProgrammes' => $r->query('view') === 'programmes',
        ]);
    }

    public function child(Request $request): View
    {
        return $this->getConnected($request);
    }

    public function storeChild(Request $r): RedirectResponse
    {
        $data = $this->validateChildCreation($r);
        $child = DB::transaction(fn (): DevelopmentChild => $this->newChild($r->user()->id, $data));

        if (($data['flow'] ?? null) === 'development') {
            return redirect()->route('development.sections', [$child, 1]);
        }

        return redirect()->route('development.assessment', [$child, 1]);
    }

    public function journey(Request $request, int $child): RedirectResponse
    {
        $child = $this->ownedChild($request, $child);
        $assessment = $this->assessmentFor($child);
        if (is_array(data_get($assessment?->answers, 'development_sections'))) {
            return $assessment->consented_at
                ? redirect()->route('development.report', $assessment)
                : redirect()->route('development.sections', [$child, min(4, $assessment->step)]);
        }
        if (data_get($assessment?->answers, 'reasons') || ($assessment?->step > 1 && ! data_get($assessment->answers, 'details_confirmed'))) {
            return redirect()->route('development.assessment', [$child, $assessment->step]);
        }
        if (! data_get($assessment?->answers, 'details_confirmed')) {
            return redirect()->route('development.child.details', $child);
        }
        foreach (config('development.mindset_questions') as $number => $question) {
            if (! data_get($assessment->answers, 'personal_development.'.$question['key'])) {
                return redirect()->route('development.mindset', [$child, $number]);
            }
        }

        return redirect()->route('development.assessment.complete', $child);
    }

    public function childDetails(Request $request, int $child): View
    {
        return view('development.child-details', ['child' => $this->ownedChild($request, $child), 'activeStage' => 2]);
    }

    public function saveChildDetails(Request $request, int $child): RedirectResponse
    {
        $child = $this->ownedChild($request, $child);
        $rules = array_intersect_key($this->childRules(), array_flip(['child_name', 'age', 'grade', 'school', 'pwd_status', 'pwd_details']));
        $rules['pwd_status'] = ['required', Rule::in(['yes', 'no', 'prefer_not_to_say'])];
        $data = $request->validate($rules);
        DB::transaction(function () use ($child, $data): void {
            $child->update(['name' => $data['child_name'], 'age' => $data['age'], 'grade' => $data['grade'], 'school' => $data['school'] ?? null, 'pwd_status' => $data['pwd_status'], 'pwd_details' => $data['pwd_details'] ?? null]);
            $assessment = $this->assessmentFor($child) ?? $child->assessments()->create(['answers' => [], 'step' => 1]);
            $assessment->update(['answers' => array_merge($assessment->answers ?? [], ['details_confirmed' => true]), 'consented_at' => null]);
        });

        return redirect()->route('development.mindset', [$child, 1]);
    }

    public function mindset(Request $request, int $child, int $question = 1): View|RedirectResponse
    {
        $questions = config('development.mindset_questions');
        abort_unless(isset($questions[$question]), 404);
        $child = $this->ownedChild($request, $child);
        $assessment = $this->assessmentFor($child);
        if (! data_get($assessment?->answers, 'details_confirmed')) {
            return redirect()->route('development.child.details', $child);
        }
        foreach ($questions as $number => $item) {
            if ($number < $question && ! data_get($assessment->answers, 'personal_development.'.$item['key'])) {
                return redirect()->route('development.mindset', [$child, $number]);
            }
        }

        return view('development.mindset-question', ['child' => $child, 'assessment' => $assessment, 'questionNumber' => $question, 'question' => $questions[$question], 'activeStage' => 3]);
    }

    public function saveMindset(Request $request, int $child, int $question): RedirectResponse
    {
        $questions = config('development.mindset_questions');
        abort_unless(isset($questions[$question]), 404);

        return DB::transaction(function () use ($request, $child, $question, $questions): RedirectResponse {
            $child = DevelopmentChild::query()->where('user_id', $request->user()->id)->lockForUpdate()->findOrFail($child);
            $assessment = $this->assessmentFor($child);
            abort_unless(data_get($assessment?->answers, 'details_confirmed'), 422);
            foreach ($questions as $number => $item) {
                abort_if($number < $question && ! data_get($assessment->answers, 'personal_development.'.$item['key']), 422);
            }
            $data = $request->validate(['answer' => ['required', Rule::in(array_keys($questions[$question]['options']))]]);
            $answers = $assessment->answers;
            $answers['personal_development'][$questions[$question]['key']] = $data['answer'];
            $assessment->update(['answers' => $answers, 'step' => $question === count($questions) ? max($assessment->step, 5) : $assessment->step, 'consented_at' => null]);

            return $question === count($questions)
                ? redirect()->route('development.assessment.complete', $child)
                : redirect()->route('development.mindset', [$child, $question + 1]);
        });
    }

    public function assessmentComplete(Request $request, int $child): View|RedirectResponse
    {
        $child = $this->ownedChild($request, $child);
        $assessment = $this->assessmentFor($child);
        if (! data_get($assessment?->answers, 'details_confirmed')) {
            return redirect()->route('development.child.details', $child);
        }
        $questions = config('development.mindset_questions');
        foreach ($questions as $number => $question) {
            if (! in_array(data_get($assessment->answers, 'personal_development.'.$question['key']), array_keys($question['options']), true)) {
                return redirect()->route('development.mindset', [$child, $number]);
            }
        }

        return view('development.assessment-complete', [
            'child' => $child, 'assessment' => $assessment, 'activeStage' => 4,
            'questionCount' => count($questions),
            'assessedAreas' => array_values(array_unique(array_column($questions, 'area'))),
        ]);
    }

    private function ownedChild(Request $r, int $id): DevelopmentChild
    {
        return DevelopmentChild::where('user_id', $r->user()->id)->findOrFail($id);
    }

    private function assessmentFor(DevelopmentChild $child): ?DevelopmentAssessment
    {
        return $child->assessments()->latest('id')->first();
    }

    public function assessmentSection(Request $request, int $child, int $section): View|RedirectResponse
    {
        abort_unless($section >= 1 && $section <= 4, 404);
        $child = $this->ownedChild($request, $child);
        $assessment = $this->assessmentFor($child);
        abort_unless(is_array(data_get($assessment?->answers, 'development_sections')), 404);

        if ($section > $assessment->step) {
            return redirect()->route('development.sections', [$child, $assessment->step]);
        }

        return view('development.assessment-sections', ['child' => $child, 'assessment' => $assessment, 'section' => $section]);
    }

    public function saveAssessmentSection(Request $request, int $child, int $section): RedirectResponse
    {
        abort_unless($section >= 1 && $section <= 4, 404);

        return DB::transaction(function () use ($request, $child, $section): RedirectResponse {
            $child = DevelopmentChild::query()->where('user_id', $request->user()->id)->lockForUpdate()->findOrFail($child);
            $assessment = $child->assessments()->latest('id')->lockForUpdate()->first();
            abort_unless(is_array(data_get($assessment?->answers, 'development_sections')), 404);
            abort_if($section > $assessment->step, 422);

            $input = $request->validate(['action' => ['required', Rule::in(['save', 'continue'])], 'return_to_review' => ['sometimes', 'accepted']]);
            $isDraft = $input['action'] === 'save';
            $answers = $assessment->answers;
            if ($section === 4) {
                $data = $request->validate([
                    'priorities' => ['nullable', 'array', 'max:3'],
                    'priorities.*' => ['string', 'distinct', Rule::in(array_keys(config('development.assessment_priorities')))],
                    'notes' => ['nullable', 'string', 'max:500'],
                    'accessibility' => ['nullable', Rule::in(['yes', 'no', 'prefer_not_to_say'])],
                    'guardian' => $isDraft ? ['sometimes', 'accepted'] : ['accepted'],
                    'consent' => $isDraft ? ['sometimes', 'accepted'] : ['accepted'],
                    'sharing' => $isDraft ? ['sometimes', 'accepted'] : ['accepted'],
                ]);
                $answers['development_priorities'] = $data['priorities'] ?? [];
                $answers['development_notes'] = $data['notes'] ?? null;
                $answers['development_accessibility'] = $data['accessibility'] ?? null;
            } else {
                $questions = array_keys(config('development.assessment_sections.'.$section.'.questions'));
                $rules = ['responses' => ['array:'.implode(',', $questions)]];
                foreach ($questions as $key) {
                    $rules['responses.'.$key] = [$isDraft ? 'sometimes' : 'required', 'string', Rule::in(array_keys(config('development.assessment_ratings')))];
                }
                $data = $request->validate($rules);
                $answers['development_sections'] = array_replace($answers['development_sections'], $data['responses'] ?? []);
            }

            $submitted = ! $isDraft && $section === 4;
            $consentedAt = $answers === $assessment->answers ? $assessment->consented_at : null;
            $assessment->update([
                'answers' => $answers,
                'step' => $isDraft ? $assessment->step : max($assessment->step, $section + 1),
                'consented_at' => $submitted ? ($consentedAt ?? now()) : $consentedAt,
            ]);

            if ($isDraft) {
                return redirect()->route('development.home')->with('status', 'Your assessment has been saved.');
            }

            return $submitted
                ? redirect()->route('development.report', $assessment)
                : redirect()->route('development.sections', [$child, isset($input['return_to_review']) && $assessment->step >= 4 ? 4 : $section + 1]);
        });
    }

    public function assessment(Request $r, int $child, int $step = 1): View|RedirectResponse
    {
        abort_unless($step >= 1 && $step <= 5, 404);
        $child = $this->ownedChild($r, $child);
        $assessment = $this->assessmentFor($child);
        if (is_array(data_get($assessment?->answers, 'development_sections'))) {
            return redirect()->route('development.journey', $child);
        }
        if ($step > ($assessment?->step ?? 1)) {
            return redirect()->route('development.assessment', [$child, $assessment?->step ?? 1]);
        }

        $registeredSolutionTitle = null;
        if ($step === 1 && (int) $r->session()->get('account_created_child') === $child->id) {
            $page = SitePage::query()->where('slug', 'solutions')->first();
            $solutions = ($page ?? new SitePage)->solutionDetails();
            $registeredSolutionTitle = $solutions[$child->solution ?? 'performance-confidence']['title'] ?? 'Your selected support';
        }

        return view('development.assessment', compact('child', 'assessment', 'step', 'registeredSolutionTitle'));
    }

    public function saveAssessment(Request $r, int $child, int $step): RedirectResponse
    {
        abort_unless($step >= 1 && $step <= 5, 404);

        return DB::transaction(function () use ($r, $child, $step): RedirectResponse {
            $child = DevelopmentChild::query()->where('user_id', $r->user()->id)->lockForUpdate()->findOrFail($child);
            $assessment = $this->assessmentFor($child);
            abort_if(is_array(data_get($assessment?->answers, 'development_sections')), 422);
            abort_if($step > ($assessment?->step ?? 1), 422);
            if ($step === 5) {
                $r->validate(['guardian' => 'accepted', 'consent' => 'accepted', 'sharing' => 'accepted']);
                $assessment->update(['consented_at' => now()]);

                return redirect()->route('development.plans', ['assessment' => $assessment->id]);
            }
            $rules = [];
            foreach (config("development.questions.$step") as $key => [$label, $type, $options]) {
                if (in_array($type, ['multi', 'goals'])) {
                    $rules[$key] = ['required', 'array', 'min:1', 'max:'.($type === 'goals' ? 3 : count($options))];
                    $rules[$key.'.*'] = ['string', 'distinct', Rule::in($options)];
                } elseif ($type === 'text') {
                    $rules[$key] = ['nullable', 'string', 'max:500'];
                } else {
                    $rules[$key] = ['required', Rule::in($options)];
                }
                if (in_array('Other', $options, true)) {
                    $rules[$key.'_other'] = [Rule::requiredIf(in_array('Other', (array) $r->input($key, []), true)), 'nullable', 'string', 'max:500'];
                }
            }
            $data = $r->validate($rules);
            foreach (config("development.questions.$step") as $key => [$label, $type, $options]) {
                if (in_array('Other', $options, true) && ! in_array('Other', (array) ($data[$key] ?? []), true)) {
                    $data[$key.'_other'] = null;
                }
            }
            foreach (['health', 'challenges'] as $key) {
                if (in_array('None', $data[$key] ?? [], true) && count($data[$key]) > 1) {
                    return back()->withErrors([$key => 'Choose None by itself, or select the relevant areas.'])->withInput();
                }
            }
            if (! $assessment) {
                $assessment = $child->assessments()->create(['answers' => []]);
            }
            $assessment->update([
                'answers' => array_merge($assessment->answers ?? [], $data),
                'step' => max($assessment->step, $step + 1),
                'consented_at' => null,
            ]);

            return redirect()->route('development.assessment', [$child, $step + 1]);
        });
    }

    public function report(Request $r, int $assessment, PersonalDevelopmentReport $personalReport): View
    {
        $assessment = $this->ownedConsentedAssessment($r, $assessment);

        if (is_array(data_get($assessment->answers, 'development_sections'))) {
            return view('development.section-report', ['assessment' => $assessment, 'report' => $personalReport->sectionSummary($assessment)]);
        }

        if (data_get($assessment->answers, 'personal_development')) {
            return view('development.personal-report', [
                'assessment' => $assessment, 'child' => $assessment->child, 'activeStage' => 4,
                'report' => $personalReport->build($assessment),
            ]);
        }

        return view('development.report', ['assessment' => $assessment, 'sample' => false]);
    }

    public function developmentPlan(Request $request, int $assessment, PersonalDevelopmentReport $reports): View
    {
        $assessment = $this->ownedConsentedAssessment($request, $assessment);
        abort_unless(is_array(data_get($assessment->answers, 'development_sections')), 404);

        return view('development.starter-plan', ['assessment' => $assessment, 'report' => $reports->sectionSummary($assessment)]);
    }

    public function downloadDevelopmentDocument(Request $request, int $assessment, string $document, PersonalDevelopmentReport $reports, ProviderReportPdf $pdf): Response
    {
        $assessment = $this->ownedConsentedAssessment($request, $assessment);
        abort_unless(is_array(data_get($assessment->answers, 'development_sections')), 404);

        return $pdf->download('VALYNK-development-'.$document.'.pdf', $reports->documentLines($assessment, $document));
    }

    public function matches(Request $request, int $assessment): View
    {
        $assessment = $this->ownedConsentedAssessment($request, $assessment);
        $providerProfiles = ProviderProfile::query()->matchable()->with('user')->get();
        /** @var Collection<int, ProviderProfile> $providerProfiles */
        $providers = $providerProfiles
            ->map(function (ProviderProfile $provider) use ($assessment): array {
                $evidence = $this->providerRelevance($provider, $assessment->child);

                return ['provider' => $provider, 'keywords' => $evidence['keywords'], 'relevance' => $evidence['score']];
            })->filter(fn (array $match): bool => $match['relevance'] > 0)->sortByDesc('relevance')->values();
        $programmes = array_filter(config('development.programmes'), fn (array $programme): bool => $assessment->child->age >= $programme['min'] && $assessment->child->age <= $programme['max']);

        return view('development.matches', ['assessment' => $assessment, 'child' => $assessment->child, 'activeStage' => 5, 'matches' => $providers, 'programmes' => $programmes]);
    }

    public function programmeDetails(Request $request, int $assessment, string $programme): View
    {
        $assessment = $this->ownedConsentedAssessment($request, $assessment);
        $details = config('development.programmes')[$programme] ?? null;
        abort_unless($details && $assessment->child->age >= $details['min'] && $assessment->child->age <= $details['max'], 404);

        return view('development.programme-details', ['assessment' => $assessment, 'child' => $assessment->child, 'activeStage' => 5, 'programme' => $details, 'programmeKey' => $programme]);
    }

    private function ownedConsentedAssessment(Request $request, int $assessment): DevelopmentAssessment
    {
        return DevelopmentAssessment::query()->whereHas('child', fn ($query) => $query->where('user_id', $request->user()->id))
            ->whereNotNull('consented_at')->with('child')->findOrFail($assessment);
    }

    public function sample()
    {
        return view('development.report', ['sample' => true]);
    }

    public function samplePdf()
    {
        return response()->download(public_path('development-assets/sample-report.pdf'), 'VALYNK_Sample_Full_Report.pdf');
    }

    public function providers(Request $r)
    {
        $filters = $r->validate(['q' => 'nullable|string|max:100', 'category' => 'nullable|string|max:100', 'location' => 'nullable|string|max:100']);
        $base = ProviderProfile::query()->matchable();
        $categories = (clone $base)->whereNotNull('category')->distinct()->pluck('category');
        $providers = $base->with('user')->when($filters['q'] ?? null, fn ($q, $s) => $q->where(fn ($q) => $q->where('service', 'like', "%$s%")->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$s%"))))->when($filters['category'] ?? null, fn ($q, $s) => $q->where('category', $s))->when($filters['location'] ?? null, fn ($q, $s) => $q->whereHas('user', fn ($u) => $u->where('location', 'like', "%$s%")))->paginate(12)->withQueryString();

        return view('development.providers', compact('providers', 'categories'));
    }

    public function provider(Request $request, int $provider): View
    {
        $filters = $request->validate(['assessment' => ['nullable', 'integer']]);
        $provider = ProviderProfile::query()->matchable()->with('user')->findOrFail($provider);
        $assessment = isset($filters['assessment']) ? $this->ownedConsentedAssessment($request, $filters['assessment']) : null;

        if ($request->user()->id !== $provider->user_id) {
            DB::table('provider_profile_views')->insertOrIgnore([
                'provider_profile_id' => $provider->id, 'viewer_id' => $request->user()->id,
                'viewed_on' => now('Africa/Nairobi')->toDateString(),
            ]);
        }

        $children = DevelopmentChild::query()->where('user_id', $request->user()->id)
            ->when($assessment, fn ($query) => $query->whereKey($assessment->development_child_id))->get();

        return view('development.provider', compact('provider', 'children', 'assessment'));
    }

    public function connect(Request $request, int $provider): RedirectResponse
    {
        $data = $request->validate(['child_id' => 'required|integer', 'consent' => 'accepted', 'assessment' => 'nullable|integer']);
        $child = $this->ownedChild($request, $data['child_id']);
        $assessment = isset($data['assessment']) ? $this->ownedConsentedAssessment($request, $data['assessment']) : null;
        abort_if($assessment && $assessment->development_child_id !== $child->id, 404);

        DB::transaction(function () use ($request, $provider, $child, $assessment): void {
            $profile = ProviderProfile::query()->matchable()->with('user')->lockForUpdate()->findOrFail($provider);
            abort_if($profile->user_id === $request->user()->id, 403);
            $evidence = [
                'service' => $profile->service, 'category' => $profile->category, 'location' => $profile->user->location,
                'qualification' => 'Provider was approved, verified and accepting requests when this connection was submitted.',
                'source' => $assessment ? 'The family chose the provider from assessment-based suggestions.' : 'The family selected this provider from the directory.',
            ];
            if ($assessment) {
                $evidence += $this->providerRelevance($profile, $child);
            }
            $connection = DevelopmentConnection::query()->firstOrCreate(
                ['user_id' => $request->user()->id, 'provider_profile_id' => $provider, 'development_child_id' => $child->id],
                ['status' => 'Requested', 'match_evidence' => $evidence],
            );
            if ($connection->wasRecentlyCreated) {
                $profile->user->notify(new ProviderActivity('match', 'Match request #'.$connection->id.' received', route('account.provider.evidence', $connection)));
            }
        });

        return redirect()->route('development.bookings')->with('status', 'Connection request saved. It is awaiting follow-up; no booking or payment has been confirmed.');
    }

    /** @return array{score: int, maximum: int, keywords: list<string>, criteria: array{expertise: string}} */
    private function providerRelevance(ProviderProfile $provider, DevelopmentChild $child): array
    {
        $keywords = $child->solution === 'academic-learning'
            ? ['learning', 'education', 'academic', 'study', 'tutor']
            : ['mindset', 'confidence', 'focus', 'performance', 'learning', 'coaching', 'life skills'];
        $description = mb_strtolower($provider->service.' '.$provider->category);
        $matched = array_values(array_filter($keywords, fn (string $keyword): bool => str_contains($description, $keyword)));

        return [
            'score' => count($matched),
            'maximum' => count($keywords),
            'keywords' => $matched,
            'criteria' => ['expertise' => count($matched).' matching terms in the listed service and category'],
        ];
    }

    public function bookings(Request $r)
    {
        $enquiries = DevelopmentAssessment::query()->whereHas('child', fn ($query) => $query->where('user_id', $r->user()->id))
            ->whereNotNull('consented_at')->with('child')->latest()->get();
        /** @var Collection<int, DevelopmentAssessment> $enquiries */
        $enquiries = $enquiries
            ->filter(fn (DevelopmentAssessment $assessment): bool => filled(data_get($assessment->answers, 'programme_enquiry.programme')));

        return view('development.bookings', [
            'connections' => DevelopmentConnection::where('user_id', $r->user()->id)->with(['provider.user', 'child', 'appointments'])->latest()->get(),
            'enquiries' => $enquiries,
        ]);
    }

    public function plans(Request $r): View
    {
        $data = $r->validate(['assessment' => 'nullable|integer', 'plan' => ['nullable', Rule::in($this->checkoutPlans())], 'method' => ['nullable', Rule::in(['M-PESA', 'Card', 'Bank transfer'])]]);
        $assessment = isset($data['assessment']) ? DevelopmentAssessment::whereHas('child', fn ($query) => $query->where('user_id', $r->user()->id))->whereNotNull('consented_at')->with('child')->findOrFail($data['assessment']) : null;

        if (is_array(data_get($assessment?->answers, 'development_sections'))) {
            return view('development.report-packages', ['assessment' => $assessment]);
        }
        if (data_get($assessment?->answers, 'personal_development')) {
            return view('development.subscription-preview', ['assessment' => $assessment, 'child' => $assessment->child, 'activeStage' => 4]);
        }
        abort_if(isset($data['plan']) && ! array_key_exists($data['plan'], config('development.plans')), 422);

        return view('development.plans', ['assessment' => $assessment, 'child' => $assessment?->child]);
    }

    public function checkout(Request $r): View
    {
        $data = $r->validate(['plan' => ['required', Rule::in($this->checkoutPlans())], 'method' => ['required', Rule::in(['M-PESA', 'Card', 'Bank transfer'])], 'assessment' => 'nullable|integer']);
        $data['assessment'] = isset($data['assessment']) ? $this->ownedConsentedAssessment($r, $data['assessment']) : null;

        $package = config('development.development_packages.'.$data['plan']);
        if ($package) {
            abort_unless(is_array(data_get($data['assessment']?->answers, 'development_sections')), 422);

            return view('development.report-packages', $data + ['package' => $package]);
        }

        abort_if(array_key_exists($data['plan'], config('development.report_subscriptions')) && ! data_get($data['assessment']?->answers, 'personal_development'), 422);

        return view('development.checkout', $data);
    }

    /** @return list<string> */
    private function checkoutPlans(): array
    {
        return array_keys(config('development.plans') + config('development.report_subscriptions') + config('development.development_packages'));
    }

    public function preview(Request $r, string $page)
    {
        abort_unless(in_array($page, ['dashboard', 'providers', 'provider', 'programme', 'payment', 'confirmation', 'success', 'tracking']), 404);
        $key = $r->query('programme', 'pap');
        abort_unless(is_string($key) && array_key_exists($key, config('development.programmes')), 404);

        return view('development.preview.'.$page, ['programme' => config('development.programmes.'.$key), 'programmeKey' => $key, 'preview' => true]);
    }
}
