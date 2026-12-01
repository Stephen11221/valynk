<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class InstitutionFolderSeeder extends Seeder
{
    public function run(): void
    {
        $institution = User::query()->where('account_type', 'Institution')->where('email', 'institution-demo@example.test')->first();
        if ($institution) {
            foreach (['Programs', 'Reports', 'Invoices', 'Assessments', 'Marketing Materials'] as $folder) {
                $institution->institutionFolders()->firstOrCreate(['name' => $folder]);
            }
        }
    }
}
