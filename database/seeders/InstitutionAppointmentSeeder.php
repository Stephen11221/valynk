<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class InstitutionAppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $institution = User::query()->where('account_type', 'Institution')->where('email', 'institution-demo@example.test')->first();
        if ($institution) {
            $this->call(InstitutionProgramSeeder::class);
            $program = $institution->institutionPrograms()->where('name', 'Reading Workshop')->first();
            $institution->institutionAppointments()->firstOrCreate(['title' => 'Demo program consultation'], [
                'institution_program_id' => $program?->id, 'status' => 'Upcoming', 'starts_at' => now()->addDay(),
            ]);
        }
    }
}
