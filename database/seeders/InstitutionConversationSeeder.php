<?php

namespace Database\Seeders;

use App\Models\InstitutionConversation;
use App\Models\User;
use Illuminate\Database\Seeder;

class InstitutionConversationSeeder extends Seeder
{
    public function run(): void
    {
        $institution = User::query()->where('account_type', 'Institution')->where('email', 'institution-demo@example.test')->first();
        $provider = User::query()->where('account_type', 'Provider')->where('email', 'institution-demo-provider@example.test')->first();

        if ($institution && $provider) {
            InstitutionConversation::query()->firstOrCreate(['institution_id' => $institution->id, 'recipient_id' => $provider->id]);
        }
    }
}
