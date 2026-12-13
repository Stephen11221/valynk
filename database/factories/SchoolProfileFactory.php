<?php

namespace Database\Factories;

use App\Models\SchoolProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SchoolProfile> */
class SchoolProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['account_type' => 'Institution']),
            'name' => fake()->company().' School',
            'county' => 'Nairobi',
            'level' => 'primary',
            'contact_role' => 'School Director',
        ];
    }
}
