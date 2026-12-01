<?php

namespace Database\Seeders;

use App\Models\ProviderDocument;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProviderDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $provider = User::query()->where('account_type', 'Provider')->where('email', 'provider-documents@example.test')->first();

        if (! $provider) {
            return;
        }

        $path = "provider-documents/{$provider->id}/sample-report.pdf";
        if (Storage::disk('local')->put($path, file_get_contents(public_path('development-assets/sample-report.pdf')))) {
            ProviderDocument::query()->updateOrCreate(
                ['user_id' => $provider->id, 'path' => $path],
                ['type' => 'other', 'name' => 'VALYNK sample report.pdf'],
            );
        }
    }
}
