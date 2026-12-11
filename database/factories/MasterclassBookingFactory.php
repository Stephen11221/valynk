<?php

namespace Database\Factories;

use App\Models\MasterclassBooking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MasterclassBooking> */
class MasterclassBookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'plan' => 'single',
            'session_key' => 'digital-parenting',
            'amount' => 200,
            'standard_amount' => 200,
            'credits' => 1,
            'status' => 'pending',
            'details' => [
                'name' => fake()->name(),
                'email' => fake()->safeEmail(),
                'phone' => '+254712345678',
                'attendance' => 'live',
            ],
            'payment_method' => 'mpesa',
        ];
    }
}
