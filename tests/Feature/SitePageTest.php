<?php

namespace Tests\Feature;

use App\Models\SitePage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_published_page_uses_content_from_the_database(): void
    {
        SitePage::query()->create([
            'slug' => 'about',
            'title' => 'Dynamic About | VALYNK',
            'meta_description' => 'A database-backed page description.',
            'content' => [
                'eyebrow' => 'Dynamic label',
                'heading' => 'A Dynamic About Page',
                'intro' => 'This copy was loaded from the site_pages table.',
            ],
            'is_published' => true,
        ]);

        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('Dynamic About | VALYNK');
        $response->assertSee('A Dynamic About Page');
        $response->assertSee('This copy was loaded from the site_pages table.');
    }

    public function test_a_page_without_a_record_keeps_its_default_content(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee("We're Here to Help.");
    }

    public function test_family_solution_links_respect_the_catalogue_publication_status(): void
    {
        SitePage::query()->create([
            'slug' => 'solutions',
            'title' => 'Solutions',
            'content' => [
                'solutions' => [
                    'wellbeing' => array_replace(config('solutions.wellbeing'), ['is_published' => false]),
                ],
            ],
            'is_published' => true,
        ]);

        $this->get(route('families'))
            ->assertSee(route('solutions').'#solution-card-academic-learning')
            ->assertDontSee(route('solutions').'#solution-card-wellbeing');
    }
}
