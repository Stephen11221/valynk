<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class OrganisationWorkspaceSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $user = User::query()->where('account_type', 'Organisation')->where('is_admin', false)
            ->where('email', 'organisation-demo@example.test')->first();
        if (! $user) {
            return;
        }

        $profile = $user->organisationProfile()->firstOrCreate([], [
            'name' => 'VALYNK Demo Foundation',
            'type' => 'Foundation',
            'location' => 'Nairobi',
            'contact_email' => $user->email,
        ]);
        $profile->requests()->firstOrCreate(['module' => 'sponsorships', 'title' => 'Demo community development cohort'], [
            'description' => 'Explore group learner support for a future community cohort.',
            'quantity' => 25,
        ]);
    }
}
