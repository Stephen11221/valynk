<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\InstitutionReferral;
use App\Models\InstitutionStudent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstitutionStudentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'stage' => ['nullable', Rule::in(InstitutionStudent::STAGES)],
            'grade' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', Rule::in(InstitutionStudent::GENDERS)],
            'status' => ['nullable', Rule::in(InstitutionStudent::STATUSES)],
            'month' => ['nullable', 'date_format:Y-m'],
            'per_page' => ['nullable', Rule::in([10, 25, 50])],
        ]);
        $roster = $user->institutionStudents();
        if ($month = $filters['month'] ?? null) {
            $firstDay = Carbon::parse($month.'-01', 'Africa/Nairobi');
            $roster->whereBetween('enrolled_on', [$firstDay->toDateString(), $firstDay->copy()->endOfMonth()->toDateString()]);
        }

        $summary = (clone $roster)->selectRaw(
            'COUNT(*) as total, AVG(age) as average_age,
            SUM(CASE WHEN gender = ? THEN 1 ELSE 0 END) as male,
            SUM(CASE WHEN gender = ? THEN 1 ELSE 0 END) as female,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active',
            ['Male', 'Female', 'Active'],
        )->first();
        $grades = $user->institutionStudents()->distinct()->orderBy('grade')->pluck('grade');
        foreach (['stage', 'grade', 'gender', 'status'] as $field) {
            if (filled($filters[$field] ?? null)) {
                $roster->where($field, $filters[$field]);
            }
        }

        if (filled($filters['q'] ?? null)) {
            $search = '%'.$filters['q'].'%';
            $roster->where(fn (Builder $query): Builder => $query->whereLike('name', $search)->orWhereLike('student_number', $search));
        }

        $students = $roster->with('latestReferral')->withCount(['referrals as engagements_count' => fn (Builder $query): Builder => $query
            ->where('status', 'Matched')->whereIn('stage', InstitutionReferral::ENGAGEMENT_STAGES)])
            ->latest('enrolled_on')->orderByDesc('id')->paginate((int) ($filters['per_page'] ?? 10))->appends($filters);

        return view('account.institution-students', compact('user', 'filters', 'students', 'summary', 'grades') + ['section' => 'students']);
    }

    public function create(Request $request): View
    {
        return $this->form($request, new InstitutionStudent(['status' => 'Active', 'enrolled_on' => today('Africa/Nairobi')]));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->institutionStudents()->create($this->validatedStudent($request));

        return redirect()->route('account.institution.students.index')->with('status', 'Student added.');
    }

    public function edit(Request $request, int $student): View
    {
        return $this->form($request, $request->user()->institutionStudents()->findOrFail($student));
    }

    public function update(Request $request, int $student): RedirectResponse
    {
        $record = $request->user()->institutionStudents()->findOrFail($student);
        $record->update($this->validatedStudent($request, $record));

        return redirect()->route('account.institution.students.index')->with('status', 'Student updated.');
    }

    private function form(Request $request, InstitutionStudent $student): View
    {
        return view('account.institution-record-form', [
            'user' => $request->user(),
            'section' => 'students',
            'record' => $student,
        ]);
    }

    /** @return array<string, mixed> */
    private function validatedStudent(Request $request, ?InstitutionStudent $student = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'student_number' => ['required', 'string', 'max:50', Rule::unique(InstitutionStudent::class)
                ->where('user_id', $request->user()->id)->ignore($student)],
            'grade' => ['required', 'string', 'max:30'],
            'stage' => ['required', Rule::in(InstitutionStudent::STAGES)],
            'age' => ['required', 'integer', 'between:0,120'],
            'gender' => ['required', Rule::in(InstitutionStudent::GENDERS)],
            'enrolled_on' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(InstitutionStudent::STATUSES)],
        ]);
    }
}
