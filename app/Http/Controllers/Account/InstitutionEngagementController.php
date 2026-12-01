<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\InstitutionEngagement;
use App\Models\InstitutionProgram;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InstitutionEngagementController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $this->filters($request);
        $records = $this->records($user, $filters['month'] ?? null);
        $statusCounts = (clone $records)->selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total', 'status');
        $healthCounts = (clone $records)->whereNotNull('health')->selectRaw('health, COUNT(*) AS total')->groupBy('health')->pluck('total', 'health');
        $insights = (clone $records)->selectRaw('AVG(score) AS average_score, AVG(participation_rate) AS average_participation,
            AVG(sessions_completed) AS average_completed, AVG(sessions_planned) AS average_planned')->first();
        $studentTotal = DB::table('institution_program_student')
            ->whereIn('institution_program_id', (clone $records)->select('institution_program_id')->toBase())
            ->distinct()->count('institution_student_id');
        $programs = $user->institutionPrograms()->distinct()->orderBy('name')->pluck('name');
        $providers = $user->institutionPrograms()->whereNotNull('provider')->distinct()->orderBy('provider')->pluck('provider');
        $engagements = $this->listing($records, $filters)->paginate((int) ($filters['per_page'] ?? 10))->appends($filters);

        return view('account.institution-engagements', compact(
            'user', 'filters', 'engagements', 'statusCounts', 'healthCounts', 'insights', 'studentTotal', 'programs', 'providers',
        ) + ['section' => 'engagements']);
    }

    public function create(Request $request): View
    {
        $request->validate(['program' => ['nullable', 'integer', 'min:1']]);

        return $this->form($request, new InstitutionEngagement([
            'institution_program_id' => $request->query('program'), 'status' => 'Scheduled', 'starts_on' => today('Africa/Nairobi'),
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        InstitutionEngagement::query()->create($this->validatedEngagement($request));

        return redirect()->route('account.institution.engagements.index')->with('status', 'Engagement added.');
    }

    public function edit(Request $request, int $engagement): View
    {
        return $this->form($request, $this->records($request->user())->findOrFail($engagement));
    }

    public function update(Request $request, int $engagement): RedirectResponse
    {
        $record = $this->records($request->user())->findOrFail($engagement);
        $record->update($this->validatedEngagement($request));

        return redirect()->route('account.institution.engagements.index')->with('status', 'Engagement updated.');
    }

    public function report(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $records = $this->listing($this->records($request->user(), $filters['month'] ?? null), $filters);

        return response()->streamDownload(function () use ($records): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Engagement ID', 'Program', 'Provider', 'Start Date', 'Next Session', 'Status', 'Students', 'Health', 'Engagement Score (%)', 'Participation (%)', 'Sessions Completed', 'Sessions Planned'], escape: '');
            foreach ($records->lazy() as $record) {
                fputcsv($output, [
                    $record->reference(), $this->spreadsheetText($record->program->name), $this->spreadsheetText($record->program->provider ?? ''),
                    $record->starts_on->toDateString(), $record->next_session_on?->toDateString(),
                    $record->status, $record->program->students_count, $record->health,
                    $record->score, $record->participation_rate, $record->sessions_completed, $record->sessions_planned,
                ], escape: '');
            }
            fclose($output);
        }, 'engagement-report.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store']);
    }

    private function spreadsheetText(string $value): string
    {
        return preg_match('/^(?:[\t\r\n]|\s*[=+@\-])/u', $value) ? "'".$value : $value;
    }

    /** @return Builder<InstitutionEngagement> */
    private function records(User $user, ?string $month = null): Builder
    {
        $records = InstitutionEngagement::query()->whereIn('institution_program_id', $user->institutionPrograms()->select('id')->getQuery());
        if ($month) {
            $firstDay = Carbon::parse($month.'-01', 'Africa/Nairobi');
            $records->whereBetween('starts_on', [$firstDay->toDateString(), $firstDay->copy()->endOfMonth()->toDateString()]);
        }

        return $records;
    }

    /** @return array<string, mixed> */
    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tab' => ['nullable', Rule::in(['Active', 'Completed', 'On Hold', 'Cancelled'])],
            'status' => ['nullable', Rule::in(InstitutionEngagement::STATUSES)],
            'program_name' => ['nullable', 'string', 'max:180'],
            'provider' => ['nullable', 'string', 'max:180'],
            'month' => ['nullable', 'date_format:Y-m'],
            'per_page' => ['nullable', Rule::in([10, 25, 50])],
        ]);
    }

    /**
     * @param  Builder<InstitutionEngagement>  $records
     * @param  array<string, mixed>  $filters
     * @return Builder<InstitutionEngagement>
     */
    private function listing(Builder $records, array $filters): Builder
    {
        if ($tab = $filters['tab'] ?? null) {
            $records->whereIn('status', $tab === 'Active' ? InstitutionEngagement::ACTIVE_STATUSES : [$tab]);
        }
        if ($status = $filters['status'] ?? null) {
            $records->where('status', $status);
        }
        foreach (['program_name' => 'name', 'provider' => 'provider'] as $filter => $column) {
            if (filled($filters[$filter] ?? null)) {
                $records->whereHas('program', fn (Builder $query): Builder => $query->where($column, $filters[$filter]));
            }
        }
        if (filled($filters['q'] ?? null)) {
            if (preg_match('/^ENG-(\d{4})-0*(\d{1,19})$/i', $filters['q'], $reference)) {
                $records->where('id', $reference[2])->whereYear('created_at', $reference[1]);
            } else {
                $search = '%'.$filters['q'].'%';
                $records->whereHas('program', fn (Builder $query): Builder => $query->whereLike('name', $search)->orWhereLike('provider', $search));
            }
        }

        return $records->with(['program' => fn ($program) => $program->withCount('students')])->latest('starts_on')->orderByDesc('id');
    }

    private function form(Request $request, InstitutionEngagement $record): View
    {
        $user = $request->user();
        $programOptions = $user->institutionPrograms()->orderBy('name')->orderBy('id')->get(['id', 'name', 'provider'])
            ->mapWithKeys(fn (InstitutionProgram $program): array => [$program->id => $program->provider ? $program->name.' · '.$program->provider : $program->name]);

        return view('account.institution-engagement-form', compact('user', 'record', 'programOptions') + ['section' => 'engagements']);
    }

    /** @return array<string, mixed> */
    private function validatedEngagement(Request $request): array
    {
        return $request->validate([
            'institution_program_id' => ['required', 'integer', Rule::exists(InstitutionProgram::class, 'id')->where('user_id', $request->user()->id)],
            'starts_on' => ['required', 'date_format:Y-m-d'],
            'next_session_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
            'status' => ['required', Rule::in(InstitutionEngagement::STATUSES)],
            'health' => ['nullable', Rule::in(InstitutionEngagement::HEALTH)],
            'score' => ['nullable', 'integer', 'between:0,100'],
            'participation_rate' => ['nullable', 'integer', 'between:0,100'],
            'sessions_completed' => ['required_with:sessions_planned', 'nullable', 'integer', 'between:0,10000', 'lte:sessions_planned'],
            'sessions_planned' => ['required_with:sessions_completed', 'nullable', 'integer', 'between:1,10000'],
        ]);
    }
}
