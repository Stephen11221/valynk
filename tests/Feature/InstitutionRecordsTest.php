<?php

namespace Tests\Feature;

use App\Models\InstitutionReferral;
use App\Models\InstitutionStudent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_can_add_edit_and_filter_its_roster(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $otherInstitution = User::factory()->create(['account_type' => 'Institution']);
        InstitutionStudent::factory()->for($otherInstitution, 'institution')->create([
            'name' => 'Private Student', 'student_number' => 'ST-101',
        ]);
        $details = [
            'name' => 'Student One', 'student_number' => 'ST-101', 'grade' => '7', 'age' => '12',
            'stage' => 'Strengthen', 'gender' => 'Female', 'status' => 'Active', 'enrolled_on' => '2025-05-12',
        ];

        $this->actingAs($institution)->get(route('dashboard'))->assertOk()->assertSee(route('account.institution.students.index'));
        $this->get(route('account.institution.students.create'))->assertOk()->assertSee('Student number');
        $this->post(route('account.institution.students.store'), $details + ['user_id' => $otherInstitution->id])
            ->assertRedirect(route('account.institution.students.index'))->assertSessionHasNoErrors();

        $student = $institution->institutionStudents()->sole();
        $this->assertSame('ST-101', $student->student_number);
        $this->post(route('account.institution.students.store'), $details)->assertSessionHasErrors('student_number');
        $this->get(route('account.institution.students.edit', $student))->assertOk()->assertSee('Student One');
        $this->put(route('account.institution.students.update', $student), array_replace($details, ['status' => 'Inactive']))
            ->assertSessionHasNoErrors()->assertRedirect(route('account.institution.students.index'));

        $this->get(route('account.institution.students.index', ['q' => 'ST-101', 'status' => 'Inactive', 'month' => '2025-05']))
            ->assertOk()->assertSee('Student One')->assertSee('12.0')->assertDontSee('Private Student');
        $this->get(route('account.institution.students.index', ['month' => '2025-06']))
            ->assertOk()->assertSee('No students to display')->assertDontSee('Student One');
        $this->get(route('account.institution.students.index', ['stage' => 'Thrive']))
            ->assertOk()->assertDontSee('Student One');
    }

    public function test_institution_can_record_a_referral_and_update_its_match_outcome(): void
    {
        $student = InstitutionStudent::factory()->create(['name' => 'Jordan Example']);
        $institution = User::findOrFail($student->user_id);
        $details = [
            'institution_student_id' => $student->id, 'program' => 'Creative Writing',
            'referred_on' => '2025-05-08', 'status' => 'Pending', 'stage' => 'Discovery',
        ];
        $match = array_replace($details, [
            'status' => 'Matched', 'stage' => 'In Progress', 'matched_with' => 'Writing Centre',
            'matched_on' => '2025-05-12', 'score' => 92,
        ]);

        $this->actingAs($institution)->get(route('account.institution.referrals.create'))
            ->assertOk()->assertSee('Jordan Example');
        $this->post(route('account.institution.referrals.store'), $details)
            ->assertSessionHasNoErrors()->assertRedirect(route('account.institution.referrals.index'));

        $referral = $student->referrals()->sole();
        $this->get(route('account.institution.referrals.edit', $referral))->assertOk()->assertSee('Creative Writing');
        $this->put(route('account.institution.referrals.update', $referral), array_replace($match, ['matched_on' => '2025-05-07']))
            ->assertSessionHasErrors('matched_on');
        $this->put(route('account.institution.referrals.update', $referral), $match)->assertSessionHasNoErrors();
        $this->assertSame('Matched', $referral->refresh()->status);

        $response = $this->get(route('account.institution.referrals.index', ['q' => 'Jordan', 'status' => 'Matched']));
        $response->assertOk()->assertSee('Writing Centre')->assertSee('92%')->assertSee('100%')->assertSee('Top Programs')->assertSee('Recent Activity');
        $this->get(route('account.institution.students.index'))->assertOk()->assertSee('Writing Centre');
        $this->get(route('account.institution.referrals.index', ['stage' => 'Declined']))->assertOk()->assertSee('No referrals to display');

        $this->put(route('account.institution.referrals.update', $referral), array_replace($match, ['status' => 'Declined', 'stage' => 'Declined']))
            ->assertSessionHasNoErrors();
        $this->assertNull($referral->refresh()->matched_with);
        $this->assertNull($referral->score);
    }

    public function test_student_pagination_keeps_the_selected_filters(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        InstitutionStudent::factory()->count(11)->for($institution, 'institution')->create(['grade' => '8', 'status' => 'Active']);
        InstitutionStudent::factory()->for($institution, 'institution')->create(['grade' => '9', 'name' => 'Different Grade']);

        $filters = ['grade' => '8', 'status' => 'Active', 'per_page' => 10];
        $first = $this->actingAs($institution)->get(route('account.institution.students.index', $filters));
        $first->assertOk()->assertSee('Showing 1 to 10 of 11 students')->assertDontSee('Different Grade');
        $secondPage = $first->viewData('students')->nextPageUrl();
        $this->assertStringContainsString('grade=8', $secondPage);
        $this->assertStringContainsString('status=Active', $secondPage);
        $this->get($secondPage)->assertOk()->assertSee('Showing 11 to 11 of 11 students');
    }

    public function test_portal_records_and_referral_student_options_are_private_to_each_institution(): void
    {
        $otherStudent = InstitutionStudent::factory()->create(['name' => 'Private Student']);
        $otherReferral = InstitutionReferral::factory()->for($otherStudent, 'student')->create(['program' => 'Private Program']);
        $student = InstitutionStudent::factory()->create();
        $institution = User::findOrFail($student->user_id);
        $referral = InstitutionReferral::factory()->for($student, 'student')->create();

        $this->actingAs($institution)->get(route('account.institution.referrals.index'))->assertOk()->assertDontSee('Private Program');
        $this->get(route('account.institution.referrals.create'))->assertOk()->assertDontSee('Private Student');
        $this->get(route('account.institution.students.edit', $otherStudent))->assertNotFound();
        $this->put(route('account.institution.students.update', $otherStudent))->assertNotFound();
        $this->get(route('account.institution.referrals.edit', $otherReferral))->assertNotFound();
        $this->put(route('account.institution.referrals.update', $otherReferral))->assertNotFound();

        $details = [
            'institution_student_id' => $otherStudent->id, 'program' => 'New Program',
            'referred_on' => '2025-05-08', 'status' => 'Pending', 'stage' => 'Discovery',
        ];
        $this->post(route('account.institution.referrals.store'), $details)->assertSessionHasErrors('institution_student_id');
        $this->put(route('account.institution.referrals.update', $referral), $details)->assertSessionHasErrors('institution_student_id');
        $this->assertSame($student->id, $referral->refresh()->institution_student_id);
    }

    public function test_guests_and_other_account_types_cannot_access_institution_records(): void
    {
        $this->get(route('account.institution.students.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['account_type' => 'Family']));
        $this->get(route('account.institution.students.index'))->assertForbidden();
        $this->post(route('account.institution.students.store'))->assertForbidden();
        $this->get(route('account.institution.referrals.index'))->assertForbidden();
        $this->post(route('account.institution.referrals.store'))->assertForbidden();
    }
}
