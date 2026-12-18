<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SitePage extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'title',
        'meta_description',
        'content',
        'is_published',
    ];

    /** @return array<string, array<string, string|null>> */
    public function publicCopy(): array
    {
        $defaults = config('site-page-copy.'.$this->slug, []);
        $saved = $this->content['copy'] ?? [];

        foreach ($defaults as $section => $fields) {
            $defaults[$section] = array_replace($fields, array_intersect_key($saved[$section] ?? [], $fields));
        }

        return $defaults;
    }

    /** @return array{single: int, growth: int, group: int, group_discount: int} */
    public function masterclassRates(): array
    {
        $defaults = [
            'single' => config('masterclasses.plans.single.price'),
            'growth' => config('masterclasses.plans.growth.price'),
            'group' => config('masterclasses.plans.group.price'),
            'group_discount' => config('masterclasses.group_discount'),
        ];

        return array_replace($defaults, array_intersect_key($this->content['masterclass_rates'] ?? [], $defaults));
    }

    public function contactAddress(): string
    {
        return ($this->content['copy']['contact_details']['email_address'] ?? null) ?: config('mail.contact_address');
    }

    /** @return array<string, array<string, mixed>> */
    public function solutionDetails(): array
    {
        $solutions = array_replace(config('solutions'), $this->content['solutions'] ?? []);
        $deletedSolutions = array_filter((array) ($this->content['deleted_solutions'] ?? []), 'is_string');
        foreach ($deletedSolutions as $deletedSolution) {
            unset($solutions[$deletedSolution]);
        }

        foreach ($solutions as &$details) {
            $details['display_image_url'] = ! empty($details['image_path'])
                ? Storage::disk('public')->url($details['image_path'])
                : ($details['image_url'] ?? null);
        }
        unset($details);

        return $solutions;
    }

    /** @return array<string, array<string, mixed>> */
    public static function familyPrograms(): array
    {
        $page = self::query()->firstWhere('slug', 'solutions');

        return $page && ! $page->is_published ? [] :
            array_diff_key(($page ?? new self)->publicSolutionDetails(), ['wellbeing' => true]);
    }

    /** @return array<string, array<string, mixed>> */
    public function publicSolutionDetails(): array
    {
        $solutions = array_filter(
            $this->solutionDetails(),
            fn (array $solution): bool => (bool) ($solution['is_published'] ?? false),
        );

        foreach ($solutions as &$solution) {
            $usesLegacyDefaultCta = ! isset($solution['cta_route']) || $solution['cta_route'] === 'get-connected';
            if ($usesLegacyDefaultCta) {
                $solution['cta_route'] = 'register';
            }
            if (! isset($solution['cta_label'])) {
                $solution['cta_label'] = $solution['cta_route'] === 'register' ? 'Create Account' : 'Continue';
            } elseif ($usesLegacyDefaultCta && $solution['cta_label'] === 'Get Connected') {
                $solution['cta_label'] = 'Create Account';
            }
        }
        unset($solution);

        return $solutions;
    }

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_published' => 'boolean',
        ];
    }
}
