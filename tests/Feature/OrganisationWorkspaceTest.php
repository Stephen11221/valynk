<?php

namespace Tests\Feature;

use App\Models\MasterclassBooking;
use App\Models\OrganisationProfile;
use App\Models\OrganisationRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganisationWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_organisation_registration_opens_profile_setup_and_persists_the_profile(): void
    {
        $registration = route('register', ['account_type' => 'Organisation']);
        $this->get(route('organisations'))->assertOk()->assertSee('For Organisations')->assertSee($registration);
        $this->get($registration)->assertSee('name="account_type" value="Organisation"', false);
        $credentials = ['email' => 'org@example.test', 'password' => 'Org-test-password'];

        $this->post(route('register.store'), $credentials + [
            'name' => 'Test Director', 'phone' => '+254700000101', 'account_type' => 'Organisation',
            'password_confirmation' => $credentials['password'], 'terms' => 'on',
        ])->assertRedirect(route('login'));
        $this->post(route('login.authenticate'), $credentials)->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertRedirect(route('organisations.workspace'));
        $this->get(route('organisations.workspace'))->assertRedirect(route('organisations.profile.edit'));

        $data = ['name' => 'Community Foundation', 'type' => 'Foundation', 'location' => 'Nairobi', 'contact_email' => 'office@example.test'];
        $this->put(route('organisations.profile.update'), ['type' => 'invalid'])->assertSessionHasErrors(['name', 'type', 'location', 'contact_email']);
        $this->put(route('organisations.profile.update'), $data)->assertRedirect(route('organisations.workspace'));
        $this->get(route('organisations.workspace'))->assertOk()->assertSee($data['name']);
        $this->assertDatabaseHas('organisation_profiles', $data);
    }

    public function test_organisation_page_prompts_guests_to_register_but_not_signed_in_users(): void
    {
        $this->get(route('organisations'))
            ->assertSee('organisation-registration-dialog', false)
            ->assertSee('organisation-knowledge-quiz', false)
            ->assertSee('organisation-registration-continue', false)
            ->assertSee(route('register', ['account_type' => 'Organisation']));

        $this->actingAs(User::factory()->create())
            ->get(route('organisations'))
            ->assertDontSee('organisation-registration-dialog', false);
    }

    public function test_organisations_can_create_read_edit_and_delete_drafts_in_each_request_module(): void
    {
        $profile = OrganisationProfile::factory()->create();
        $this->actingAs(User::findOrFail($profile->user_id));

        foreach (config('organisations.modules') as $module => $settings) {
            $list = route('organisations.modules.index', $module);
            $this->get($list)->assertOk()->assertSee($settings['label']);
            $this->get(route('organisations.modules.create', $module))->assertOk();
            $fields = ['title' => 'Original request', 'description' => 'Group-level details.'];
            if (isset($settings['quantity'])) {
                $fields['quantity'] = 15;
            }
            $this->post(route('organisations.modules.store', $module), $fields + ['status' => 'reviewed'])->assertSessionHasNoErrors();
            $record = $profile->requests()->where('module', $module)->sole();
            $show = route('organisations.requests.show', $record);
            $this->get($show)->assertSee('Original request')->assertSee('Delete Draft');
            $this->get(route('organisations.requests.edit', $record))->assertOk()->assertSee('Original request');
            $this->put(route('organisations.requests.update', $record), [...$fields, 'title' => 'Updated request'])->assertRedirect($show);
            $this->get($show)->assertSee('Updated request');
            $this->delete(route('organisations.requests.destroy', $record))->assertRedirect($list);
            $this->assertModelMissing($record);
        }
    }

    public function test_owner_can_submit_a_draft_and_only_platform_admins_can_reply(): void
    {
        $draft = OrganisationRequest::factory()->create();
        $profile = $draft->organisationProfile;
        $owner = User::findOrFail($profile->user_id);
        $admin = User::factory()->create(['is_admin' => true]);
        $show = route('organisations.requests.show', $draft);
        $adminShow = route('admin.organisation-requests.show', $draft);
        $review = route('admin.organisation-requests.update', $draft);
        $notifications = route('organisations.pages.show', 'notifications');

        $this->actingAs($admin)->get($adminShow)->assertNotFound();
        $this->get(route('admin.organisation-requests.index'))->assertDontSee($draft->title);

        $this->actingAs($owner)->post(route('organisations.requests.submit', $draft))->assertRedirect($show);
        $this->post(route('organisations.requests.submit', $draft))->assertConflict();
        $this->delete(route('organisations.requests.destroy', $draft))->assertConflict();
        $this->put(route('organisations.requests.update', $draft), [
            'title' => 'Replacement', 'description' => 'Replacement text.',
        ])->assertConflict();
        $this->patch($review, ['response' => 'Forbidden response'])->assertForbidden();

        $this->actingAs($admin)->get($adminShow)->assertSee($draft->description);
        $this->patch($review, [])->assertSessionHasErrors('response');
        $this->patch($review, ['response' => 'VALYNK can review this cohort with you.'])->assertRedirect($adminShow);
        $this->patch($review, ['response' => 'Duplicate reply'])->assertConflict();
        $this->assertDatabaseHas('organisation_requests', ['id' => $draft->id, 'reviewed_by' => $admin->id, 'status' => 'reviewed']);

        $this->actingAs($owner)->get($notifications)->assertSee('Unread')->assertSee($draft->title);
        $this->get($show)->assertSee('VALYNK can review this cohort with you.');
        $this->patch(route('organisations.requests.read', $draft))->assertRedirect($show);
        $this->assertNotNull($draft->refresh()->response_read_at);
        $this->get($notifications)->assertDontSee('Unread');
    }

    public function test_requests_are_tenant_scoped_and_validation_rejects_invalid_fields(): void
    {
        $foreign = OrganisationRequest::factory()->create();
        $profile = OrganisationProfile::factory()->create();
        $show = route('organisations.requests.show', $foreign);
        $this->get($show)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Institution']))->get($show)->assertForbidden();

        $this->actingAs(User::findOrFail($profile->user_id))->get($show)->assertNotFound();
        $this->put(route('organisations.requests.update', $foreign), ['title' => 'Changed'])->assertNotFound();
        $this->delete(route('organisations.requests.destroy', $foreign))->assertNotFound();
        $this->post(route('organisations.requests.submit', $foreign))->assertNotFound();
        $this->get(route('organisations.modules.index', $foreign->module))->assertDontSee($foreign->title);
        $this->get(route('organisations.modules.index', 'unknown'))->assertNotFound();
        $this->post(route('organisations.modules.store', 'sponsorships'), ['quantity' => -1])
            ->assertSessionHasErrors(['title', 'description', 'quantity']);
        $this->post(route('organisations.modules.store', 'attribution'), [
            'title' => 'Campaign', 'description' => 'A programme campaign.', 'quantity' => 30,
        ])->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('organisation_requests', 1);
    }

    public function test_reporting_excludes_drafts_and_finance_tracks_only_owned_submitted_group_bookings(): void
    {
        $profile = OrganisationProfile::factory()->create();
        OrganisationRequest::factory()->for($profile)->create();
        OrganisationRequest::factory()->for($profile)->create(['status' => 'submitted']);
        OrganisationRequest::factory()->create(['status' => 'reviewed']);
        $group = MasterclassBooking::factory()->create(['user_id' => $profile->user_id, 'plan' => 'group', 'amount' => 72500]);
        MasterclassBooking::factory()->create(['user_id' => $profile->user_id, 'plan' => 'group', 'status' => 'draft', 'amount' => 72111]);
        MasterclassBooking::factory()->create(['plan' => 'group', 'amount' => 72999]);

        $this->actingAs(User::findOrFail($profile->user_id))->get(route('organisations.pages.show', 'impact'))
            ->assertViewHas('totals', fn ($totals): bool => $totals->all() === ['sponsorships' => 1]);
        $this->get(route('organisations.pages.show', 'finance'))->assertSee('72,500')
            ->assertSee(route('masterclasses.dashboard', ['view' => 'organisation', 'sponsorship' => $group->id]))
            ->assertDontSee('72,111')->assertDontSee('72,999');
        $this->get(route('organisations.pages.show', 'rewards'))->assertOk()->assertSee('pending approval');
    }
}
