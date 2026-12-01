<?php

namespace Database\Seeders;

use App\Models\InstitutionConversation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;

class InstitutionMessageSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(InstitutionConversationSeeder::class);
        $thread = InstitutionConversation::query()
            ->whereHas('institution', fn (Builder $query): Builder => $query->where('email', 'institution-demo@example.test'))
            ->whereHas('recipient', fn (Builder $query): Builder => $query->where('email', 'institution-demo-provider@example.test'))->first();

        $thread?->messages()->firstOrCreate(['body' => 'Can we confirm the demo program schedule?'], ['sender_id' => $thread->institution_id]);
    }
}
