<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SchoolWorkspaceSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $institution = User::query()->where('account_type', 'Institution')
            ->where('is_admin', false)->where('email', 'institution-demo@example.test')->first();

        if (! $institution) {
            return;
        }

        $school = $institution->schoolProfile()->firstOrCreate([], [
            'name' => 'VALYNK Demo School',
            'county' => 'Nairobi',
            'level' => 'primary',
            'contact_role' => 'School Director',
        ]);
        $school->programmeRequests()->firstOrCreate(['pathway' => 'ict-ai', 'title' => 'Demo coding club'], [
            'details' => 'Explore introductory coding sessions for the school ICT club.',
            'group_size' => 25,
        ]);
    }
}
