<?php

namespace Tests\Feature;

use App\Models\SitePage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_page_and_publish_changes(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        $page = SitePage::query()->create([
            'slug' => 'about',
            'title' => 'Old title',
            'meta_description' => 'Old description',
            'content' => ['eyebrow' => 'Old label', 'heading' => 'Old heading', 'intro' => 'Old introduction'],
            'is_published' => false,
        ]);

        $this->get(route('admin.content'))->assertOk()->assertSee('Old title');
        $this->get(route('admin.content.edit', $page))->assertOk()->assertSee('Old heading');
        $this->put(route('admin.content.update', $page), [
            'title' => 'New title',
            'meta_description' => 'New description',
            'eyebrow' => 'New label',
            'heading' => 'New heading',
            'intro' => 'New introduction',
            'is_published' => '1',
        ])->assertRedirect(route('admin.content'));

        $this->get(route('about'))->assertOk()->assertSee('New heading')->assertSee('New introduction');
        $this->assertDatabaseHas('site_pages', ['id' => $page->id, 'title' => 'New title', 'is_published' => true]);
    }

    public function test_solutions_are_managed_separately_from_general_content(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        $page = SitePage::query()->create(['slug' => 'solutions', 'title' => 'Solution landing content', 'is_published' => true]);

        $this->get(route('admin.content'))->assertOk()
            ->assertDontSee('Solution landing content')
            ->assertViewHas('pages', fn ($pages): bool => $pages->keys()->all() === ['home', 'about', 'providers', 'contact', 'login', 'register'])
            ->assertSee(route('admin.solutions.index'));
        $this->get(route('admin.solutions.index'))->assertOk()
            ->assertSee(route('admin.pages.edit', 'solutions'))
            ->assertSee(route('admin.solutions.create'));
        $this->get(route('admin.content.edit', $page))->assertOk()->assertSee('Edit Solutions Landing Page');
        $this->put(route('admin.content.update', $page), [
            'title' => 'Updated solutions', 'heading' => 'Find support', 'intro' => 'Explore support areas', 'is_published' => '1',
        ])->assertRedirect(route('admin.solutions.index'));
        $this->assertDatabaseHas('site_pages', ['id' => $page->id, 'title' => 'Updated solutions']);
    }

    public function test_solutions_page_editor_renders_and_saves_structured_copy(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        $this->get(route('admin.pages.edit', 'solutions'))->assertOk()
            ->assertSee('copy[solutions][card_descriptions][academic-learning]', false)
            ->assertSee('copy[solutions][promise_items][0][title]', false)
            ->assertSee('copy[solutions][promise_items][0][description]', false);

        $this->put(route('admin.pages.update', 'solutions'), [
            'title' => 'Solutions',
            'meta_description' => 'Updated solutions page',
            'heading' => 'Find the right support',
            'intro' => 'Explore support for your child.',
            'is_published' => '1',
            'copy' => [
                'solutions' => [
                    'card_descriptions' => [
                        'academic-learning' => 'Updated learning support description.',
                    ],
                    'promise_items' => [
                        0 => [
                            'title' => 'Personalised Guidance',
                            'description' => 'Tailored support for every child.',
                        ],
                    ],
                ],
            ],
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.solutions.index'));

        $copy = SitePage::query()->where('slug', 'solutions')->firstOrFail()->content['copy'];
        $this->assertSame('Updated learning support description.', $copy['solutions']['card_descriptions']['academic-learning']);
        $this->assertSame('Personalised Guidance', $copy['solutions']['promise_items'][0]['title']);
        $this->assertSame('Tailored support for every child.', $copy['solutions']['promise_items'][0]['description']);
        $this->assertSame('bullseye', $copy['solutions']['promise_items'][0]['icon']);
    }

    public function test_admin_can_edit_homepage_and_its_featured_solutions(): void
    {
        $this->get(route('home'))
            ->assertDontSee(route('admin.pages.edit', 'home'))
            ->assertDontSee(route('admin.solutions.index'));

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        SitePage::query()->create([
            'slug' => 'solutions',
            'title' => 'Solutions',
            'is_published' => true,
            'content' => [
                'solutions' => [
                    'performance-confidence' => array_replace(
                        config('solutions.performance-confidence'),
                        ['show_on_homepage' => true],
                    ),
                ],
            ],
        ]);

        $this->get(route('home'))->assertOk()
            ->assertSee(route('admin.pages.edit', 'home'))
            ->assertSee(route('admin.solutions.index'))
            ->assertSee(route('admin.solutions.edit', 'performance-confidence'));
        $this->get(route('admin.content'))->assertSee(route('admin.pages.edit', 'home'));
        $this->get(route('admin.pages.edit', 'home'))->assertOk()
            ->assertSee('Homepage featured solutions')
            ->assertSee(route('admin.solutions.index'))
            ->assertSee('copy[child_categories][academic_title]', false);

        $this->put(route('admin.pages.update', 'home'), [
            'title' => 'Updated Home',
            'meta_description' => 'Updated homepage description',
            'heading' => 'A clearer homepage heading',
            'intro' => 'Updated homepage introduction.',
            'is_published' => '1',
            'copy' => ['child_categories' => ['academic_title' => 'Updated academic support']],
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.content'));

        $this->get(route('home'))->assertSee('Updated homepage introduction.')
            ->assertSee('Updated academic support')
            ->assertSee(route('admin.solutions.edit', 'performance-confidence'));
    }

    public function test_retired_pages_are_absent_from_admin_navigation_and_cannot_be_edited(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        $index = $this->get(route('admin.content'))->assertOk();
        foreach (['families', 'institutions', 'how-it-works'] as $slug) {
            $url = route('admin.pages.edit', $slug);
            $index->assertDontSee($url);
            $this->get($url)->assertNotFound();
            $this->put(route('admin.pages.update', $slug), [])->assertNotFound();
        }
    }

    public function test_every_public_page_has_an_individual_editor_and_saves_without_seeding(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        $index = $this->get(route('admin.content'))->assertOk();
        foreach (array_keys(config('site-pages')) as $slug) {
            if ($slug !== 'solutions') {
                $index->assertSee(route('admin.pages.edit', $slug));
            }
            $this->get(route('admin.pages.edit', $slug))->assertOk();
        }
        $this->assertDatabaseCount('site_pages', 0);
        foreach (array_keys(config('site-pages')) as $slug) {
            $heading = 'Updated '.$slug.' headline';
            $data = [
                'title' => 'Page '.$slug, 'heading' => $heading, 'intro' => 'A new introduction for '.$slug,
                'meta_description' => 'Search description for '.$slug, 'is_published' => 1,
            ];
            if ($slug === 'solutions') {
                $data['copy']['performance_confidence_landing'] = ['heading' => $heading, 'introduction' => $data['intro']];
            }
            $this->put(route('admin.pages.update', $slug), $data)->assertSessionHasNoErrors()->assertRedirect();
            if ($slug !== 'pricing') {
                $this->get(route($slug === 'solutions' ? 'development.landing' : $slug))->assertOk()->assertSee($heading)->assertSee('A new introduction for '.$slug);
            }
            $this->get(route('admin.pages.edit', $slug))->assertOk()->assertSee($heading);
        }
        $this->assertDatabaseCount('site_pages', count(config('site-pages')));
    }

    public function test_page_editors_reject_invalid_unknown_and_unauthorised_requests(): void
    {
        $this->get(route('admin.pages.edit', 'about'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->put(route('admin.pages.update', 'about'), [])->assertForbidden();
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        $this->get(route('admin.pages.edit', 'unknown'))->assertNotFound();
        $this->put(route('admin.pages.update', 'unknown'), [])->assertNotFound();
        $this->put(route('admin.pages.update', 'about'), [])->assertSessionHasErrors(['title', 'heading', 'intro']);
        $this->assertDatabaseCount('site_pages', 0);
    }

    public function test_an_admin_can_edit_section_copy_and_images_without_erasing_other_fields(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $page = SitePage::query()->create([
            'slug' => 'about',
            'title' => 'About',
            'is_published' => true,
            'content' => ['copy' => ['story' => ['our_commitment' => 'Keep our commitment.']]],
        ]);

        $this->actingAs($admin)->get(route('admin.pages.edit', 'about'))
            ->assertOk()->assertSee('Keep our commitment.')->assertSee('copy[story][our_story_description]');

        $data = [
            'title' => 'About',
            'heading' => 'About VALYNK',
            'intro' => 'Learn about VALYNK.',
            'is_published' => 1,
            'copy' => [
                'story' => ['our_story_description' => 'Updated <strong>story</strong>.'],
                'hero' => ['image_path' => 'images/home-hero.webp'],
            ],
        ];

        $this->put(route('admin.pages.update', 'about'), $data)
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.content'));

        $this->get(route('about'))->assertOk()
            ->assertSee('Updated <strong>story</strong>.')
            ->assertDontSee('Updated <strong>story</strong>.', false)
            ->assertSee(asset('images/home-hero.webp'))
            ->assertSee('Keep our commitment.')
            ->assertSee('Our Values');

        $data['copy']['hero']['image_path'] = 'images/../logo/logo.jpeg';
        $data['copy']['story']['unknown_field'] = 'Unknown';
        $this->put(route('admin.pages.update', 'about'), $data)
            ->assertSessionHasErrors(['copy.hero.image_path', 'copy.story']);
        $this->assertSame('images/home-hero.webp', $page->fresh()->content['copy']['hero']['image_path']);
    }

    public function test_admin_layout_still_renders_when_page_config_is_missing_from_cache(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        config(['site-pages' => null]);

        $this->get(route('admin.solutions.index'))->assertOk()->assertSee('Solutions');
    }

    public function test_regular_user_cannot_change_page(): void
    {
        $page = SitePage::query()->create(['slug' => 'about', 'title' => 'Original', 'is_published' => true]);
        $this->actingAs(User::factory()->create())
            ->put(route('admin.content.update', $page), [
                'title' => 'Changed', 'heading' => 'Changed', 'intro' => 'Changed', 'is_published' => '1',
            ])->assertForbidden();
        $this->assertDatabaseHas('site_pages', ['id' => $page->id, 'title' => 'Original']);
    }

    public function test_a_draft_page_is_hidden_from_the_public(): void
    {
        SitePage::query()->create(['slug' => 'about', 'title' => 'Draft', 'is_published' => false]);

        $this->get(route('about'))->assertNotFound();
    }
}
