<?php

namespace Database\Seeders;

use App\Models\InstitutionProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class InstitutionProgramSeeder extends Seeder
{
    public function run(): void
    {
        $institution = User::query()->where('account_type', 'Institution')->where('email', 'institution-demo@example.test')->first();
        if (! $institution) {
            return;
        }

        $this->call(InstitutionStudentSeeder::class);
        $studentIds = $institution->institutionStudents()->whereLike('student_number', 'DEMO-%')->orderBy('id')->pluck('id');

        foreach (['Reading Workshop' => 'Active', 'Robotics Club' => 'Upcoming', 'Study Skills' => 'Completed', 'Peer Mentorship' => 'Draft'] as $name => $status) {
            $program = $institution->institutionPrograms()->firstOrCreate(
                ['name' => $name],
                InstitutionProgram::factory()->make(['user_id' => $institution->id, 'name' => $name, 'status' => $status])->getAttributes(),
            );
            if ($program->wasRecentlyCreated && $status !== 'Draft') {
                $program->students()->attach($studentIds->take(3)->all());
            }
        }
    }
}
