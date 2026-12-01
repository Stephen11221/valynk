<?php

namespace Database\Factories;

use App\Models\InstitutionStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<InstitutionStudent> */
class InstitutionStudentFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['account_type' => 'Institution']),
            'name' => fake()->name(),
            'student_number' => 'ST-'.Str::upper(Str::random(10)),
            'grade' => (string) fake()->numberBetween(5, 10),
            'stage' => fake()->randomElement(InstitutionStudent::STAGES),
            'age' => fake()->numberBetween(10, 16),
            'gender' => fake()->randomElement(['Male', 'Female']),
            'enrolled_on' => today()->subDays(fake()->numberBetween(1, 30))->toDateString(),
            'status' => 'Active',
        ];
    }
}
