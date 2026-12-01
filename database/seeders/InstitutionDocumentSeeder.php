<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class InstitutionDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $institution = User::query()->where('account_type', 'Institution')->where('email', 'institution-demo@example.test')->first();
        $source = public_path('development-assets/sample-report.pdf');
        if (! $institution || ! is_file($source)) {
            return;
        }

        $this->call(InstitutionFolderSeeder::class);
        $folder = $institution->institutionFolders()->where('name', 'Reports')->firstOrFail();
        $path = 'institution-documents/'.$institution->id.'/sample-report.pdf';
        if (Storage::disk('local')->put($path, file_get_contents($source))) {
            $institution->institutionDocuments()->firstOrCreate(['path' => $path], [
                'institution_folder_id' => $folder->id, 'name' => 'Sample Progress Report.pdf',
                'category' => 'reports', 'extension' => 'pdf', 'size' => filesize($source),
            ]);
        }
    }
}
