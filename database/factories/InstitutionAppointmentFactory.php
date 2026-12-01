<?php

namespace Database\Factories;

use App\Models\InstitutionAppointment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InstitutionAppointment> */
class InstitutionAppointmentFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['account_type' => 'Institution']),
            'title' => fake()->words(3, true),
            'starts_at' => now()->addDay(),
            'status' => 'Upcoming',
        ];
    }
}
