<?php

namespace Database\Factories;

use App\Models\InstitutionFolder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InstitutionFolder> */
class InstitutionFolderFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['account_type' => 'Institution']),
            'name' => fake()->words(2, true),
        ];
    }
}
