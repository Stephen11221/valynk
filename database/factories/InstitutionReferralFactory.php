<?php

namespace Database\Factories;

use App\Models\InstitutionReferral;
use App\Models\InstitutionStudent;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InstitutionReferral> */
class InstitutionReferralFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'institution_student_id' => InstitutionStudent::factory(),
            'program' => fake()->randomElement(['Academic Tutoring', 'STEM Robotics', 'Creative Writing', 'Career Guidance']),
            'referred_on' => today()->toDateString(),
            'status' => 'Pending',
            'stage' => 'Discovery',
        ];
    }
}
