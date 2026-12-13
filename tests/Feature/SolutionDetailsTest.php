<?php

namespace Tests\Feature;

use App\Models\SitePage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SolutionDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_default_solution_has_its_own_popup(): void
    {
        $response = $this->get(route('development.landing'))->assertOk();

        $response->assertSee('id="solution-performance-confidence"', false)
            ->assertSee('Positive Mindset &amp; Self-Belief', false)
            ->assertSee('id="solution-academic-learning"', false)
            ->assertSee('Subject Mastery')
            ->assertSee('id="solution-specialised-support"', false)
            ->assertSee('Professional Assessment');
        $this->assertSame(8, substr_count($response->getContent(), 'aria-haspopup="dialog"'));
    }

    public function test_admin_can_save_details_and_public_page_reads_them(): void
    {
        $this->signInAdmin();
        $page = SitePage::query()->create(['slug' => 'solutions', 'title' => 'Solutions', 'content' => ['heading' => 'Keep this heading'], 'is_published' => true]);
        $payload = $this->payload();
        $payload['title'] = 'Confidence for every child';
        $payload['areas'][0]['title'] = 'Personal goals';
        $payload['areas'][0]['points'] = "Find your strengths\nBuild healthy habits";
        $payload['benefits'] = "More confidence\nBetter focus";
        $payload['image_url'] = 'https://example.com/hero.jpg';

        $this->put(route('admin.solutions.update', 'performance-confidence'), $payload)
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.solutions.index'));

        $saved = $page->fresh()->content;
        $this->assertSame('Keep this heading', $saved['heading']);
        $this->assertSame(['More confidence', 'Better focus'], $saved['solutions']['performance-confidence']['benefits']);
        $this->assertSame('https://example.com/hero.jpg', $saved['solutions']['performance-confidence']['image_url']);
        $this->get(route('development.landing'))->assertOk()->assertSee('Confidence for every child')->assertSee('Personal goals')->assertSee('Find your strengths')->assertSee('Academic, Learning &amp; Excellence', false);
        $this->get(route('admin.solutions.edit', 'performance-confidence'))->assertSee('Confidence for every child');
    }

    public function test_child_development_page_links_to_admin_content_and_solution_crud(): void
    {
        $this->get(route('development.landing'))->assertOk()
            ->assertDontSee(route('admin.pages.edit', 'solutions'))
            ->assertDontSee(route('admin.solutions.index'));

        $this->signInAdmin();
        $this->get(route('development.landing'))->assertOk()
            ->assertSee(route('admin.pages.edit', 'solutions'))
            ->assertSee(route('admin.solutions.index'))
            ->assertSee(route('admin.solutions.create'))
            ->assertSee(route('admin.solutions.edit', 'performance-confidence'));
        $this->get(route('admin.pages.edit', 'solutions'))
            ->assertSee('Child Development support catalog')
            ->assertSee(route('admin.solutions.index'));
    }

    public function test_admin_can_add_a_solution_then_hide_it_as_a_draft(): void
    {
        $this->signInAdmin();
        $payload = $this->payload();
        $payload['title'] = 'Creative Writing';
        $this->get(route('admin.solutions.create'))->assertOk();

        $this->post(route('admin.solutions.store'), $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->get(route('development.landing'))->assertOk()->assertSee('id="solution-creative-writing"', false);

        $payload['is_published'] = 0;
        $this->put(route('admin.solutions.update', 'creative-writing'), $payload)->assertSessionHasNoErrors();
        $this->get(route('development.landing'))->assertDontSee('Creative Writing');
        $this->get(route('admin.solutions.index'))->assertSee('Creative Writing')->assertSee('Draft');
        $this->assertFalse(SitePage::query()->where('slug', 'solutions')->firstOrFail()->content['solutions']['creative-writing']['is_published']);
    }

    public function test_admin_can_delete_and_recreate_a_default_solution(): void
    {
        $this->signInAdmin();
        $this->get(route('admin.solutions.index'))
            ->assertSee(route('admin.solutions.destroy', 'academic-learning'), false)
            ->assertSee('name="_method" value="DELETE"', false);
        $this->delete(route('admin.solutions.destroy', 'academic-learning'))
            ->assertRedirect(route('admin.solutions.index'))
            ->assertSessionHas('status', 'Solution deleted.');

        $page = SitePage::query()->where('slug', 'solutions')->firstOrFail();
        $this->assertContains('academic-learning', $page->content['deleted_solutions']);
        $this->get(route('admin.solutions.index'))->assertDontSee('Academic, Learning &amp; Excellence', false);
        $this->get(route('development.landing'))->assertDontSee('Academic, Learning &amp; Excellence', false);
        $this->get(route('admin.solutions.edit', 'academic-learning'))->assertNotFound();

        $payload = [...$this->payload(), 'title' => 'Academic Learning'];
        $this->post(route('admin.solutions.store'), $payload)->assertSessionHasNoErrors();
        $this->assertNotContains('academic-learning', SitePage::query()->where('slug', 'solutions')->firstOrFail()->content['deleted_solutions']);
        $this->get(route('development.landing'))->assertSee('Academic Learning');
    }

    public function test_admin_can_delete_a_custom_solution_and_its_uploaded_image(): void
    {
        Storage::fake('public');
        $this->signInAdmin();
        $payload = [...$this->payload(), 'title' => 'Creative Writing', 'image' => UploadedFile::fake()->image('creative.jpg')];
        $this->post(route('admin.solutions.store'), $payload)->assertSessionHasNoErrors();

        $page = SitePage::query()->where('slug', 'solutions')->firstOrFail();
        $imagePath = $page->content['solutions']['creative-writing']['image_path'];
        Storage::disk('public')->assertExists($imagePath);
        $this->delete(route('admin.solutions.destroy', 'creative-writing'))
            ->assertRedirect(route('admin.solutions.index'));

        Storage::disk('public')->assertMissing($imagePath);
        $this->assertArrayNotHasKey('creative-writing', $page->fresh()->content['solutions']);
        $this->get(route('admin.solutions.index'))->assertDontSee('Creative Writing');
        $this->get(route('development.landing'))->assertDontSee('Creative Writing');
    }

    public function test_guests_and_non_admins_cannot_manage_solutions(): void
    {
        $homepageCreate = route('admin.solutions.create', ['show_on_homepage' => 1]);
        $this->get(route('home'))->assertDontSee($homepageCreate);
        $this->get(route('admin.solutions.index'))->assertRedirect(route('login'));
        $this->post(route('admin.solutions.store'), $this->payload())->assertRedirect(route('login'));
        $this->delete(route('admin.solutions.destroy', 'performance-confidence'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->get(route('home'))->assertDontSee($homepageCreate);
        $this->get(route('admin.solutions.edit', 'performance-confidence'))->assertForbidden();
        $this->post(route('admin.solutions.store'), $this->payload())->assertForbidden();
        $this->put(route('admin.solutions.update', 'performance-confidence'), $this->payload())->assertForbidden();
        $this->delete(route('admin.solutions.destroy', 'performance-confidence'))->assertForbidden();
        $this->assertDatabaseCount('site_pages', 0);
    }

    public function test_admin_can_create_a_solution_from_the_homepage_and_control_its_placement(): void
    {
        $this->signInAdmin();
        $create = route('admin.solutions.create', ['show_on_homepage' => 1]);
        $payload = [...$this->payload(), 'title' => 'Creative Writing', 'show_on_homepage' => 1];

        $this->get(route('home'))->assertSee($create);
        $this->get($create)->assertSee('name="show_on_homepage" value="1" checked', false);
        $this->post(route('admin.solutions.store'), $payload)->assertRedirect(route('admin.solutions.index'));
        $this->get(route('admin.solutions.edit', 'creative-writing'))->assertSee('name="show_on_homepage" value="1" checked', false);

        auth()->logout();
        $this->get(route('home'))->assertSee('Creative Writing')->assertSee(route('development.landing').'#solution-card-creative-writing')->assertDontSee($create);

        $this->signInAdmin();
        $update = route('admin.solutions.update', 'creative-writing');
        $this->put($update, [...$payload, 'is_published' => 0])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertDontSee('Creative Writing');

        $this->put($update, [...$payload, 'show_on_homepage' => 0])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertDontSee('Creative Writing');
        $this->get(route('development.landing'))->assertSee('Creative Writing');
    }

    public function test_homepage_placement_requires_a_published_catalogue_and_a_valid_selection(): void
    {
        $this->signInAdmin();
        $payload = [...$this->payload(), 'title' => 'Creative Writing', 'show_on_homepage' => 1];
        $this->post(route('admin.solutions.store'), [...$payload, 'show_on_homepage' => 'yes'])->assertSessionHasErrors('show_on_homepage');
        $this->assertDatabaseCount('site_pages', 0);

        $this->post(route('admin.solutions.store'), $payload)->assertSessionHasNoErrors();
        SitePage::query()->where('slug', 'solutions')->update(['is_published' => false]);
        $this->get(route('home'))->assertDontSee('Creative Writing');
    }

    public function test_provider_can_submit_a_solution_and_track_admin_publication(): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $otherProvider = User::factory()->create(['account_type' => 'Provider']);
        $payload = array_replace($this->payload(), [
            'title' => 'Creative Writing',
            'provider_user_id' => $otherProvider->id,
            'is_published' => 1,
            'show_on_homepage' => 1,
            'cta_route' => 'admin.dashboard',
        ]);

        $this->actingAs($provider)->get(route('dashboard'))->assertSee(route('account.provider.solutions.index'));
        $this->get(route('account.provider.solutions.index'))->assertOk()->assertSee(route('account.provider.solutions.create'));
        $this->get(route('account.provider.solutions.create'))->assertOk()
            ->assertSee(route('account.provider.solutions.store'))->assertDontSee('name="is_published"', false);
        $this->post(route('account.provider.solutions.store'), $payload)
            ->assertSessionHasNoErrors()->assertRedirect(route('account.provider.solutions.index'));

        $page = SitePage::query()->where('slug', 'solutions')->firstOrFail();
        $submitted = $page->content['solutions']['creative-writing'];
        $this->assertSame($provider->id, $submitted['provider_user_id']);
        $this->assertSame('get-connected', $submitted['cta_route']);
        $this->assertFalse($submitted['is_published']);
        $this->get(route('account.provider.solutions.index'))->assertSee('Creative Writing')->assertSee('Pending review');
        $this->get(route('development.landing'))->assertDontSee('Creative Writing');
        $this->get(route('get-connected', ['solution' => 'creative-writing']))->assertNotFound();
        $this->actingAs($otherProvider)->get(route('account.provider.solutions.index'))->assertDontSee('Creative Writing');

        $this->signInAdmin();
        $this->get(route('admin.solutions.index'))->assertSee('Creative Writing')->assertSee('Provider submission');
        $this->put(route('admin.solutions.update', 'creative-writing'), [
            ...$this->payload(), 'title' => 'Creative Writing',
        ])->assertSessionHasNoErrors();
        $this->get(route('development.landing'))->assertSee('Creative Writing');
        $this->get(route('home'))->assertDontSee('Creative Writing');
        $this->actingAs($provider)->get(route('account.provider.solutions.index'))->assertSee('Creative Writing')->assertSee('Published');
    }

    public function test_guests_and_families_cannot_submit_provider_solutions(): void
    {
        $this->get(route('account.provider.solutions.index'))->assertRedirect(route('login'));
        $this->post(route('account.provider.solutions.store'), $this->payload())->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['account_type' => 'Family']));
        $this->get(route('account.provider.solutions.index'))->assertForbidden();
        $this->get(route('account.provider.solutions.create'))->assertForbidden();
        $this->post(route('account.provider.solutions.store'), $this->payload())->assertForbidden();
        $this->assertDatabaseCount('site_pages', 0);
    }

    public function test_provider_can_retry_after_invalid_solution_details(): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $form = route('account.provider.solutions.create');
        $payload = array_replace($this->payload(), ['description' => '', 'areas' => 'invalid']);
        unset($payload['is_published'], $payload['cta_label'], $payload['cta_route']);

        $this->actingAs($provider)->from($form)->post(route('account.provider.solutions.store'), $payload)
            ->assertRedirect($form)->assertSessionHasErrors(['description', 'areas']);
        $this->assertDatabaseCount('site_pages', 0);
        $this->get($form)->assertOk()->assertSee($payload['title']);

        $validDetails = $this->payload();
        $this->post(route('account.provider.solutions.store'), array_replace($payload, [
            'description' => $validDetails['description'],
            'areas' => $validDetails['areas'],
        ]))->assertSessionHasNoErrors()->assertRedirect(route('account.provider.solutions.index'));
    }

    public function test_invalid_links_and_malformed_support_areas_are_rejected_without_saving(): void
    {
        $this->signInAdmin();
        $payload = $this->payload();
        $payload['image_url'] = 'javascript:alert(1)';
        $payload['cta_route'] = 'admin.dashboard';
        $payload['areas'][0]['image_url'] = 'data:text/html,bad';
        $payload['areas'][0]['title'] = '';

        $this->put(route('admin.solutions.update', 'performance-confidence'), $payload)
            ->assertSessionHasErrors(['image_url', 'cta_route', 'areas.0.image_url', 'areas.0.title']);
        $this->assertDatabaseCount('site_pages', 0);
    }

    public function test_highlight_limit_and_duplicate_title_are_validated(): void
    {
        $this->signInAdmin();
        $payload = $this->payload();
        $payload['highlights'] = "One\nTwo\nThree\nFour\nFive";
        $this->put(route('admin.solutions.update', 'performance-confidence'), $payload)->assertSessionHasErrors('highlights');
        $payload = $this->payload();
        $payload['title'] = 'Academic Learning';
        $this->post(route('admin.solutions.store'), $payload)->assertSessionHasErrors('title');
        $this->assertDatabaseCount('site_pages', 0);
    }

    public function test_unknown_solution_is_not_created_by_update(): void
    {
        $this->signInAdmin();
        $this->get(route('admin.solutions.edit', 'unknown'))->assertNotFound();
        $this->put(route('admin.solutions.update', 'unknown'), $this->payload())->assertNotFound();
        $this->assertDatabaseCount('site_pages', 0);
    }

    public function test_popup_escapes_admin_text(): void
    {
        $this->signInAdmin();
        $payload = $this->payload();
        $payload['title'] = '<script>alert("title")</script>';
        $payload['areas'][0]['points'] = '<img src=x onerror=alert(1)>';
        $this->put(route('admin.solutions.update', 'performance-confidence'), $payload)->assertSessionHasNoErrors();

        $this->get(route('development.landing'))->assertOk()->assertSee($payload['title'])->assertDontSee($payload['title'], false)
            ->assertSee($payload['areas'][0]['points'])->assertDontSee($payload['areas'][0]['points'], false);
    }

    public function test_editing_page_copy_preserves_saved_solution_details(): void
    {
        $this->signInAdmin();
        $this->put(route('admin.solutions.update', 'performance-confidence'), $this->payload())->assertSessionHasNoErrors();
        $page = SitePage::query()->where('slug', 'solutions')->firstOrFail();
        $details = $page->content['solutions'];

        $this->put(route('admin.content.update', $page), [
            'title' => 'Solutions page', 'heading' => 'New headline', 'intro' => 'New intro', 'is_published' => 1,
        ])->assertSessionHasNoErrors();

        $this->assertSame($details, $page->fresh()->content['solutions']);
        $this->get(route('development.landing'))->assertOk()->assertSee('Find your strengths');
    }

    public function test_uploaded_image_is_displayed_preserved_replaced_and_removed(): void
    {
        Storage::fake('public');
        $this->signInAdmin();
        $payload = $this->payload();
        $payload['image'] = UploadedFile::fake()->image('hero.jpg');
        $url = route('admin.solutions.update', 'performance-confidence');
        $this->put($url, $payload)->assertSessionHasNoErrors();
        $page = SitePage::where('slug', 'solutions')->firstOrFail();
        $path = $page->content['solutions']['performance-confidence']['image_path'];
        Storage::disk('public')->assertExists($path);
        foreach ([route('admin.solutions.index'), route('admin.solutions.edit', 'performance-confidence'), route('development.landing')] as $pageUrl) {
            $this->get($pageUrl)->assertOk()->assertSee(Storage::disk('public')->url($path));
        }
        unset($payload['image']);
        $payload['title'] = 'Updated existing solution';
        $this->put($url, $payload)->assertSessionHasNoErrors();
        $this->assertSame($path, $page->fresh()->content['solutions']['performance-confidence']['image_path']);
        $payload['image'] = UploadedFile::fake()->image('replacement.png');
        $this->put($url, $payload)->assertSessionHasNoErrors();
        $replacement = $page->fresh()->content['solutions']['performance-confidence']['image_path'];
        Storage::disk('public')->assertMissing($path);
        Storage::disk('public')->assertExists($replacement);
        unset($payload['image']);
        $payload['remove_image'] = 1;
        $this->put($url, $payload)->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($replacement);
        $this->assertNull($page->fresh()->content['solutions']['performance-confidence']['image_path']);
    }

    public function test_invalid_uploads_and_rejected_solution_do_not_store_files(): void
    {
        Storage::fake('public');
        $this->signInAdmin();
        foreach ([UploadedFile::fake()->create('unsafe.svg', 10, 'image/svg+xml'), UploadedFile::fake()->image('large.jpg')->size(5121)] as $image) {
            $this->post(route('admin.solutions.store'), array_merge($this->payload(), ['image' => $image]))->assertSessionHasErrors('image');
        }
        $this->put(route('admin.solutions.update', 'unknown'), array_merge($this->payload(), ['image' => UploadedFile::fake()->image('photo.jpg')]))->assertNotFound();
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertDatabaseCount('site_pages', 0);
    }

    private function signInAdmin(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
    }

    /** @return array<string, mixed> */
    private function payload(): array
    {
        return [
            'title' => 'Personal Development', 'description' => 'Build confidence and healthy habits.',
            'tone' => 'pink', 'photo' => 0, 'tagline' => 'Ready for tomorrow', 'age_range' => 'Ages 5–25',
            'support_intro' => 'Support for every stage.', 'highlights' => "Confidence\nHealthy habits",
            'benefits' => "Greater resilience\nBetter focus", 'cta_label' => 'Get Connected', 'cta_route' => 'contact',
            'is_published' => 1, 'areas' => [['title' => 'Mindset', 'points' => "Find your strengths\nSet personal goals"]],
        ];
    }
}
