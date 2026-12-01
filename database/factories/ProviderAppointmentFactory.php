<?php

namespace Database\Factories;

use App\Models\DevelopmentChild;
use App\Models\DevelopmentConnection;
use App\Models\ProviderAppointment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProviderAppointment> */
class ProviderAppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'provider_profile_id' => fn () => User::factory()->create(['account_type' => 'Provider'])
                ->providerProfile()->create(['service' => 'Tutoring', 'category' => 'Education'])->id,
            'development_connection_id' => function (array $attributes): int {
                $client = User::factory()->create(['account_type' => 'Family']);
                $child = DevelopmentChild::query()->create([
                    'user_id' => $client->id, 'name' => fake()->firstName(), 'age' => 12, 'grade' => 'Grade 7',
                ]);

                return DevelopmentConnection::query()->create([
                    'user_id' => $client->id, 'development_child_id' => $child->id,
                    'provider_profile_id' => $attributes['provider_profile_id'], 'status' => 'Active',
                ])->id;
            },
            'title' => 'Maths session', 'service' => 'Tutoring', 'delivery_mode' => 'In person', 'venue' => 'Nairobi',
            'starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addHour(), 'status' => 'Scheduled',
        ];
    }
}
