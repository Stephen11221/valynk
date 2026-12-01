<?php

namespace Database\Factories;

use App\Models\InstitutionConversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InstitutionConversation> */
class InstitutionConversationFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'institution_id' => User::factory()->state(['account_type' => 'Institution']),
            'recipient_id' => User::factory()->state(['account_type' => 'Provider']),
        ];
    }
}
