<?php

namespace Tests\Feature;

use App\Models\InstitutionAppointment;
use App\Models\InstitutionProgram;
use App\Models\InstitutionStudent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class InstitutionAppointmentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_institution_can_schedule_edit_and_filter_an_appointment_in_nairobi_time(): void
    {
        $this->travelTo(Carbon::parse('2025-05-01 00:10:00', 'Africa/Nairobi'));
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create(['provider' => 'Learning Centre']);
        $student = InstitutionStudent::factory()->for($institution, 'institution')->create();
        $details = ['title' => 'Program consultation', 'starts_at' => '2025-05-01T00:15', 'status' => 'Upcoming',
            'institution_program_id' => $program->id, 'institution_student_id' => $student->id];
        $day = route('account.institution.appointments.index', ['month' => '2025-05', 'day' => '2025-05-01']);

        $this->actingAs($institution)->get(route('account.institution.appointments.create'))
            ->assertOk()->assertSee($student->name);
        $this->post(route('account.institution.appointments.store'), $details)->assertSessionHasNoErrors()->assertRedirect($day);
        $appointment = $institution->institutionAppointments()->sole();
        $this->assertSame('2025-04-30 21:15:00', $appointment->starts_at->utc()->toDateTimeString());

        $this->get($day)->assertOk()->assertSee('12:15 AM')->assertSee('Learning Centre')
            ->assertViewHas('calendarStatuses', fn ($days): bool => $days->get('2025-05-01')->contains('Upcoming'));
        $this->get(route('account.institution.appointments.index', ['month' => '2025-04', 'view' => 'all']))
            ->assertOk()->assertDontSee('Program consultation');
        $this->get(route('account.institution.appointments.index', ['q' => 'Learning Centre', 'month' => '2025-05']))
            ->assertOk()->assertViewHas('appointments', fn ($appointments): bool => $appointments->total() === 1);
        $this->get(route('account.institution.appointments.edit', $appointment))->assertOk()->assertSee('2025-05-01T00:15');

        $this->put(route('account.institution.appointments.update', $appointment), array_replace($details, [
            'status' => 'Completed', 'attendance' => 'Attended',
        ]))->assertSessionHasNoErrors();
        $this->get($day)->assertOk()->assertSee('100%')->assertSee('Completed');
    }

    public function test_appointment_routes_and_linked_records_are_institution_scoped(): void
    {
        $index = route('account.institution.appointments.index');
        $this->get($index)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Provider']))->get($index)->assertForbidden();

        $institution = User::factory()->create(['account_type' => 'Institution']);
        $private = InstitutionAppointment::factory()->create(['title' => 'Private consultation']);
        $foreignProgram = InstitutionProgram::factory()->create(['user_id' => $private->user_id]);
        $foreignStudent = InstitutionStudent::factory()->create(['user_id' => $private->user_id, 'name' => 'Private Student']);

        $this->actingAs($institution)->get($index)->assertOk()->assertDontSee('Private consultation');
        $this->get(route('account.institution.appointments.create'))->assertOk()->assertDontSee('Private Student');
        $this->get(route('account.institution.appointments.edit', $private))->assertNotFound();
        $this->put(route('account.institution.appointments.update', $private))->assertNotFound();
        $this->post(route('account.institution.appointments.store'), [
            'title' => 'Consultation', 'starts_at' => '2025-05-01T09:00', 'status' => 'Upcoming',
            'institution_program_id' => $foreignProgram->id, 'institution_student_id' => $foreignStudent->id,
        ])->assertSessionHasErrors(['institution_program_id', 'institution_student_id']);
        $this->assertDatabaseCount('institution_appointments', 1);
    }
}
