<?php

namespace Database\Factories;

use App\Models\InstitutionConversation;
use App\Models\InstitutionMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InstitutionMessage> */
class InstitutionMessageFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'institution_conversation_id' => InstitutionConversation::factory(),
            'sender_id' => fn (array $attributes): int => InstitutionConversation::query()->findOrFail($attributes['institution_conversation_id'])->institution_id,
            'body' => fake()->sentence(),
        ];
    }
}
