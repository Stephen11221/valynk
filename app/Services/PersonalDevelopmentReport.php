<?php

namespace App\Services;

use App\Models\DevelopmentAssessment;

class PersonalDevelopmentReport
{
    /** @return array{areas: array, strengths: array, focus: array, actions: array, observed: int} */
    public function sectionSummary(DevelopmentAssessment $assessment): array
    {
        $ratings = config('development.assessment_ratings');
        $scores = ['always' => 5, 'often' => 4, 'sometimes' => 3, 'rarely' => 2, 'never' => 1];
        $answers = $assessment->answers['development_sections'];
        $areas = $strengths = $focus = [];
        $observed = 0;

        foreach (config('development.assessment_sections') as $section) {
            $sectionScores = [];
            foreach ($section['questions'] as $key => $question) {
                $answer = $answers[$key] ?? 'unobserved';
                if (! isset($scores[$answer])) {
                    continue;
                }
                $score = $scores[$answer];
                $sectionScores[] = $score;
                $observation = ['question' => $question, 'answer' => $ratings[$answer]];
                if ($score >= 4) {
                    $strengths[$key] = $observation;
                } else {
                    $focus[$key] = $observation;
                }
            }
            $count = count($sectionScores);
            $observed += $count;
            $areas[] = ['title' => $section['title'], 'observed' => $count, 'score' => $count ? round(array_sum($sectionScores) / $count, 1) : null];
        }

        $recommendations = config('development.assessment_priorities');
        $relatedPriorities = ['growth' => 'confidence', 'outlook' => 'confidence', 'initiative' => 'responsibility', 'performance' => 'strategies'];
        $observedPriorities = array_map(fn (string $key): string => $relatedPriorities[$key] ?? $key, array_keys($focus));
        $priorities = array_values(array_unique(array_merge($assessment->answers['development_priorities'] ?? [], $observedPriorities)));
        $actions = [];
        foreach (array_slice($priorities, 0, 4) as $priority) {
            $actions[] = $recommendations[$priority];
        }

        return compact('areas', 'strengths', 'focus', 'actions', 'observed');
    }

    /** @return list<string> */
    public function documentLines(DevelopmentAssessment $assessment, string $document): array
    {
        $report = $this->sectionSummary($assessment);
        $isPlan = $document === 'plan';
        $child = $assessment->child;
        $lines = [
            'VALYNK | '.($isPlan ? 'Personalised Development Starter Plan' : 'Development Report - Complimentary Summary'),
            'Confidential',
            $child->name.' | Age '.$child->age.' | '.$child->grade,
            'Assessment submitted '.$assessment->consented_at->timezone('Africa/Nairobi')->format('j F Y'),
        ];

        if ($isPlan) {
            array_push($lines, '', 'Suggested duration: 12 weeks', 'Review progress in weeks 6 and 12.', '', 'Development Focus & Actions at Home');
        } else {
            array_push($lines, '', 'Assessment Breakdown by Area');
            foreach ($report['areas'] as $area) {
                $score = $area['observed'] ? number_format($area['score'], 1).' / 5 ('.$area['observed'].' observed)' : 'No observations yet';
                $lines[] = $area['title'].': '.$score;
            }
            foreach (['strengths' => 'What’s Working Well', 'focus' => 'Key Development Areas'] as $key => $heading) {
                array_push($lines, '', $heading);
                if ($report[$key] === []) {
                    $lines[] = 'No observations in this category.';
                }
                foreach ($report[$key] as $observation) {
                    $lines[] = $observation['answer'].' - '.$observation['question'];
                }
            }
            array_push($lines, '', 'Recommended Next Steps');
        }

        foreach ($report['actions'] as [$focus, $action]) {
            $lines[] = $focus.': '.$action;
        }
        if ($report['actions'] === []) {
            $lines[] = 'Choose one skill to observe together or select priorities in the assessment review.';
        }
        array_push($lines, '', 'This document reflects the submitted observations and is not a clinical assessment.');

        return $lines;
    }

    /**
     * @return array{strengths: list<array<string, mixed>>, development: list<array<string, mixed>>, recommendations: list<string>, observations: list<array<string, mixed>>}
     */
    public function build(DevelopmentAssessment $assessment): array
    {
        $titles = ['confidence' => 'Self-Confidence', 'resilience' => 'Positive Mindset', 'focus' => 'Focus & Discipline', 'routines' => 'Consistency', 'motivation' => 'Motivation & Purpose', 'goals' => 'Goal Setting'];
        $recommendations = ['confidence' => 'Build self-confidence through small, achievable challenges.', 'resilience' => 'Practise learning from mistakes and trying again.', 'focus' => 'Build stronger study habits with short, focused tasks.', 'routines' => 'Create a consistent routine and celebrate follow-through.', 'motivation' => 'Connect learning activities with your child’s interests.', 'goals' => 'Set one meaningful goal and plan manageable next steps.'];
        $observations = [];
        foreach (config('development.mindset_questions') as $question) {
            $answer = data_get($assessment->answers, 'personal_development.'.$question['key']);
            $index = array_search($answer, array_keys($question['options']), true);
            if ($index === false) {
                continue;
            }
            $uncertain = str_contains($answer, 'not sure');
            $observations[] = [
                'key' => $question['key'], 'area' => $question['area'], 'title' => $titles[$question['key']], 'icon' => $question['icon'],
                'question' => $question['label'], 'answer' => $answer, 'description' => $question['options'][$answer],
                'strength' => ! $uncertain && $index <= 1, 'development' => $uncertain || $index >= 1,
                'priority' => $uncertain ? 1 : $index,
                'recommendation' => $uncertain ? 'Explore '.strtolower($titles[$question['key']]).' together and observe what support helps.' : $recommendations[$question['key']],
            ];
        }
        $strengths = [];
        $development = [];
        foreach ($observations as $item) {
            if ($item['strength']) {
                $strengths[$item['area']] ??= $item;
            }
            if ($item['development'] && (! isset($development[$item['area']]) || $item['priority'] > $development[$item['area']]['priority'])) {
                $development[$item['area']] = $item;
            }
        }
        $priorities = $observations;
        usort($priorities, fn (array $first, array $second): int => $second['priority'] <=> $first['priority']);

        $areaPriorities = [];
        foreach ($priorities as $item) {
            $areaPriorities[$item['area']] ??= $item;
        }

        return [
            'strengths' => array_values($strengths),
            'development' => array_values($development),
            'recommendations' => array_column(array_values($areaPriorities), 'recommendation'),
            'observations' => $observations,
        ];
    }
}
