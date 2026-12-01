<?php

namespace Database\Seeders;

use App\Models\SitePage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SitePageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('site-pages') as $defaults) {
            DB::transaction(function () use ($defaults): void {
                SitePage::query()->firstOrCreate(['slug' => $defaults['slug']], $defaults);
                $page = SitePage::query()->where('slug', $defaults['slug'])->lockForUpdate()->firstOrFail();

                $content = array_replace($defaults['content'], $page->content ?? []);
                $content['copy'] = $page->publicCopy();
                if ($page->slug === 'solutions') {
                    $content['solutions'] = array_replace(config('solutions'), $content['solutions'] ?? []);
                }
                $page->update(['content' => $content]);
            });
        }
    }
}
