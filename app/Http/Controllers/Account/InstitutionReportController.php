<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\InstitutionProgram;
use App\Services\InstitutionImpactReport;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InstitutionReportController extends Controller
{
    public function index(Request $request, InstitutionImpactReport $report): View
    {
        $user = $request->user();
        $filters = $this->filters($request);
        $data = $report->build($user, $filters);

        return view('account.institution-reports', compact('user', 'filters') + $data + ['section' => 'reports']);
    }

    public function export(Request $request, InstitutionImpactReport $report): StreamedResponse
    {
        $type = $request->validate(['report' => ['nullable', Rule::in(['overview', 'programs', 'outcomes', 'stages'])]])['report'] ?? 'overview';
        $data = $report->build($request->user(), $this->filters($request));

        return response()->streamDownload(function () use ($data, $type): void {
            $output = fopen('php://output', 'w');
            $write = static function (array $row) use ($output): void {
                fputcsv($output, array_map(
                    static fn ($value) => is_string($value) && preg_match('/^(?:[\t\r\n]|\s*[=+@\-])/u', $value) ? "'".$value : $value,
                    $row,
                ), escape: '');
            };
            $write(['Reporting period', $data['start']->toDateString(), $data['end']->toDateString()]);
            $current = $data['current'];
            if (in_array($type, ['overview', 'outcomes'], true)) {
                $write(['Metric', 'Value']);
                if ($type === 'overview') {
                    $write(['Total Students', $current['students']]);
                    $write(['Engagements', $current['engagements']]);
                    $write(['Satisfaction Rate', 'Unavailable']);
                    $write(['Total Spend', 'Unavailable']);
                }
                $write(['Programs Completed', $current['completions']]);
                $write(['Average Recorded Engagement Score (%)', $current['impact']]);
                $write(['Average Student Participation (%)', $current['participation']]);
                $write(['Sessions Completed', $current['sessions_completed']]);
                $write(['Sessions Planned', $current['sessions_planned']]);
            }
            if (in_array($type, ['overview', 'programs'], true)) {
                $write(['Program', 'Students Enrolled', 'Engagements', 'Completed Engagements', 'Engagement Completion Rate (%)', 'Average Recorded Engagement Score (%)']);
                foreach ($data['programPerformance'] as $program) {
                    $write([$program->name, $program->students_count, $program->engagement_total, $program->completed_total,
                        $program->engagement_total ? round(100 * $program->completed_total / $program->engagement_total, 1) : null, $program->impact_score]);
                }
            }
            if (in_array($type, ['overview', 'stages'], true)) {
                $write(['Stage', 'Students']);
                foreach ($data['stageCounts'] as $stage => $count) {
                    $write([$stage, $count]);
                }
            }
            fclose($output);
        }, 'institution-'.$type.'-report.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store']);
    }

    /** @return array<string, mixed> */
    private function filters(Request $request): array
    {
        $today = CarbonImmutable::today('Africa/Nairobi');
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'month' => ['nullable', 'date_format:Y-m', 'before_or_equal:'.$today->format('Y-m')],
            'program' => ['nullable', 'integer', Rule::exists(InstitutionProgram::class, 'id')->where('user_id', $request->user()->id)],
            'period' => ['nullable', Rule::in(['mtd', 'qtd', 'ytd', 'custom'])],
            'from' => ['exclude_unless:period,custom', 'required', 'date_format:Y-m-d', 'before_or_equal:'.$today->toDateString()],
            'to' => ['exclude_unless:period,custom', 'required', 'date_format:Y-m-d', 'after_or_equal:from', 'before_or_equal:'.$today->toDateString()],
            'trend_grain' => ['nullable', Rule::in(['daily', 'weekly', 'monthly'])],
            'score_grain' => ['nullable', Rule::in(['daily', 'weekly', 'monthly'])],
        ]);
        if (($filters['period'] ?? null) === 'custom'
            && CarbonImmutable::parse($filters['from'])->diffInDays(CarbonImmutable::parse($filters['to'])) > 365) {
            throw ValidationException::withMessages(['to' => 'Choose a custom reporting period of up to 366 days.']);
        }

        return Arr::whereNotNull($filters);
    }
}
