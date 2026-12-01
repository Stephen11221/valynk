<?php

namespace Database\Seeders;

use App\Models\InstitutionReferral;
use App\Models\InstitutionStudent;
use Illuminate\Database\Seeder;

class InstitutionReferralSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(InstitutionStudentSeeder::class);

        $students = InstitutionStudent::query()->whereIn('user_id', function ($query): void {
            $query->select('id')->from('users')->where('account_type', 'Institution')->where('email', 'institution-demo@example.test');
        })->whereLike('student_number', 'DEMO-%')->get();

        foreach ($students as $student) {
            $student->referrals()->firstOrCreate([], InstitutionReferral::factory()->make([
                'institution_student_id' => $student->id,
            ])->only(['program', 'referred_on', 'status', 'stage']));
        }
    }
}
