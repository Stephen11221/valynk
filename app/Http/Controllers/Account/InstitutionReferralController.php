<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\InstitutionReferral;
use App\Models\InstitutionStudent;
use App\Notifications\InstitutionActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstitutionReferralController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(InstitutionReferral::STATUSES)],
            'program' => ['nullable', 'string', 'max:255'],
            'stage' => ['nullable', Rule::in(InstitutionReferral::STAGES)],
            'month' => ['nullable', 'date_format:Y-m'],
            'per_page' => ['nullable', Rule::in([10, 25, 50])],
        ]);
        $records = $user->institutionReferrals()->getQuery();
        if ($month = $filters['month'] ?? null) {
            $firstDay = Carbon::parse($month.'-01', 'Africa/Nairobi');
            $records->whereBetween('referred_on', [$firstDay->toDateString(), $firstDay->copy()->endOfMonth()->toDateString()]);
        }

        $statusCounts = (clone $records)->selectRaw('institution_referrals.status, COUNT(*) as total')
            ->groupBy('institution_referrals.status')->get()->pluck('total', 'status');
        $topPrograms = (clone $records)->selectRaw('program, COUNT(*) as total')
            ->groupBy('program')->orderByDesc('total')->orderBy('program')->limit(5)->get()->pluck('total', 'program');
        $recentReferrals = (clone $records)->select('institution_referrals.*')->with('student')->latest('institution_referrals.updated_at')
            ->orderByDesc('institution_referrals.id')->limit(4)->get();
        $programs = $user->institutionReferrals()->select('program')->distinct()->orderBy('program')->pluck('program');

        foreach (['status', 'program', 'stage'] as $field) {
            if (filled($filters[$field] ?? null)) {
                $records->where('institution_referrals.'.$field, $filters[$field]);
            }
        }

        if (filled($filters['q'] ?? null)) {
            $search = '%'.$filters['q'].'%';
            $records->where(fn (Builder $query): Builder => $query->whereLike('program', $search)->orWhereLike('matched_with', $search)
                ->orWhereHas('student', fn (Builder $student): Builder => $student->whereLike('institution_students.name', $search)));
        }

        $referrals = $records->select('institution_referrals.*')->with('student')->latest('referred_on')->orderByDesc('institution_referrals.id')
            ->paginate((int) ($filters['per_page'] ?? 10))->appends($filters);

        return view('account.institution-referrals', compact('user', 'filters', 'referrals', 'statusCounts', 'topPrograms', 'recentReferrals', 'programs') + ['section' => 'referrals']);
    }

    public function create(Request $request): View
    {
        return $this->form($request, new InstitutionReferral([
            'referred_on' => today('Africa/Nairobi'), 'status' => 'Pending', 'stage' => 'Discovery',
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        $details = $this->validatedReferral($request);
        $student = $request->user()->institutionStudents()->findOrFail($details['institution_student_id']);
        DB::transaction(function () use ($request, $student, $details): void {
            $record = $student->referrals()->create($details);
            InstitutionActivity::record($request->user(), 'referral', 'New referral recorded', 'A referral for '.$record->program.' was added.',
                route('account.institution.referrals.edit', $record));
        });

        return redirect()->route('account.institution.referrals.index')->with('status', 'Referral added.');
    }

    public function edit(Request $request, int $referral): View
    {
        return $this->form($request, $request->user()->institutionReferrals()->findOrFail($referral));
    }

    public function update(Request $request, int $referral): RedirectResponse
    {
        $record = $request->user()->institutionReferrals()->findOrFail($referral);
        $details = $this->validatedReferral($request);
        DB::transaction(function () use ($request, $record, $details): void {
            $record->update($details);
            if ($record->wasChanged('status')) {
                InstitutionActivity::record($request->user(), 'referral', 'Referral status updated', $record->program.' · '.$record->status,
                    route('account.institution.referrals.edit', $record));
            }
        });

        return redirect()->route('account.institution.referrals.index')->with('status', 'Referral updated.');
    }

    private function form(Request $request, InstitutionReferral $referral): View
    {
        $user = $request->user();
        $studentOptions = $user->institutionStudents()->orderBy('name')->get(['id', 'name', 'student_number'])
            ->mapWithKeys(fn (InstitutionStudent $student): array => [$student->id => $student->name.' · '.$student->student_number]);

        return view('account.institution-record-form', ['user' => $user, 'section' => 'referrals', 'record' => $referral, 'studentOptions' => $studentOptions]);
    }

    /** @return array<string, mixed> */
    private function validatedReferral(Request $request): array
    {
        $details = $request->validate([
            'institution_student_id' => ['required', 'integer', Rule::exists(InstitutionStudent::class, 'id')->where('user_id', $request->user()->id)],
            'program' => ['required', 'string', 'max:255'],
            'referred_on' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(InstitutionReferral::STATUSES)],
            'stage' => ['required', Rule::in(InstitutionReferral::STAGES)],
            'matched_with' => ['exclude_unless:status,Matched', 'required', 'string', 'max:255'],
            'matched_on' => ['exclude_unless:status,Matched', 'required', 'date_format:Y-m-d', 'after_or_equal:referred_on'],
            'score' => ['exclude_unless:status,Matched', 'nullable', 'integer', 'between:0,100'],
        ]);

        return $details + ['matched_with' => null, 'matched_on' => null, 'score' => null];
    }
}
