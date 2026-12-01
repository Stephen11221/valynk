<?php

namespace Database\Factories;

use App\Models\ProviderInvoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProviderInvoice> */
class ProviderInvoiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'provider_profile_id' => fn () => User::factory()->create(['account_type' => 'Provider'])
                ->providerProfile()->create(['service' => 'Tutoring', 'category' => 'Education'])->id,
            'reference' => fake()->unique()->bothify('INV-####'), 'client' => fake()->name(),
            'description' => 'Mathematics tuition', 'amount_cents' => 100000,
            'issued_on' => today()->subDay(), 'due_on' => today()->addWeek(),
        ];
    }
}
