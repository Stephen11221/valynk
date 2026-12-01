<?php

namespace Tests\Feature;

use App\Models\InstitutionEngagement;
use App\Models\InstitutionProgram;
use App\Models\InstitutionStudent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionEngagementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_institution_can_track_an_engagement_from_its_program_and_update_it(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create([
            'name' => 'Robotics Workshop', 'provider' => 'Example Learning Centre',
        ]);
        $student = InstitutionStudent::factory()->for($institution, 'institution')->create();
        $program->students()->attach($student);

        $url = route('account.institution.engagements.create', ['program' => $program->id]);
        $this->actingAs($institution)->get(route('account.institution.programs.edit', $program))->assertOk()->assertSee($url);
        $this->get($url)->assertOk()->assertViewHas('record', fn (InstitutionEngagement $record): bool => (int) $record->institution_program_id === $program->id);
        $this->post(route('account.institution.engagements.store'), $this->details($program))
            ->assertSessionHasNoErrors()->assertRedirect(route('account.institution.engagements.index'));

        $engagement = InstitutionEngagement::query()->sole();
        $this->get(route('account.institution.engagements.index', ['q' => $engagement->reference(), 'tab' => 'Active', 'month' => '2025-05']))
            ->assertOk()->assertSee($engagement->reference())->assertSee('Robotics Workshop')->assertSee('92%')
            ->assertViewHas('studentTotal', 1);
        $this->get(route('account.institution.engagements.edit', $engagement))->assertOk()->assertSee('Example Learning Centre');

        $this->put(route('account.institution.engagements.update', $engagement), array_replace($this->details($program), [
            'status' => 'Completed', 'next_session_on' => null,
        ]))->assertSessionHasNoErrors();
        $this->assertSame('Completed', $engagement->refresh()->status);
        $this->assertNull($engagement->next_session_on);

        $this->get(route('account.institution.engagements.index', ['tab' => 'Active']))->assertOk()->assertDontSee($engagement->reference());
        $this->get(route('account.institution.engagements.index', ['tab' => 'Completed']))->assertOk()->assertSee($engagement->reference());
    }

    public function test_engagement_filters_and_report_use_institution_records_and_the_selected_period(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create(['name' => '=Workshop', 'provider' => 'Learning Centre']);
        $student = InstitutionStudent::factory()->for($institution, 'institution')->create();
        $program->students()->attach($student);
        $matching = InstitutionEngagement::factory()->create($this->details($program));
        InstitutionEngagement::factory()->create(array_replace($this->details($program), ['status' => 'On Hold']));
        $outsideMonth = InstitutionEngagement::factory()->create(array_replace($this->details($program), ['starts_on' => '2025-04-15']));
        $foreign = InstitutionEngagement::factory()->create();

        $filters = ['provider' => 'Learning Centre', 'program_name' => '=Workshop', 'month' => '2025-05', 'status' => 'In Progress'];
        $this->actingAs($institution)->get(route('account.institution.engagements.index', $filters))
            ->assertOk()->assertSee($matching->reference())->assertDontSee($outsideMonth->reference())
            ->assertViewHas('studentTotal', 1)
            ->assertViewHas('statusCounts', fn ($counts): bool => (int) $counts->sum() === 2);

        $response = $this->get(route('account.institution.engagements.report', $filters))->assertDownload('engagement-report.csv');
        $csv = $response->streamedContent();
        $this->assertStringContainsString($matching->reference(), $csv);
        $this->assertStringContainsString("'=Workshop", $csv);
        $this->assertStringNotContainsString($outsideMonth->reference(), $csv);
        $this->assertStringNotContainsString($foreign->reference(), $csv);
    }

    public function test_an_institution_cannot_access_or_link_another_institutions_records(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create();
        $engagement = InstitutionEngagement::factory()->create($this->details($program));
        $privateProgram = InstitutionProgram::factory()->create(['name' => 'Private Program']);
        $privateEngagement = InstitutionEngagement::factory()->create($this->details($privateProgram));

        $this->actingAs($institution)->get(route('account.institution.engagements.index'))->assertOk()->assertDontSee('Private Program');
        $this->get(route('account.institution.engagements.create'))->assertOk()->assertDontSee('Private Program');
        $this->get(route('account.institution.engagements.edit', $privateEngagement))->assertNotFound();
        $this->put(route('account.institution.engagements.update', $privateEngagement), $this->details($program))->assertNotFound();
        $this->post(route('account.institution.engagements.store'), $this->details($privateProgram))->assertSessionHasErrors('institution_program_id');
        $this->put(route('account.institution.engagements.update', $engagement), $this->details($privateProgram))->assertSessionHasErrors('institution_program_id');
        $this->assertSame($program->id, $engagement->refresh()->institution_program_id);
    }

    public function test_engagement_validation_and_account_permissions(): void
    {
        $this->get(route('account.institution.engagements.report'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Provider']));
        $this->get(route('account.institution.engagements.index'))->assertForbidden();
        $this->get(route('account.institution.engagements.report'))->assertForbidden();
        $this->post(route('account.institution.engagements.store'))->assertForbidden();

        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create();
        $invalid = array_replace($this->details($program), [
            'next_session_on' => '2025-05-01', 'sessions_completed' => 6, 'sessions_planned' => 5,
        ]);
        $this->actingAs($institution)->post(route('account.institution.engagements.store'), $invalid)
            ->assertSessionHasErrors(['next_session_on', 'sessions_completed']);
        $this->assertDatabaseCount('institution_engagements', 0);
    }

    /** @return array<string, int|string> */
    private function details(InstitutionProgram $program): array
    {
        return [
            'institution_program_id' => $program->id, 'starts_on' => '2025-05-12', 'next_session_on' => '2025-05-20',
            'status' => 'In Progress', 'health' => 'On Track', 'score' => 92, 'participation_rate' => 89,
            'sessions_completed' => 3, 'sessions_planned' => 5,
        ];
    }
}
