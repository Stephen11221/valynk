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
        'how-it-works' => 'how-it-works',
        'families' => 'families',
        'providers' => 'providers',
        'institutions' => 'institutions',
        'pricing' => 'pricing',
        'contact' => 'contact',
        'solutions' => 'solutions',
        'login' => 'login',
        'register' => 'register',
    ];

    public function show(string $slug): View
    {
        abort_unless(array_key_exists($slug, self::VIEWS), 404);

        $slugs = [$slug, 'home'];
        if ($slug === 'families') {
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
            'families' => $pages->get('solutions') ?? new SitePage,
            default => null,
        };

        $solutions = $solutionPage && $solutionPage->is_published !== false
            ? array_filter($solutionPage->solutionDetails(), fn (array $solution): bool => $solution['is_published'])
            : [];

        $data = compact('page', 'copy', 'sharedCopy', 'solutions');
        if ($slug === 'contact') {
            $data['contactAddress'] = $page->contactAddress();
        }

        return view(self::VIEWS[$slug], $data);
    }
}
