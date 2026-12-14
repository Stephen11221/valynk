<?php

namespace Database\Factories;

use App\Models\OrganisationProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrganisationProfile> */
class OrganisationProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['account_type' => 'Organisation']),
            'name' => fake()->company(),
            'type' => 'Foundation',
            'location' => 'Nairobi',
            'contact_email' => fake()->safeEmail(),
        ];
    }
}
