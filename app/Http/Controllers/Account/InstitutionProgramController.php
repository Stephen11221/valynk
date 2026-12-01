<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\InstitutionProgram;
use App\Models\InstitutionStudent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InstitutionProgramController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(InstitutionProgram::STATUSES)],
            'stage' => ['nullable', Rule::in(InstitutionStudent::STAGES)],
            'category' => ['nullable', 'string', 'max:100'],
            'provider' => ['nullable', 'string', 'max:180'],
            'month' => ['nullable', 'date_format:Y-m'],
            'per_page' => ['nullable', Rule::in([10, 25, 50])],
        ]);
        $catalog = $user->institutionPrograms();
        $categories = (clone $catalog)->distinct()->orderBy('category')->pluck('category');
        $providers = (clone $catalog)->whereNotNull('provider')->distinct()->orderBy('provider')->pluck('provider');

        if ($month = $filters['month'] ?? null) {
            $firstDay = Carbon::parse($month.'-01', 'Africa/Nairobi');
            $catalog->where('starts_on', '<=', $firstDay->copy()->endOfMonth()->toDateString())
                ->where(fn (Builder $query): Builder => $query->where('ends_on', '>=', $firstDay->toDateString())->orWhereNull('ends_on'));
        }

        $statusCounts = (clone $catalog)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $enrollments = DB::table('institution_program_student')->joinSub(
            (clone $catalog)->select('id', 'stage', 'category'),
            'programs',
            'programs.id',
            '=',
            'institution_program_student.institution_program_id',
        );
        $studentTotal = (clone $enrollments)->distinct()->count('institution_student_id');
        $stageCounts = (clone $enrollments)->selectRaw('stage, COUNT(*) as total')->groupBy('stage')->pluck('total', 'stage');
        $topCategories = (clone $enrollments)->selectRaw('category, COUNT(*) as total')->groupBy('category')
            ->orderByDesc('total')->orderBy('category')->limit(7)->pluck('total', 'category');

        foreach (['status', 'stage', 'category', 'provider'] as $field) {
            if (filled($filters[$field] ?? null)) {
                $catalog->where($field, $filters[$field]);
            }
        }
        if (filled($filters['q'] ?? null)) {
            $search = '%'.$filters['q'].'%';
            $catalog->where(fn (Builder $query): Builder => $query->whereLike('name', $search)
                ->orWhereLike('category', $search)->orWhereLike('provider', $search));
        }

        $programs = $catalog->withCount('students')->latest('starts_on')->orderByDesc('id')
            ->paginate((int) ($filters['per_page'] ?? 10))->appends($filters);

        return view('account.institution-programs', compact(
            'user', 'filters', 'programs', 'categories', 'providers', 'statusCounts', 'studentTotal', 'stageCounts', 'topCategories',
        ) + ['section' => 'programs']);
    }

    public function create(Request $request): View
    {
        return $this->form($request, new InstitutionProgram(['status' => 'Draft', 'starts_on' => today('Africa/Nairobi')]));
    }

    public function store(Request $request): RedirectResponse
    {
        [$details, $studentIds] = $this->validatedProgram($request);
        DB::transaction(function () use ($request, $details, $studentIds): void {
            $request->user()->institutionPrograms()->create($details)->students()->attach($studentIds);
        });

        return redirect()->route('account.institution.programs.index')->with('status', 'Program added.');
    }

    public function edit(Request $request, int $program): View
    {
        return $this->form($request, $request->user()->institutionPrograms()->findOrFail($program));
    }

    public function update(Request $request, int $program): RedirectResponse
    {
        $programs = $request->user()->institutionPrograms();
        $record = $programs->findOrFail($program);
        [$details, $studentIds] = $this->validatedProgram($request);
        DB::transaction(function () use ($programs, $record, $details, $studentIds): void {
            $locked = $programs->lockForUpdate()->findOrFail($record->id);
            $locked->update($details);
            $locked->students()->sync($studentIds);
        });

        return redirect()->route('account.institution.programs.index')->with('status', 'Program updated.');
    }

    private function form(Request $request, InstitutionProgram $record): View
    {
        $user = $request->user();
        $students = $user->institutionStudents()->orderBy('name')->orderBy('id')->get(['id', 'name', 'student_number']);
        $enrolledIds = $record->exists ? $record->students()->pluck('institution_students.id')->all() : [];

        return view('account.institution-program-form', compact('user', 'record', 'students', 'enrolledIds') + ['section' => 'programs']);
    }

    /** @return array{0: array<string, mixed>, 1: list<int|string>} */
    private function validatedProgram(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'format' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'provider' => ['nullable', 'string', 'max:180'],
            'stage' => ['required', Rule::in(InstitutionStudent::STAGES)],
            'starts_on' => ['required', 'date_format:Y-m-d'],
            'ends_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
            'status' => ['required', Rule::in(InstitutionProgram::STATUSES)],
            'student_ids' => ['sometimes', 'array', 'list'],
            'student_ids.*' => ['required', 'integer', 'distinct', 'min:1'],
        ]);
        $studentIds = Arr::pull($data, 'student_ids', []);
        if ($studentIds && $request->user()->institutionStudents()->whereKey($studentIds)->count() !== count($studentIds)) {
            throw ValidationException::withMessages(['student_ids' => 'Choose students from your institution’s roster.']);
        }

        return [$data, $studentIds];
    }
}
