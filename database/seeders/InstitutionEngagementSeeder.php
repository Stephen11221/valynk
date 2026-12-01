<?php

namespace Database\Seeders;

use App\Models\InstitutionEngagement;
use App\Models\User;
use Illuminate\Database\Seeder;

class InstitutionEngagementSeeder extends Seeder
{
    public function run(): void
    {
        $institution = User::query()->where('account_type', 'Institution')->where('email', 'institution-demo@example.test')->first();
        if (! $institution) {
            return;
        }

        $this->call(InstitutionProgramSeeder::class);
        foreach ($institution->institutionPrograms()->whereIn('name', ['Reading Workshop', 'Robotics Club', 'Study Skills'])->get() as $program) {
            InstitutionEngagement::query()->firstOrCreate(
                ['institution_program_id' => $program->id, 'starts_on' => $program->starts_on->toDateString()],
                InstitutionEngagement::factory()->make(['institution_program_id' => $program->id])->getAttributes(),
            );
        }
    }
}
