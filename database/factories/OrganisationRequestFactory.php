<?php

namespace Database\Factories;

use App\Models\OrganisationProfile;
use App\Models\OrganisationRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrganisationRequest> */
class OrganisationRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'organisation_profile_id' => OrganisationProfile::factory(),
            'module' => 'sponsorships',
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'quantity' => 25,
        ];
    }
}
