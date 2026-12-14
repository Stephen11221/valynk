<?php

namespace Tests\Feature;

use App\Models\InstitutionEngagement;
use App\Models\InstitutionProgram;
use App\Models\SchoolProfile;
use App\Models\SchoolProgrammeRequest;
use App\Models\User;
use App\Notifications\InstitutionActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SchoolWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_signup_uses_the_shared_navbar_and_continues_to_onboarding_after_sign_in(): void
    {
        $joinUrl = route('register', ['account_type' => 'School']);
        $workspace = route('account.institution.school.index');
        $this->get(route('schools'))->assertOk()->assertSee('id="primary-links"', false)->assertSee($joinUrl);
        $this->get($joinUrl)->assertOk()->assertSee('name="account_type" value="School"', false);
        $this->get(route('register', ['account_type' => 'Institution']))
            ->assertOk()->assertSee('name="account_type" value="School"', false);
        $this->get(route('institutions'))->assertStatus(301)->assertRedirect(route('schools'));
        $this->get(route('home'))->assertSee('For Schools')->assertDontSee('For Institutions')
            ->assertDontSee(route('institutions'));

        $email = 'school-director@example.test';
        $password = 'School-test-password';
        $this->post(route('register.store'), [
            'name' => 'School Director', 'email' => $email, 'phone' => '+254700000101',
            'account_type' => 'School', 'password' => $password,
            'password_confirmation' => $password, 'terms' => 'on',
        ])->assertRedirect(route('login'));
        $this->post(route('login.authenticate'), ['email' => $email, 'password' => $password])
            ->assertRedirect($workspace);
        $this->get($workspace)->assertRedirect(route('account.institution.school.profile.edit'));
    }

    public function test_school_can_save_a_profile_and_resume_a_selected_programme_request(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $requestForm = route('account.institution.school.requests.create', 'ict-ai');
        $profileForm = route('account.institution.school.profile.edit', ['pathway' => 'ict-ai']);
        $this->actingAs($institution)->get($requestForm)->assertRedirect($profileForm);
        $profile = ['name' => 'Greenfield School', 'level' => 'primary', 'county' => 'Nairobi', 'contact_role' => 'Director'];

        $update = route('account.institution.school.profile.update', ['pathway' => 'ict-ai']);
        $this->put($update, ['level' => 'invalid'])->assertSessionHasErrors(['name', 'level', 'county', 'contact_role']);
        $this->put($update, $profile)->assertRedirect($requestForm);
        $this->assertDatabaseHas('school_profiles', $profile + ['user_id' => $institution->id]);
        $this->get($requestForm)->assertSee('Request ICT &amp; AI', false)->assertSee('Responsible use of AI');
        $this->put(route('account.institution.school.profile.update'), [...$profile, 'county' => 'Kiambu'])
            ->assertRedirect(route('account.institution.school.index'));
        $this->assertDatabaseCount('school_profiles', 1);
        $this->get(route('account.institution.school.index'))->assertSee('Greenfield School')->assertSee('Kiambu');
    }

    public function test_requests_are_validated_saved_once_and_filterable_by_pathway(): void
    {
        $school = SchoolProfile::factory()->create();
        $foreign = SchoolProgrammeRequest::factory()->create(['title' => 'Another school private request']);
        $program = InstitutionProgram::factory()->for($school->owner, 'institution')->create();
        InstitutionEngagement::factory()->for($program, 'program')->create(['status' => 'Scheduled']);
        InstitutionEngagement::factory()->create(['status' => 'Scheduled']);
        $data = [
            'title' => 'Digital safety session', 'details' => 'Help parents set screen-time boundaries.',
            'group_size' => 30, 'submission_key' => (string) Str::uuid(),
        ];

        $this->actingAs($school->owner)->get(route('account.institution.school.requests.create', 'unknown'))->assertNotFound();
        $this->post(route('account.institution.school.requests.store', 'webinars'), [
            'preferred_date' => today('Africa/Nairobi')->subDay()->toDateString(),
            'group_size' => -1,
        ])->assertSessionHasErrors(['title', 'details', 'group_size', 'preferred_date']);
        $url = route('account.institution.school.requests.store', 'webinars');
        $workspace = route('account.institution.school.index', ['pathway' => 'webinars']);
        $this->post($url, $data + ['status' => 'reviewed', 'school_profile_id' => $foreign->school_profile_id])->assertRedirect($workspace);
        $this->post($url, $data)->assertRedirect($workspace);
        $this->assertDatabaseCount('school_programme_requests', 2);
        $this->assertDatabaseHas('school_programme_requests', [
            'school_profile_id' => $school->id, 'status' => 'submitted', 'title' => $data['title'], 'pathway' => 'webinars',
        ]);
        $this->get($workspace)->assertSee($data['title'])->assertDontSee($foreign->title)
            ->assertViewHas('metrics', ['Awaiting review' => 1, 'Active engagements' => 1, 'Learner referrals' => 0]);
        $this->get(route('account.institution.school.index', ['pathway' => 'training']))->assertDontSee($data['title']);
    }

    public function test_only_the_school_and_platform_admins_can_access_programme_requests(): void
    {
        $record = SchoolProgrammeRequest::factory()->create();
        $show = route('account.institution.school.requests.show', $record);
        $withdraw = route('account.institution.school.requests.withdraw', $record);
        $adminEdit = route('admin.school-requests.update', $record);
        $this->get($show)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))->get($show)->assertForbidden();

        $otherSchool = SchoolProfile::factory()->create();
        $this->actingAs($otherSchool->owner)->get($show)->assertNotFound();
        $this->patch($withdraw)->assertNotFound();
        $this->patch($adminEdit, ['response' => 'Unauthorised.'])->assertForbidden();
        $this->assertSame('submitted', $record->refresh()->status);
    }

    public function test_an_admin_can_reply_once_and_notify_the_school_in_its_existing_inbox(): void
    {
        $record = SchoolProgrammeRequest::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $adminShow = route('admin.school-requests.show', $record);
        $update = route('admin.school-requests.update', $record);
        $show = route('account.institution.school.requests.show', $record);

        $this->actingAs($admin)->get(route('admin.school-requests.index', ['status' => 'submitted']))
            ->assertSee($adminShow)->assertSee($record->title);
        $this->get($adminShow)->assertSee($record->details)->assertSee('Send Response');
        $this->patch($update, [])->assertSessionHasErrors('response');
        $this->patch($update, ['response' => 'Please share your preferred training times.'])->assertRedirect($adminShow);
        $this->patch($update, ['response' => 'Second reply'])->assertRedirect($adminShow);
        $this->assertDatabaseHas('school_programme_requests', [
            'id' => $record->id, 'status' => 'reviewed', 'reviewed_by' => $admin->id,
            'response' => 'Please share your preferred training times.',
        ]);

        $owner = $record->schoolProfile->owner;
        $activity = $owner->notifications()->where('type', InstitutionActivity::class)->sole();
        $this->assertSame(parse_url($show, PHP_URL_PATH), $activity->data['url']);
        $this->actingAs($owner)->get($show)->assertSee('Please share your preferred training times.')->assertDontSee('Withdraw Request');
        $this->patch(route('account.institution.school.requests.withdraw', $record))->assertSessionHas('status', 'This request is no longer awaiting review.');
        $this->assertSame('reviewed', $record->refresh()->status);
    }

    public function test_an_admin_can_submit_training_requests_through_their_own_school_workspace(): void
    {
        $admin = User::factory()->create(['account_type' => 'Individual', 'is_admin' => true]);
        $otherRequest = SchoolProgrammeRequest::factory()->create();
        $training = route('account.institution.school.requests.create', 'training');
        $profile = route('account.institution.school.profile.edit', ['pathway' => 'training']);
        $workspace = route('account.institution.school.index', ['pathway' => 'training']);

        $this->actingAs($admin)->get(route('schools'))->assertSee($training);
        $this->get($training)->assertRedirect($profile);
        $this->put(route('account.institution.school.profile.update', ['pathway' => 'training']), [
            'name' => 'Admin School', 'county' => 'Nairobi', 'level' => 'primary', 'contact_role' => 'Director',
        ])->assertRedirect($training);
        $this->get($training)->assertOk()->assertSee('Request School Training');
        $this->post(route('account.institution.school.requests.store', 'training'), [
            'submission_key' => (string) Str::uuid(), 'title' => 'Study skills', 'details' => 'Request a study skills session.',
        ])->assertRedirect($workspace);

        $this->get($workspace)->assertSee('Study skills')->assertDontSee($otherRequest->title);
        $this->get(route('account.institution.school.requests.show', $otherRequest))->assertNotFound();
        $this->patch(route('account.institution.school.requests.withdraw', $otherRequest))->assertNotFound();
        $this->get(route('admin.school-requests.show', $otherRequest))->assertOk();
        $this->get(route('account.institution.students.index'))->assertForbidden();
    }

    public function test_a_withdrawn_request_cannot_be_reviewed(): void
    {
        $record = SchoolProgrammeRequest::factory()->create();
        $owner = $record->schoolProfile->owner;
        $this->actingAs($owner)->patch(route('account.institution.school.requests.withdraw', $record))
            ->assertSessionHas('status', 'Request withdrawn.');

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->patch(route('admin.school-requests.update', $record), ['response' => 'This was withdrawn.'])
            ->assertSessionHas('status', 'This request is no longer awaiting review.');
        $this->assertSame('withdrawn', $record->refresh()->status);
        $this->assertNull($record->response);
        $this->assertDatabaseCount('notifications', 0);
    }
}
