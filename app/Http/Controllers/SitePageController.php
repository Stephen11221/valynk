<?php

namespace App\Http\Controllers;

use App\Models\SitePage;
use Illuminate\View\View;

class SitePageController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const VIEWS = [
        'home' => 'welcome',
        'about' => 'about',
        'families' => 'families',
        'providers' => 'providers',
        'institutions' => 'institutions',
        'contact' => 'contact',
        'solutions' => 'solutions',
        'login' => 'login',
        'register' => 'register',
    ];

    /**
     * @var list<string>
     */
    private const CHILD_DEVELOPMENT_SOLUTION_KEYS = [
        'academic-learning',
        'career-discovery',
        'talent-ability',
        'leadership-life',
        'digital-skills',
        'specialised-support',
    ];

    public function show(string $slug): View
    {
        abort_unless(array_key_exists($slug, self::VIEWS), 404);

        $slugs = [$slug, 'home'];
        if (in_array($slug, ['home', 'families'], true)) {
            $slugs[] = 'solutions';
        }

        $pages = SitePage::query()->whereIn('slug', array_unique($slugs))->get()->keyBy('slug');
        $page = $pages->get($slug) ?? new SitePage(['slug' => $slug]);
        $copy = $page->publicCopy();
        $sharedCopy = $slug === 'home'
            ? $copy
            : ($pages->get('home') ?? new SitePage(['slug' => 'home']))->publicCopy();

        abort_if($page->exists && ! $page->is_published, 404);

        $solutionPage = match ($slug) {
            'solutions' => $page,
            'home', 'families' => $pages->get('solutions') ?? new SitePage,
            default => null,
        };

        $solutions = $solutionPage && $solutionPage->is_published !== false
            ? array_filter($solutionPage->solutionDetails(), fn (array $solution): bool => $solution['is_published'])
            : [];
        if ($slug === 'home') {
            $solutions = array_filter($solutions, fn (array $solution): bool => (bool) ($solution['show_on_homepage'] ?? false));
        }
        if ($slug === 'solutions') {
            $solutions = array_intersect_key($solutions, array_flip(self::CHILD_DEVELOPMENT_SOLUTION_KEYS));
            foreach ($solutions as &$solution) {
                if ($solution['cta_route'] === 'get-connected') {
                    $solution['cta_route'] = 'register';
                    if ($solution['cta_label'] === 'Get Connected') {
                        $solution['cta_label'] = 'Create Account';
                    }
                }
            }
            unset($solution);
        }

        $data = compact('page', 'copy', 'sharedCopy', 'solutions');
        if ($slug === 'contact') {
            $data['contactAddress'] = $page->contactAddress();
        }

        return view(self::VIEWS[$slug], $data);
    }
}
