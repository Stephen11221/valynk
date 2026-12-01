<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\InstitutionAppointment;
use App\Models\InstitutionProgram;
use App\Models\InstitutionStudent;
use App\Notifications\InstitutionActivity;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstitutionAppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'month' => ['nullable', 'date_format:Y-m'],
            'day' => ['nullable', 'date_format:Y-m-d'],
            'view' => ['nullable', Rule::in(['all'])],
        ]);
        $today = CarbonImmutable::today('Africa/Nairobi');
        $month = CarbonImmutable::parse(($filters['month'] ?? $today->format('Y-m')).'-01', 'Africa/Nairobi');
        $selectedDay = isset($filters['day']) && str_starts_with($filters['day'], $month->format('Y-m').'-') ? $filters['day'] : null;
        $records = $user->institutionAppointments()->getQuery()
            ->where('starts_at', '>=', $month->utc())
            ->where('starts_at', '<', $month->addMonth()->utc());
        $statusCounts = (clone $records)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $attendance = (clone $records)->where('status', 'Completed')->whereNotNull('attendance')
            ->selectRaw('attendance, COUNT(*) as total')->groupBy('attendance')->pluck('total', 'attendance');
        $recent = (clone $records)->with(['program', 'student'])->latest('updated_at')->orderByDesc('id')->limit(4)->get();
        $programCounts = (clone $records)->where('status', 'Upcoming')->whereNotNull('institution_program_id')
            ->selectRaw('institution_program_id, COUNT(*) as total')->with('program')
            ->groupBy('institution_program_id')->orderByDesc('total')->orderBy('institution_program_id')->limit(5)->get();

        if (filled($filters['q'] ?? null)) {
            $search = '%'.$filters['q'].'%';
            $records->where(fn (Builder $query): Builder => $query->whereLike('title', $search)
                ->orWhereLike('provider', $search)->orWhereLike('parent_name', $search)
                ->orWhereHas('program', fn (Builder $program): Builder => $program->whereLike('name', $search)->orWhereLike('provider', $search))
                ->orWhereHas('student', fn (Builder $student): Builder => $student->whereLike('name', $search)));
        }

        $calendarStatuses = (clone $records)->get(['starts_at', 'status'])
            ->groupBy(fn (InstitutionAppointment $appointment): string => $appointment->starts_at->timezone('Africa/Nairobi')->toDateString())
            ->map(fn ($appointments) => $appointments->pluck('status')->unique());
        if ($selectedDay) {
            $day = CarbonImmutable::parse($selectedDay, 'Africa/Nairobi');
            $records->where('starts_at', '>=', $day->utc())->where('starts_at', '<', $day->addDay()->utc());
        } elseif (($filters['view'] ?? null) !== 'all' && blank($filters['q'] ?? null)) {
            $records->whereIn('status', ['Upcoming', 'On Hold']);
        }

        $appointments = $records->with(['program', 'student'])->orderBy('starts_at')->orderBy('id')->paginate(6)
            ->appends(array_replace($filters, ['day' => $selectedDay]));
        $firstCalendarDay = $month->subDays($month->dayOfWeek);
        $calendarDays = array_map(fn (int $offset): CarbonImmutable => $firstCalendarDay->addDays($offset), range(0, 41));

        return view('account.institution-appointments', compact(
            'user', 'filters', 'today', 'month', 'selectedDay', 'calendarDays', 'calendarStatuses', 'appointments',
            'statusCounts', 'attendance', 'recent', 'programCounts',
        ) + ['section' => 'appointments']);
    }

    public function create(Request $request): View
    {
        $date = $request->validate(['day' => ['nullable', 'date_format:Y-m-d']])['day'] ?? today('Africa/Nairobi')->toDateString();

        return $this->form($request, new InstitutionAppointment([
            'status' => 'Upcoming', 'starts_at' => CarbonImmutable::parse($date.' 09:00', 'Africa/Nairobi')->utc(),
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        $details = $this->details($request);
        $user = $request->user();
        $appointment = DB::transaction(function () use ($user, $details): InstitutionAppointment {
            $record = $user->institutionAppointments()->create($details);
            InstitutionActivity::record($user, 'appointment', 'New appointment scheduled', $record->title.' was added to your calendar.', route('account.institution.appointments.edit', $record));

            return $record;
        });

        return $this->saved($appointment, 'Appointment scheduled.');
    }

    public function edit(Request $request, int $appointment): View
    {
        return $this->form($request, $request->user()->institutionAppointments()->findOrFail($appointment));
    }

    public function update(Request $request, int $appointment): RedirectResponse
    {
        $record = $request->user()->institutionAppointments()->findOrFail($appointment);
        $details = $this->details($request);
        DB::transaction(function () use ($request, $record, $details): void {
            $record->update($details);
            if ($record->wasChanged(['starts_at', 'status'])) {
                InstitutionActivity::record($request->user(), 'appointment', 'Appointment updated', $record->title.' · '.$record->status,
                    route('account.institution.appointments.edit', $record), $record->status === 'Cancelled');
            }
        });

        return $this->saved($record, 'Appointment updated.');
    }

    private function saved(InstitutionAppointment $record, string $message): RedirectResponse
    {
        $date = $record->starts_at->timezone('Africa/Nairobi');

        return redirect()->route('account.institution.appointments.index', ['month' => $date->format('Y-m'), 'day' => $date->toDateString()])
            ->with('status', $message);
    }

    private function form(Request $request, InstitutionAppointment $record): View
    {
        $user = $request->user();
        $programs = $user->institutionPrograms()->orderBy('name')->pluck('name', 'id');
        $students = $user->institutionStudents()->orderBy('name')->get(['name', 'id', 'student_number'])
            ->mapWithKeys(fn (InstitutionStudent $student): array => [$student->id => $student->name.' · '.$student->student_number]);

        return view('account.institution-appointment-form', compact('user', 'record', 'programs', 'students') + ['section' => 'appointments']);
    }

    /** @return array<string, mixed> */
    private function details(Request $request): array
    {
        $userId = $request->user()->id;
        $details = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'institution_program_id' => ['nullable', 'integer', Rule::exists(InstitutionProgram::class, 'id')->where('user_id', $userId)],
            'institution_student_id' => ['nullable', 'integer', Rule::exists(InstitutionStudent::class, 'id')->where('user_id', $userId)],
            'provider' => ['nullable', 'string', 'max:180'],
            'parent_name' => ['nullable', 'string', 'max:180'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'status' => ['required', Rule::in(InstitutionAppointment::STATUSES)],
            'attendance' => ['exclude_unless:status,Completed', 'nullable', Rule::in(InstitutionAppointment::ATTENDANCE)],
        ]);
        $details['starts_at'] = CarbonImmutable::parse($details['starts_at'], 'Africa/Nairobi')->utc();

        return $details + ['attendance' => null];
    }
}
