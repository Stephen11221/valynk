<?php

namespace Database\Factories;

use App\Models\ProviderApplication;
use App\Models\ProviderOpportunity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProviderApplication> */
class ProviderApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'provider_opportunity_id' => ProviderOpportunity::factory(),
            'provider_profile_id' => fn () => User::factory()->create(['account_type' => 'Provider'])
                ->providerProfile()->create(['service' => 'Tutoring', 'category' => 'Education'])->id,
            'statement' => fake()->paragraph(), 'status' => 'Submitted',
        ];
    }
}
