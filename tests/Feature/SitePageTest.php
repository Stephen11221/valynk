<?php

namespace Tests\Feature;

use App\Models\SitePage;
use App\Models\User;
use Database\Seeders\SitePageSeeder;
use Dom\HTMLDocument;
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

    public function test_the_home_logo_setting_is_used_across_public_pages_and_dashboards(): void
    {
        $logo = 'images/valynk-custom-logo.webp';
        SitePage::query()->create([
            'slug' => 'home',
            'title' => 'VALYNK',
            'is_published' => true,
            'content' => ['copy' => ['navigation' => [
                'marketing_logo_path' => $logo,
                'standard_logo_path' => 'logo/logo.jpeg',
            ]]],
        ]);

        foreach (['home', 'solutions', 'login', 'register', 'get-connected'] as $name) {
            $this->get(route($name))->assertOk()
                ->assertSee(asset($logo))
                ->assertDontSee(asset('logo/logo.jpeg'));
        }

        $development = $this->get(route('development.sample'))->assertOk();
        $this->assertHeaderLogo($development->getContent(), 'header.topbar', $logo);

        $provider = User::factory()->create(['account_type' => 'Provider']);
        $this->actingAs($provider)->get(route('account.provider.overview'))->assertOk()
            ->assertSee(asset($logo))
            ->assertDontSee(asset('images/valynk-marketing-logo.webp'));

        $institution = User::factory()->create(['account_type' => 'Institution']);
        $this->actingAs($institution);
        foreach ([
            'dashboard' => 'header.institution-topbar',
            'account.institution.students.index' => 'header.institution-records-heading',
            'account.institution.students.create' => 'header.institution-records-heading',
        ] as $name => $selector) {
            $response = $this->get(route($name))->assertOk();
            $this->assertHeaderLogo($response->getContent(), $selector, $logo);
        }

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $response = $this->actingAs($admin)->get(route('admin.content'))->assertOk();
        $this->assertHeaderLogo($response->getContent(), 'header', $logo);
    }

    private function assertHeaderLogo(string $html, string $headerSelector, string $logo): void
    {
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $image = $document->querySelector($headerSelector.' img[alt="VALYNK"]');

        $this->assertSame(asset($logo), $image?->getAttribute('src'), $headerSelector);
    }

    public function test_public_navbar_links_to_and_marks_the_child_development_page(): void
    {
        $home = HTMLDocument::createFromString($this->get(route('home'))->getContent(), LIBXML_NOERROR);
        $overview = HTMLDocument::createFromString($this->get(route('development.landing'))->getContent(), LIBXML_NOERROR);
        $link = '#primary-links a[href="'.route('development.landing').'"]';

        $this->assertSame('Child Development', $home->querySelector($link)?->textContent);
        $this->assertNotNull($overview->querySelector($link.'.active[aria-current="page"]'));
        $this->assertSame(1, $overview->querySelectorAll('#primary-links [aria-current="page"]')->length);
    }

    public function test_child_development_replaces_legacy_design_defaults_and_keeps_custom_copy(): void
    {
        SitePage::query()->create([
            'slug' => 'solutions',
            'title' => 'Solutions',
            'is_published' => true,
            'content' => ['copy' => ['performance_confidence_landing' => [
                'heading' => 'Performance, Confidence',
                'image_path' => 'images/about/family.png',
                'introduction' => 'Support built around your family’s needs.',
            ]]],
        ]);

        $this->get(route('development.landing'))
            ->assertSee('Unleash Your Child’s')
            ->assertSee(asset('images/child-development-hero.webp'))
            ->assertSee(asset('images/child-development-students.webp'))
            ->assertSee('Support built around your family’s needs.');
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
