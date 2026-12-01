<?php

namespace Database\Factories;

use App\Models\ProviderDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<ProviderDocument> */
class ProviderDocumentFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['account_type' => 'Provider']),
            'type' => 'qualification',
            'name' => 'Professional qualification.pdf',
            'path' => 'provider-documents/'.Str::uuid().'.pdf',
        ];
    }
}
