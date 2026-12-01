<?php

namespace Tests\Feature;

use App\Models\InstitutionConversation;
use App\Models\InstitutionMessage;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class InstitutionConversationSchemaRepairTest extends TestCase
{
    use RefreshDatabase;

    public function test_repair_restores_message_relationship_and_unread_count_query(): void
    {
        Schema::drop('institution_messages');
        Schema::drop('institution_conversations');
        Schema::create('institution_conversations', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });
        Schema::create('institution_messages', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });

        $migration = require database_path('migrations/2026_12_01_084516_repair_institution_conversation_and_message_schemas.php');
        $migration->up();

        $institution = User::factory()->create(['account_type' => 'Institution']);
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $conversation = InstitutionConversation::factory()
            ->for($institution, 'institution')
            ->for($provider, 'recipient')
            ->create();
        InstitutionMessage::factory()->for($conversation, 'conversation')->create([
            'sender_id' => $provider->id,
            'body' => 'Please confirm the appointment.',
        ]);

        $this->actingAs($institution)
            ->get(route('account.institution.messages.index'))
            ->assertOk()
            ->assertViewHas('counts', fn (array $counts): bool => $counts['unread'] === 1)
            ->assertViewHas('threads', fn ($threads): bool => $threads->first()['unread'] === 1);
    }

    public function test_repair_refuses_to_add_missing_required_message_columns_when_messages_exist(): void
    {
        Schema::drop('institution_messages');
        Schema::create('institution_messages', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });
        DB::table('institution_messages')->insert([
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_01_084516_repair_institution_conversation_and_message_schemas.php');

        try {
            $migration->up();
            $this->fail('The repair must not guess required message relationships.');
        } catch (\RuntimeException $exception) {
            $this->assertSame(
                'Cannot repair institution_messages because required columns are missing and the table contains records.',
                $exception->getMessage(),
            );
        }

        $this->assertDatabaseCount('institution_messages', 1);
        $this->assertFalse(Schema::hasColumn('institution_messages', 'institution_conversation_id'));
    }
}
