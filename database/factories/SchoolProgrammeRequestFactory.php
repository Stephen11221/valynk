<?php

namespace Database\Factories;

use App\Models\SchoolProfile;
use App\Models\SchoolProgrammeRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SchoolProgrammeRequest> */
class SchoolProgrammeRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_profile_id' => SchoolProfile::factory(),
            'pathway' => 'training',
            'title' => fake()->sentence(3),
            'details' => fake()->paragraph(),
            'group_size' => 35,
        ];
    }
}
