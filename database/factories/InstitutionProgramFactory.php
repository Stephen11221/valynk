<?php

namespace Database\Factories;

use App\Models\InstitutionProgram;
use App\Models\InstitutionStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InstitutionProgram> */
class InstitutionProgramFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['account_type' => 'Institution']),
            'name' => fake()->unique()->words(3, true),
            'format' => 'Weekly sessions',
            'category' => 'Learning Support',
            'provider' => 'Learning Centre',
            'stage' => fake()->randomElement(InstitutionStudent::STAGES),
            'starts_on' => today()->toDateString(),
            'ends_on' => today()->addWeeks(8)->toDateString(),
            'status' => 'Draft',
        ];
    }
}
