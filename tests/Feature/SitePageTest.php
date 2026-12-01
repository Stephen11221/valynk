<?php

namespace Tests\Feature;

use App\Models\SitePage;
use Database\Seeders\SitePageSeeder;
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

    public function test_seeding_preserves_edits_and_populates_database_copy_for_public_pages(): void
    {
        $home = SitePage::query()->create([
            'slug' => 'home',
            'title' => 'Custom home title',
            'is_published' => true,
            'content' => ['copy' => [
                'navigation' => ['about' => 'Meet VALYNK'],
                'footer' => ['description' => 'Shared footer text.'],
            ]],
        ]);
        $catalogue = SitePage::query()->create([
            'slug' => 'solutions',
            'title' => 'Solutions',
            'is_published' => true,
            'content' => [
                'copy' => ['performance_confidence_landing' => ['support_heading' => 'Explore support areas']],
                'solutions' => ['wellbeing' => array_replace(config('solutions.wellbeing'), ['is_published' => false])],
            ],
        ]);

        $this->seed(SitePageSeeder::class);
        $this->seed(SitePageSeeder::class);

        $this->assertDatabaseCount('site_pages', count(config('site-pages')));
        $this->assertSame('Custom home title', $home->fresh()->title);
        $this->assertFalse($catalogue->fresh()->content['solutions']['wellbeing']['is_published']);
        $this->assertSame(config('solutions.academic-learning.title'), $catalogue->fresh()->content['solutions']['academic-learning']['title']);
        $this->assertSame('About VALYNK', SitePage::query()->firstWhere('slug', 'about')->content['eyebrow']);
        $this->assertSame('KES 1,500', SitePage::query()->firstWhere('slug', 'pricing')->content['copy']['plans']['individual_monthly_price']);

        $this->get(route('about'))->assertOk()->assertSee('Meet VALYNK')->assertSee('Shared footer text.');
        $this->get(route('password.request'))->assertOk()->assertSee('Meet VALYNK');
        $this->get(route('development.login'))->assertOk()->assertSee('Meet VALYNK');
        $this->get(route('development.landing'))->assertOk()->assertSee('Explore support areas');
    }
}
