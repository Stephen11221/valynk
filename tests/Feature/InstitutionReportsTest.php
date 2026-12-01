<?php

namespace Tests\Feature;

use App\Models\InstitutionEngagement;
use App\Models\InstitutionProgram;
use App\Models\InstitutionStudent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class InstitutionReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_use_scoped_records_and_compare_matching_periods(): void
    {
        $this->travelTo(Carbon::parse('2025-05-27 10:00:00', 'Africa/Nairobi'));
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create([
            'name' => 'Robotics Workshop', 'status' => 'Completed', 'starts_on' => '2025-04-20', 'ends_on' => '2025-05-23',
        ]);
        $student = InstitutionStudent::factory()->for($institution, 'institution')->create([
            'enrolled_on' => '2025-04-12', 'stage' => 'Strengthen',
        ]);
        $program->students()->attach($student);
        InstitutionStudent::factory()->for($institution, 'institution')->create(['enrolled_on' => '2025-05-28']);
        InstitutionEngagement::factory()->create([
            'institution_program_id' => $program->id, 'starts_on' => '2025-04-03', 'score' => 60,
        ]);
        InstitutionEngagement::factory()->create([
            'institution_program_id' => $program->id, 'starts_on' => '2025-05-03', 'status' => 'Completed', 'score' => 80,
        ]);
        InstitutionEngagement::factory()->create([
            'institution_program_id' => $program->id, 'starts_on' => '2025-05-03', 'score' => 100,
        ]);
        $foreign = InstitutionProgram::factory()->create(['name' => 'Private Academy']);
        InstitutionEngagement::factory()->create(['institution_program_id' => $foreign->id, 'starts_on' => '2025-05-03', 'score' => 1]);

        $this->actingAs($institution)->get(route('dashboard'))->assertOk()->assertSee(route('account.institution.reports.index'));
        $response = $this->get(route('account.institution.reports.index'));
        $response->assertOk()->assertSee('Robotics Workshop')->assertSee('Satisfaction Rate')->assertSee('No data available')->assertDontSee('Private Academy');

        $this->assertSame(1, $response->viewData('current')['students']);
        $this->assertSame(1, $response->viewData('current')['completions']);
        $this->assertSame(2, $response->viewData('current')['engagements']);
        $this->assertSame(90.0, $response->viewData('current')['impact']);
        $this->assertSame(1, $response->viewData('previous')['engagements']);
        $this->assertSame(['label' => '3 May', 'count' => 2, 'score' => 90.0, 'previous' => 1], $response->viewData('trend')[2]);
        $this->assertSame(1, (int) $response->viewData('stageCounts')->get('Strengthen'));
        $this->assertSame(1, $response->viewData('programPerformance')->first()->completed_total);
    }

    public function test_program_and_date_filters_update_the_metrics_and_available_reports(): void
    {
        $this->travelTo(Carbon::parse('2025-05-27 10:00:00', 'Africa/Nairobi'));
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create(['name' => 'Reading Workshop']);
        $other = InstitutionProgram::factory()->for($institution, 'institution')->create(['name' => 'Chess Club']);
        foreach ([$program, $other] as $record) {
            InstitutionEngagement::factory()->create(['institution_program_id' => $record->id, 'starts_on' => '2025-04-10']);
        }

        $this->actingAs($institution)->get(route('account.institution.reports.index', [
            'period' => 'custom', 'from' => '2025-04-08', 'to' => '2025-04-12',
            'program' => $program->id, 'trend_grain' => 'weekly', 'q' => 'effectiveness',
        ]))->assertOk()->assertSee('No reports match this search.')
            ->assertViewHas('current', fn (array $current): bool => $current['engagements'] === 1)
            ->assertViewHas('programPerformance', fn ($programs): bool => $programs->pluck('name')->all() === ['Reading Workshop'])
            ->assertViewHas('trend', fn (array $trend): bool => count($trend) === 1);

        $this->get(route('account.institution.reports.index', ['month' => '2025-04', 'period' => 'qtd']))
            ->assertOk()->assertViewHas('current', fn (array $current): bool => $current['engagements'] === 2);
        $this->get(route('account.institution.reports.index', ['period' => 'ytd']))
            ->assertOk()->assertViewHas('current', fn (array $current): bool => $current['engagements'] === 2);
    }

    public function test_report_export_is_filtered_and_csv_cells_are_safe_for_spreadsheets(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create(['name' => '=Private Formula Example']);
        InstitutionProgram::factory()->create(['name' => 'Another Institution Program']);

        $this->actingAs($institution);
        $response = $this->get(route('account.institution.reports.export', [
            'report' => 'programs', 'program' => $program->id, 'month' => '2025-05',
        ]))->assertDownload('institution-programs-report.csv');

        $csv = $response->streamedContent();
        $this->assertStringContainsString('2025-05-01,2025-05-31', $csv);
        $this->assertStringContainsString("'=Private Formula Example", $csv);
        $this->assertStringNotContainsString('Another Institution Program', $csv);
    }

    public function test_report_routes_reject_unauthorized_accounts_and_invalid_scope(): void
    {
        $index = route('account.institution.reports.index');
        $this->get($index)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Provider']))->get($index)->assertForbidden();
        $this->get(route('account.institution.reports.export'))->assertForbidden();

        $this->actingAs(User::factory()->create(['account_type' => 'Institution']));
        $foreign = InstitutionProgram::factory()->create();
        $this->getJson(route('account.institution.reports.export', ['program' => $foreign->id]))->assertUnprocessable()->assertJsonValidationErrors('program');
        $this->getJson(route('account.institution.reports.index', ['period' => 'custom', 'from' => '2025-02-01', 'to' => '2025-01-01']))
            ->assertUnprocessable()->assertJsonValidationErrors('to');
        $this->getJson(route('account.institution.reports.index', ['period' => 'custom', 'from' => '2020-01-01', 'to' => '2022-01-01']))
            ->assertUnprocessable()->assertJsonValidationErrors('to');
    }
}
