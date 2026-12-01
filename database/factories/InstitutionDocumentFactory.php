<?php

namespace Database\Factories;

use App\Models\InstitutionDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<InstitutionDocument> */
class InstitutionDocumentFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['account_type' => 'Institution']),
            'name' => fake()->words(3, true).'.pdf',
            'category' => 'reports',
            'path' => 'institution-documents/'.Str::uuid().'.pdf',
            'extension' => 'pdf',
            'size' => 1024,
        ];
    }
}
