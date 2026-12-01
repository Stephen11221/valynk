<?php

namespace Tests\Feature;

use App\Models\InstitutionProgram;
use App\Models\InstitutionStudent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionProgramsTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_can_create_and_update_a_program_and_its_enrollment(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $student = InstitutionStudent::factory()->for($institution, 'institution')->create(['name' => 'Sam Example']);
        $details = $this->details() + ['student_ids' => [$student->id]];

        $this->actingAs($institution)->get(route('dashboard'))->assertOk()->assertSee(route('account.institution.programs.index'));
        $this->get(route('account.institution.programs.create'))->assertOk()->assertSee('Sam Example');
        $this->post(route('account.institution.programs.store'), $details)->assertSessionHasNoErrors()
            ->assertRedirect(route('account.institution.programs.index'));

        $program = $institution->institutionPrograms()->sole();
        $this->assertSame($student->id, $program->students()->sole()->id);
        $this->get(route('account.institution.programs.index'))->assertOk()
            ->assertSee('Reading Workshop')->assertSee('Programs by Stage')->assertSee('Total Students Enrolled')
            ->assertViewHas('studentTotal', 1);
        $this->get(route('account.institution.programs.edit', $program))->assertOk()->assertSee('Sam Example');

        $this->put(route('account.institution.programs.update', $program), array_replace($details, ['status' => 'Archived', 'student_ids' => []]))
            ->assertSessionHasNoErrors()->assertRedirect(route('account.institution.programs.index'));
        $this->assertSame('Archived', $program->refresh()->status);
        $this->assertFalse($program->students()->exists());
        $this->get(route('account.institution.programs.index', ['status' => 'Archived']))->assertOk()->assertSee('Reading Workshop');
    }

    public function test_program_filters_and_insights_use_the_selected_month_and_real_enrollments(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $student = InstitutionStudent::factory()->for($institution, 'institution')->create();
        $active = InstitutionProgram::factory()->for($institution, 'institution')->create($this->details());
        $active->students()->attach($student);
        $upcoming = InstitutionProgram::factory()->for($institution, 'institution')->create(array_replace($this->details(), [
            'name' => 'Robotics Group', 'status' => 'Upcoming', 'stage' => 'Direct', 'category' => 'STEM',
            'starts_on' => '2025-06-04', 'ends_on' => null,
        ]));
        $upcoming->students()->attach($student);

        $this->actingAs($institution)->get(route('account.institution.programs.index', [
            'month' => '2025-06', 'status' => 'Upcoming', 'q' => 'Robotics', 'category' => 'STEM',
            'stage' => 'Direct', 'provider' => 'Example Learning Centre',
        ]))->assertOk()->assertSee('Robotics Group')->assertDontSee('Reading Workshop')
            ->assertViewHas('studentTotal', 1)
            ->assertViewHas('stageCounts', fn ($stages): bool => (int) $stages->sum() === 2);

        $this->get(route('account.institution.programs.index', ['month' => '2025-04']))
            ->assertOk()->assertSee('No programs to display')->assertViewHas('studentTotal', 0);
    }

    public function test_programs_and_enrollment_options_are_scoped_to_the_institution(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create();
        $privateProgram = InstitutionProgram::factory()->create(['name' => 'Private Workshop']);
        $privateStudent = InstitutionStudent::factory()->create(['name' => 'Private Student']);

        $this->actingAs($institution)->get(route('account.institution.programs.index'))->assertOk()->assertDontSee('Private Workshop');
        $this->get(route('account.institution.programs.create'))->assertOk()->assertDontSee('Private Student');
        $this->get(route('account.institution.programs.edit', $privateProgram))->assertNotFound();
        $this->put(route('account.institution.programs.update', $privateProgram))->assertNotFound();

        $details = $this->details() + ['student_ids' => [$privateStudent->id]];
        $this->post(route('account.institution.programs.store'), $details)->assertSessionHasErrors('student_ids');
        $this->put(route('account.institution.programs.update', $program), $details)->assertSessionHasErrors('student_ids');
        $this->assertFalse($program->students()->exists());

        $this->post(route('account.institution.programs.store'), array_replace($this->details(), ['ends_on' => '2025-05-01']))
            ->assertSessionHasErrors('ends_on');
    }

    public function test_only_institution_accounts_can_manage_programs(): void
    {
        $this->get(route('account.institution.programs.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Provider']));
        $this->get(route('account.institution.programs.index'))->assertForbidden();
        $this->post(route('account.institution.programs.store'), $this->details())->assertForbidden();
    }

    /** @return array<string, string> */
    private function details(): array
    {
        return [
            'name' => 'Reading Workshop', 'format' => 'Six sessions', 'category' => 'Learning Support',
            'provider' => 'Example Learning Centre', 'stage' => 'Strengthen', 'status' => 'Active',
            'starts_on' => '2025-05-12', 'ends_on' => '2025-06-30',
        ];
    }
}
