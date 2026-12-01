<?php

namespace Database\Factories;

use App\Models\ProviderInvoice;
use App\Models\ProviderPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProviderPayment> */
class ProviderPaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'provider_invoice_id' => ProviderInvoice::factory(), 'reference' => fake()->unique()->bothify('PAY-######'),
            'method' => 'Bank transfer', 'amount_cents' => 50000, 'received_at' => now()->subHour(),
        ];
    }
}
