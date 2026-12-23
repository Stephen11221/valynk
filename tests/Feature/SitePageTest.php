<?php

namespace Tests\Feature;

use App\Models\MasterclassBooking;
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

    public function test_the_legacy_families_url_permanently_redirects_to_child_development(): void
    {
        $this->get(route('families'))
            ->assertMovedPermanently()
            ->assertRedirect(route('development.landing'));
    }

    public function test_the_public_homepage_does_not_link_to_the_removed_families_page(): void
    {
        $this->get(route('home'))
            ->assertDontSee(route('families'));
    }

    public function test_homepage_uses_the_gateway_design_and_retains_custom_hero_content(): void
    {
        $page = SitePage::query()->create([
            'slug' => 'home',
            'title' => 'VALYNK',
            'is_published' => true,
            'content' => ['copy' => ['hero' => [
                'image_path' => 'images/home-hero.webp',
                'image_description' => 'Professionals collaborating around a laptop',
            ]]],
        ]);

        $document = HTMLDocument::createFromString($this->get(route('home'))->getContent(), LIBXML_NOERROR);

        $this->assertSame(asset('images/valynk-family-hero.webp'), $document->querySelector('#home-hero img')?->getAttribute('src'));
        $this->assertSame(6, $document->querySelectorAll('.complimentary-list > li')->length);
        $this->assertSame(route('complimentary-child-development'), $document->querySelector('.complimentary-path .integrated-cta')?->getAttribute('href'));
        $this->assertNotNull($document->querySelector('#child-more-concerns summary'));

        $page->update(['content' => [
            'heading' => 'A custom heading',
            'intro' => 'A custom introduction.',
            'copy' => ['hero' => ['image_path' => 'images/families-hero.webp', 'image_description' => 'A family']],
        ]]);

        $this->get(route('home'))
            ->assertSee('A custom heading')
            ->assertSee('A custom introduction.')
            ->assertSee(asset('images/families-hero.webp'));
    }

    public function test_child_development_design_is_only_on_the_child_development_page(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Child Development Programs')
            ->assertDontSee('Our Flagship Program');

        $this->get(route('development.landing'))->assertOk()
            ->assertSee('Every child has a unique')
            ->assertSee('Our Flagship Program')
            ->assertSee(asset('images/development-flagship.webp'))
            ->assertSee(asset('images/development-academic-learning.webp'))
            ->assertSee('data-solution-open="solution-performance-confidence"', false);
    }

    public function test_child_development_dialogs_use_the_selected_solution_artwork_and_respect_custom_images(): void
    {
        SitePage::query()->create([
            'slug' => 'solutions',
            'title' => 'Solutions',
            'content' => ['solutions' => [
                'academic-learning' => array_replace(config('solutions.academic-learning'), ['image_url' => 'https://example.test/academic.jpg']),
            ]],
            'is_published' => true,
        ]);

        $document = HTMLDocument::createFromString($this->get(route('development.landing'))->assertOk()->getContent(), LIBXML_NOERROR);

        foreach ([
            'performance-confidence' => asset('images/development-flagship.webp'),
            'academic-learning' => 'https://example.test/academic.jpg',
            'career-discovery' => asset('images/development-career-discovery.webp'),
            'talent-ability' => asset('images/development-talent-ability.webp'),
            'leadership-life' => asset('images/development-leadership-life.webp'),
            'digital-skills' => asset('images/development-digital-skills.webp'),
            'specialised-support' => asset('images/development-specialised-support.webp'),
        ] as $key => $image) {
            $card = $document->querySelector('#solution-card-'.$key);
            $button = $card?->querySelector('[data-solution-open]');
            $dialog = $document->querySelector('#solution-'.$key);

            $this->assertSame('solution-'.$key, $button?->getAttribute('data-solution-open'));
            $this->assertSame($image, $dialog?->querySelector('.solution-dialog-image')?->getAttribute('src'));
            $this->assertSame(route('development.family.access', $key), $dialog?->querySelector('.solution-connect-action a')?->getAttribute('href'));
        }
    }

    public function test_the_homepage_omits_the_process_and_trust_sections(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('How it works')
            ->assertDontSee('Why Choose VALYNK?');
    }

    public function test_child_development_page_shows_all_published_solutions_and_preserves_ctas(): void
    {
        $incompleteCta = config('solutions.talent-ability');
        unset($incompleteCta['cta_label'], $incompleteCta['cta_route']);

        SitePage::query()->create([
            'slug' => 'solutions',
            'title' => 'Solutions | VALYNK',
            'content' => [
                'heading' => "Different Needs.\r\nOne Powerful Approach.",
                'intro' => 'VALYNK offers a range of solutions designed to help individuals, institutions and organisations unlock potential, build capability and achieve lasting results.',
                'solutions' => [
                    'academic-learning' => array_replace(config('solutions.academic-learning'), [
                        'cta_label' => 'Get Connected',
                        'cta_route' => 'get-connected',
                    ]),
                    'career-discovery' => array_replace(config('solutions.career-discovery'), [
                        'cta_label' => 'Contact Support',
                        'cta_route' => 'contact',
                    ]),
                    'talent-ability' => $incompleteCta,
                ],
            ],
            'is_published' => true,
        ]);

        $response = $this->get(route('development.landing'))->assertOk()
            ->assertSee('Explore Child Development Support')
            ->assertSee('Academic, Learning &amp; Excellence', false)
            ->assertSee('Assessments, Therapy &amp; Specialised Support', false);

        $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
        $this->assertSame(6, $document->querySelectorAll('#solutions .program-grid article')->length);
        $this->assertNotNull($document->querySelector('#solutions + .account-strip'));
        $cardIds = [];
        foreach ($document->querySelectorAll('article.solution-card') as $card) {
            $cardIds[] = $card->getAttribute('id');
        }

        $this->assertSame([
            'solution-card-performance-confidence',
            'solution-card-academic-learning',
            'solution-card-career-discovery',
            'solution-card-talent-ability',
            'solution-card-leadership-life',
            'solution-card-digital-skills',
            'solution-card-specialised-support',
            'solution-card-wellbeing',
        ], $cardIds);

        $dialogCtas = [];
        foreach ($document->querySelectorAll('dialog.solution-dialog') as $dialog) {
            $cta = $dialog->querySelector('.solution-connect-action a');
            $dialogCtas[$dialog->getAttribute('id')] = [
                'href' => $cta->getAttribute('href'),
                'label' => trim($cta->textContent),
            ];
        }

        $this->assertSame([
            'solution-performance-confidence' => ['href' => route('development.family.access', 'performance-confidence'), 'label' => 'Create Account'],
            'solution-academic-learning' => ['href' => route('development.family.access', 'academic-learning'), 'label' => 'Create Account'],
            'solution-career-discovery' => ['href' => route('contact'), 'label' => 'Contact Support'],
            'solution-talent-ability' => ['href' => route('development.family.access', 'talent-ability'), 'label' => 'Create Account'],
            'solution-leadership-life' => ['href' => route('development.family.access', 'leadership-life'), 'label' => 'Create Account'],
            'solution-wellbeing' => ['href' => route('register'), 'label' => 'Create Account'],
            'solution-digital-skills' => ['href' => route('development.family.access', 'digital-skills'), 'label' => 'Create Account'],
            'solution-specialised-support' => ['href' => route('development.family.access', 'specialised-support'), 'label' => 'Create Account'],
        ], $dialogCtas);
    }

    public function test_legacy_solutions_url_redirects_to_child_development(): void
    {
        $this->get(route('solutions'))->assertRedirect(route('development.landing'));
    }

    public function test_public_pages_and_portals_share_one_navbar_and_footer_with_the_configured_logo(): void
    {
        $logo = 'images/valynk-custom-logo.webp';
        SitePage::query()->create([
            'slug' => 'home',
            'title' => 'VALYNK',
            'is_published' => true,
            'content' => ['copy' => ['navigation' => [
                'marketing_logo_path' => $logo,
                'parent_adult_support' => 'Parent Learning',
            ], 'footer' => ['description' => 'Custom footer description.']]],
        ]);

        $home = HTMLDocument::createFromString($this->get(route('home'))->assertOk()->getContent(), LIBXML_NOERROR);
        $links = $this->navbarLinks($home);
        $this->assertContains([route('parent-support'), 'Parent Learning'], $links);

        $pages = [
            route('home'), route('schools'), route('organisations'), route('development.landing'), route('login'), route('register'), route('get-connected'),
            route('development.sample'), route('development.screens'), route('development.preview', 'success'),
            route('development.screens.show', 'dashboard'), route('masterclasses.index'),
            route('masterclasses.details', ['digital-parenting', 'single']),
        ];
        foreach ($pages as $url) {
            $this->assertSharedNavbarAndFooter($url, $links, $logo);
        }
        $this->get(route('home'))->assertDontSee('href="'.route('solutions').'"', false);

        foreach ([
            'Individual' => ['dashboard', 'account.profile.edit', 'development.child'],
            'Family' => ['dashboard', 'development.home', 'masterclasses.dashboard'],
            'Provider' => ['account.provider.overview', 'account.provider.opportunities'],
            'Institution' => ['dashboard', 'development.home', 'account.institution.students.index', 'account.institution.students.create'],
        ] as $accountType => $routes) {
            $this->actingAs(User::factory()->create(['account_type' => $accountType]));
            foreach ($routes as $routeName) {
                $this->assertSharedNavbarAndFooter(route($routeName), $links, $logo, route('dashboard'));
            }
        }

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->assertSharedNavbarAndFooter(route('admin.content'), $links, $logo, route('admin.dashboard'));
    }

    public function test_legacy_public_pages_redirect_to_canonical_gateways(): void
    {
        $this->get('/how-it-works')->assertRedirect('/our-theory-of-change');
        $this->get('/pricing')->assertRedirect('/knowledge-base#kb-topic-payments');
    }

    public function test_new_public_gateway_pages_are_available(): void
    {
        $this->get('/complimentary-child-development')->assertOk();
        $this->get('/referrals-linkages')->assertOk();
        $this->get('/our-theory-of-change')->assertOk();
        $this->get('/knowledge-base')->assertOk();
    }

    public function test_an_admin_can_edit_monthly_and_masterclass_prices_without_changing_existing_bookings(): void
    {
        $existing = MasterclassBooking::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $pricingUrl = route('admin.pages.edit', 'pricing');
        $this->actingAs($admin)->get($pricingUrl)->assertOk()
            ->assertSee('Monthly Plan Prices')->assertSee('Masterclass Prices');

        $this->put(route('admin.pages.update', 'pricing'), [
            ...$this->pricingPageFields(),
            'copy' => ['plans' => ['individual_monthly_price' => 'KES 1,750', 'family_monthly_price' => 'KES 3,600']],
            'masterclass_rates' => ['single' => '240', 'growth' => '1250', 'group' => '277', 'group_discount' => '33'],
        ])->assertRedirect($pricingUrl)->assertSessionHas('status', 'Pricing saved.');

        $this->get(route('parent-support'))->assertSee('KSh 240 per masterclass');
        $this->get(route('masterclasses.packages', 'digital-parenting'))
            ->assertSee('KSh 1,250')->assertSee('Save KSh 190 on six sessions')->assertSee('KSh 277 per credit');
        $this->get(route('masterclasses.details', ['digital-parenting', 'group']))
            ->assertSee('Volume discount (33%)')->assertSee('KSh 111,354');

        $customer = User::query()->findOrFail($existing->user_id);
        $this->actingAs($customer)->get(route('masterclasses.status', $existing))->assertSee('KSh 200');
        $this->post(route('masterclasses.save', ['digital-parenting', 'group']), [
            'name' => 'Parent Contact', 'phone' => '+254712345678', 'terms' => '1',
            'organisation' => 'Test School', 'organisation_type' => 'School',
            'organisation_email' => 'school@example.test', 'designation' => 'Coordinator',
            'beneficiaries' => '1', 'credits_per_beneficiary' => '6', 'amount' => '1',
        ])->assertRedirect();

        $booking = MasterclassBooking::query()->where('plan', 'group')->sole();
        $this->assertSame(1662, $booking->standard_amount);
        $this->assertSame(1114, $booking->amount);
        $this->get(route('masterclasses.review', $booking))->assertSee('KSh 1,114');
    }

    public function test_pricing_editor_rejects_invalid_amounts_and_non_administrators(): void
    {
        $url = route('admin.pages.update', 'pricing');
        $payload = [
            ...$this->pricingPageFields(),
            'masterclass_rates' => ['single' => -3, 'growth' => '1250.5', 'group' => 10001, 'group_discount' => 100],
        ];

        $this->actingAs(User::factory()->create())->put($url, $payload)->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]))->put($url, $payload)
            ->assertSessionHasErrors(['masterclass_rates.single', 'masterclass_rates.growth', 'masterclass_rates.group', 'masterclass_rates.group_discount']);
        $this->assertDatabaseMissing('site_pages', ['slug' => 'pricing']);
    }

    /** @return array{title: string, heading: string, intro: string, is_published: int} */
    private function pricingPageFields(): array
    {
        return [
            'title' => 'Pricing | VALYNK',
            'heading' => 'Simple Pricing',
            'intro' => 'Choose your plan.',
            'is_published' => 1,
        ];
    }

    /** @return list<array{string, string}> */
    private function navbarLinks(HTMLDocument $document): array
    {
        $links = [];
        foreach ($document->querySelectorAll('#primary-links a:not(.gateway-mobile-register)') as $link) {
            $links[] = [$link->getAttribute('href'), trim($link->textContent)];
        }

        return $links;
    }

    /** @param list<array{string, string}> $links */
    private function assertSharedNavbarAndFooter(string $url, array $links, string $logo, ?string $dashboard = null): void
    {
        $response = $this->get($url)->assertOk();
        $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
        $this->assertSame(1, $document->querySelectorAll('footer')->length, $url);
        $this->assertSame(asset($logo), $document->querySelector('footer img')?->getAttribute('src'), $url);
        $this->assertStringContainsString('Custom footer description.', $document->querySelector('footer')->textContent, $url);
        $this->assertSame(1, $document->querySelectorAll('nav[aria-label="Main navigation"]')->length, $url);
        $this->assertSame(1, $document->querySelectorAll('#primary-links')->length, $url);
        $this->assertSame($links, $this->navbarLinks($document), $url);
        $this->assertSame(asset($logo), $document->querySelector('.valynk-nav-brand img')?->getAttribute('src'), $url);
        if ($dashboard) {
            $this->assertNotNull($document->querySelector('.valynk-account-menu a[href="'.$dashboard.'"]'), $url);
            $this->assertNotNull($document->querySelector('.valynk-account-menu form[action="'.route('logout').'"]'), $url);
        }
    }

    public function test_public_navbar_links_to_and_marks_the_child_development_page(): void
    {
        $home = HTMLDocument::createFromString($this->get(route('home'))->getContent(), LIBXML_NOERROR);
        $overview = HTMLDocument::createFromString($this->get(route('development.landing'))->getContent(), LIBXML_NOERROR);
        $link = '#primary-links a[href="'.route('development.landing').'"]';

        $this->assertSame('Child Development', $home->querySelector($link)?->textContent);
        $this->assertNull($home->querySelector('#primary-links a[href="'.route('solutions').'"]'));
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
            ->assertSee('Every child has a unique')
            ->assertSee(asset('images/development-learners.webp'))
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
