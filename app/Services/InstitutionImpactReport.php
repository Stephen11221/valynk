<?php

namespace App\Services;

use App\Models\InstitutionEngagement;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class InstitutionImpactReport
{
    /** @param array<string, mixed> $filters */
    public function build(User $institution, array $filters): array
    {
        $generatedAt = CarbonImmutable::now('Africa/Nairobi');
        $period = $filters['period'] ?? 'mtd';
        $anchor = isset($filters['month'])
            ? CarbonImmutable::parse($filters['month'].'-01', 'Africa/Nairobi')->endOfMonth()->min($generatedAt)
            : $generatedAt;
        $start = match ($period) {
            'qtd' => $anchor->startOfQuarter(),
            'ytd' => $anchor->startOfYear(),
            'custom' => CarbonImmutable::parse($filters['from'], 'Africa/Nairobi'),
            default => $anchor->startOfMonth(),
        };
        $end = $period === 'custom' ? CarbonImmutable::parse($filters['to'], 'Africa/Nairobi') : $anchor->startOfDay();
        $days = (int) $start->diffInDays($end);
        $previousStart = match ($period) {
            'qtd' => $start->subQuarter(),
            'ytd' => $start->subYear(),
            'custom' => $start->subDays($days + 1),
            default => $start->subMonth(),
        };
        $previousEnd = $previousStart->addDays($days)->min($start->subDay());
        $catalog = $institution->institutionPrograms()->getQuery();
        $programOptions = (clone $catalog)->orderBy('name')->orderBy('id')->pluck('name', 'id');
        if (isset($filters['program'])) {
            $catalog->whereKey($filters['program']);
        }

        $engagements = InstitutionEngagement::query()->whereIn('institution_program_id', (clone $catalog)->select('id')->toBase());
        $roster = $institution->institutionStudents()->getQuery();
        if (isset($filters['program'])) {
            $roster->whereIn('id', fn ($query) => $query->select('institution_student_id')->from('institution_program_student')
                ->where('institution_program_id', $filters['program']));
        }

        $current = $this->summary($catalog, $engagements, $roster, $start, $end);
        $previous = $this->summary($catalog, $engagements, $roster, $previousStart, $previousEnd);
        $stageCounts = (clone $roster)->where('enrolled_on', '<=', $end->toDateString())
            ->selectRaw('stage, COUNT(*) AS total')->groupBy('stage')->pluck('total', 'stage');

        $dateRange = [$start->toDateString(), $end->toDateString()];
        $programPerformance = (clone $catalog)->withCount('students')
            ->addSelect([
                'engagement_total' => InstitutionEngagement::query()->selectRaw('COUNT(*)')
                    ->whereColumn('institution_program_id', 'institution_programs.id')->whereBetween('starts_on', $dateRange),
                'completed_total' => InstitutionEngagement::query()->selectRaw('COUNT(*)')
                    ->whereColumn('institution_program_id', 'institution_programs.id')->whereBetween('starts_on', $dateRange)->where('status', 'Completed'),
                'impact_score' => InstitutionEngagement::query()->selectRaw('AVG(score)')
                    ->whereColumn('institution_program_id', 'institution_programs.id')->whereBetween('starts_on', $dateRange),
            ])
            ->orderByDesc('engagement_total')->orderBy('name')->orderBy('id')->get();
        $rankedPrograms = $programPerformance->whereNotNull('impact_score')->sortByDesc('impact_score')->take(5);

        $daily = $this->daily($engagements, $start, $end);
        $previousDaily = $this->daily($engagements, $previousStart, $previousEnd);
        $defaultGrain = $days < 45 ? 'daily' : ($days < 120 ? 'weekly' : 'monthly');
        $trendGrain = $filters['trend_grain'] ?? $defaultGrain;
        $scoreGrain = $filters['score_grain'] ?? $defaultGrain;
        $trend = $this->timeline($start, $end, $trendGrain, $daily);
        $comparison = $this->timeline($previousStart, $previousEnd, $trendGrain, $previousDaily);
        $trend = array_map(fn (array $point, int $index): array => $point + ['previous' => $comparison[$index]['count'] ?? null], $trend, array_keys($trend));
        $scores = $this->timeline($start, $end, $scoreGrain, $daily);

        return compact(
            'generatedAt', 'period', 'start', 'end', 'previousStart', 'previousEnd', 'current', 'previous',
            'stageCounts', 'programPerformance', 'rankedPrograms', 'programOptions', 'trend', 'scores', 'trendGrain', 'scoreGrain',
        );
    }

    /** @return array{students: int, engagements: int, completions: int, impact: float|null, participation: float|null, sessions_completed: int|null, sessions_planned: int|null} */
    private function summary(Builder $catalog, Builder $engagements, Builder $roster, CarbonImmutable $start, CarbonImmutable $end): array
    {
        $dates = [$start->toDateString(), $end->toDateString()];
        $totals = (clone $engagements)->whereBetween('starts_on', $dates)
            ->selectRaw('COUNT(*) AS total, AVG(score) AS impact, AVG(participation_rate) AS participation,
                SUM(sessions_completed) AS sessions_completed, SUM(sessions_planned) AS sessions_planned')->first();

        return [
            'students' => (clone $roster)->where('enrolled_on', '<=', $dates[1])->count(),
            'engagements' => (int) $totals->total,
            'completions' => (clone $catalog)->where('status', 'Completed')->whereRaw('COALESCE(ends_on, starts_on) BETWEEN ? AND ?', $dates)->count(),
            'impact' => $totals->impact === null ? null : (float) $totals->impact,
            'participation' => $totals->participation === null ? null : (float) $totals->participation,
            'sessions_completed' => $totals->sessions_completed === null ? null : (int) $totals->sessions_completed,
            'sessions_planned' => $totals->sessions_planned === null ? null : (int) $totals->sessions_planned,
        ];
    }

    private function daily(Builder $engagements, CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        return (clone $engagements)->whereBetween('starts_on', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('starts_on, COUNT(*) AS total, SUM(score) AS score_total, COUNT(score) AS scored')
            ->groupBy('starts_on')->get()->keyBy(fn (InstitutionEngagement $row): string => $row->starts_on->toDateString());
    }

    /** @return list<array{label: string, count: int, score: float|null}> */
    private function timeline(CarbonImmutable $start, CarbonImmutable $end, string $grain, Collection $daily): array
    {
        $points = [];
        for ($bucket = $start; $bucket->lte($end); $bucket = $bucketEnd->addDay()) {
            $bucketEnd = match ($grain) {
                'weekly' => $bucket->addDays(6)->min($end),
                'monthly' => $bucket->endOfMonth()->startOfDay()->min($end),
                default => $bucket,
            };
            $count = $scored = $scoreTotal = 0;
            for ($date = $bucket; $date->lte($bucketEnd); $date = $date->addDay()) {
                $row = $daily->get($date->toDateString());
                $count += (int) ($row?->total ?? 0);
                $scored += (int) ($row?->scored ?? 0);
                $scoreTotal += (int) ($row?->score_total ?? 0);
            }
            $points[] = [
                'label' => $grain === 'monthly' ? $bucket->format('M Y') : $bucket->format('j M'),
                'count' => $count,
                'score' => $scored ? round($scoreTotal / $scored, 1) : null,
            ];
        }

        return $points;
    }
}
