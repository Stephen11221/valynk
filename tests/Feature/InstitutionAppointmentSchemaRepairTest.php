<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class InstitutionAppointmentSchemaRepairTest extends TestCase
{
    use RefreshDatabase;

    public function test_repair_restores_missing_appointment_columns(): void
    {
        Schema::drop('institution_appointments');
        Schema::create('institution_appointments', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });

        $migration = require database_path('migrations/2026_12_01_083631_add_missing_columns_to_institution_appointments_table.php');
        $migration->up();

        $institution = User::factory()->create(['account_type' => 'Institution']);
        $institution->institutionAppointments()->create([
            'title' => 'Program consultation',
            'starts_at' => '2026-12-01 09:00:00',
            'status' => 'Upcoming',
        ]);

        $this->assertDatabaseHas('institution_appointments', [
            'user_id' => $institution->id,
            'title' => 'Program consultation',
            'status' => 'Upcoming',
        ]);
        $this->assertTrue(Schema::hasIndex('institution_appointments', ['user_id', 'starts_at']));
    }

    public function test_repair_refuses_to_change_required_columns_when_records_exist(): void
    {
        Schema::drop('institution_appointments');
        Schema::create('institution_appointments', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });
        DB::table('institution_appointments')->insert([
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_01_083631_add_missing_columns_to_institution_appointments_table.php');

        try {
            $migration->up();
            $this->fail('The repair should not guess values for required appointment columns.');
        } catch (\RuntimeException $exception) {
            $this->assertSame(
                'Cannot repair institution_appointments because required columns are missing and the table contains records.',
                $exception->getMessage(),
            );
        }

        $this->assertDatabaseCount('institution_appointments', 1);
        $this->assertFalse(Schema::hasColumn('institution_appointments', 'status'));
    }

    public function test_repair_cannot_be_rolled_back_silently(): void
    {
        $migration = require database_path('migrations/2026_12_01_083631_add_missing_columns_to_institution_appointments_table.php');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('This schema repair cannot be rolled back safely because restored columns may contain appointment data.');

        $migration->down();
    }
}
