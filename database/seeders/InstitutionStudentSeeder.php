<?php

namespace Database\Seeders;

use App\Models\InstitutionStudent;
use App\Models\User;
use Illuminate\Database\Seeder;

class InstitutionStudentSeeder extends Seeder
{
    public function run(): void
    {
        $institution = User::query()->where('account_type', 'Institution')->where('email', 'institution-demo@example.test')->first();

        if ($institution) {
            foreach (range(1, 8) as $number) {
                $institution->institutionStudents()->firstOrCreate(
                    ['student_number' => 'DEMO-'.$number],
                    InstitutionStudent::factory()->make(['user_id' => $institution->id, 'name' => 'Demo Student '.$number])->only(['name', 'grade', 'stage', 'age', 'gender', 'enrolled_on', 'status']),
                );
            }
        }
    }
}
