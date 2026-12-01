<?php

namespace Database\Factories;

use App\Models\ProviderOpportunity;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProviderOpportunity> */
class ProviderOpportunityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4), 'organisation' => fake()->company(), 'category' => 'Education',
            'location' => 'Nairobi', 'delivery_mode' => 'Online', 'age_group' => 'Ages 11–15',
            'description' => fake()->paragraph(), 'requirements' => fake()->paragraph(),
            'published_at' => now()->subDay(), 'deadline_at' => now()->addWeek(),
        ];
    }
}
