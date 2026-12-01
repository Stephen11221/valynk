<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $conversationColumns = [
            'institution_id',
            'recipient_id',
            'institution_program_id',
            'is_important',
            'is_muted',
            'is_archived',
        ];
        $missingConversationColumns = array_values(array_filter(
            $conversationColumns,
            fn (string $column): bool => ! Schema::hasColumn('institution_conversations', $column),
        ));
        $requiredConversationColumns = ['institution_id', 'recipient_id'];

        if (array_intersect($requiredConversationColumns, $missingConversationColumns) !== []
            && DB::table('institution_conversations')->exists()) {
            throw new RuntimeException('Cannot repair institution_conversations because required columns are missing and the table contains records.');
        }

        $conversationForeignKeys = array_filter(
            ['institution_id', 'recipient_id', 'institution_program_id'],
            fn (string $column): bool => Schema::hasColumn('institution_conversations', $column)
                && ! Schema::hasForeignKey('institution_conversations', [$column]),
        );
        $addConversationUniqueIndex = ! Schema::hasIndex('institution_conversations', ['institution_id', 'recipient_id'], 'unique');

        Schema::table('institution_conversations', function (Blueprint $table) use ($missingConversationColumns, $conversationForeignKeys, $addConversationUniqueIndex): void {
            foreach (['institution_id', 'recipient_id'] as $column) {
                if (in_array($column, $missingConversationColumns, true)) {
                    $table->foreignId($column)->constrained('users')->cascadeOnDelete();
                } elseif (in_array($column, $conversationForeignKeys, true)) {
                    $table->foreign($column)->references('id')->on('users')->cascadeOnDelete();
                }
            }

            if (in_array('institution_program_id', $missingConversationColumns, true)) {
                $table->foreignId('institution_program_id')->nullable()->constrained()->nullOnDelete();
            } elseif (in_array('institution_program_id', $conversationForeignKeys, true)) {
                $table->foreign('institution_program_id')->references('id')->on('institution_programs')->nullOnDelete();
            }

            foreach (['is_important', 'is_muted', 'is_archived'] as $column) {
                if (in_array($column, $missingConversationColumns, true)) {
                    $table->boolean($column)->default(false);
                }
            }

            if ($addConversationUniqueIndex) {
                $table->unique(['institution_id', 'recipient_id']);
            }
        });

        $messageColumns = [
            'institution_conversation_id',
            'sender_id',
            'body',
            'attachment_path',
            'attachment_name',
            'attachment_size',
            'read_at',
        ];
        $missingMessageColumns = array_values(array_filter(
            $messageColumns,
            fn (string $column): bool => ! Schema::hasColumn('institution_messages', $column),
        ));
        $requiredMessageColumns = ['institution_conversation_id', 'sender_id'];

        if (array_intersect($requiredMessageColumns, $missingMessageColumns) !== []
            && DB::table('institution_messages')->exists()) {
            throw new RuntimeException('Cannot repair institution_messages because required columns are missing and the table contains records.');
        }

        $messageForeignKeys = array_filter(
            ['institution_conversation_id', 'sender_id'],
            fn (string $column): bool => Schema::hasColumn('institution_messages', $column)
                && ! Schema::hasForeignKey('institution_messages', [$column]),
        );
        $addMessageThreadIndex = ! Schema::hasIndex('institution_messages', 'institution_message_thread_index');

        Schema::table('institution_messages', function (Blueprint $table) use ($missingMessageColumns, $messageForeignKeys, $addMessageThreadIndex): void {
            if (in_array('institution_conversation_id', $missingMessageColumns, true)) {
                $table->foreignId('institution_conversation_id')->constrained()->cascadeOnDelete();
            } elseif (in_array('institution_conversation_id', $messageForeignKeys, true)) {
                $table->foreign('institution_conversation_id')->references('id')->on('institution_conversations')->cascadeOnDelete();
            }

            if (in_array('sender_id', $missingMessageColumns, true)) {
                $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            } elseif (in_array('sender_id', $messageForeignKeys, true)) {
                $table->foreign('sender_id')->references('id')->on('users')->cascadeOnDelete();
            }

            if (in_array('body', $missingMessageColumns, true)) {
                $table->text('body')->nullable();
            }

            if (in_array('attachment_path', $missingMessageColumns, true)) {
                $table->string('attachment_path')->nullable();
            }

            if (in_array('attachment_name', $missingMessageColumns, true)) {
                $table->string('attachment_name')->nullable();
            }

            if (in_array('attachment_size', $missingMessageColumns, true)) {
                $table->unsignedInteger('attachment_size')->nullable();
            }

            if (in_array('read_at', $missingMessageColumns, true)) {
                $table->timestamp('read_at')->nullable();
            }

            if ($addMessageThreadIndex) {
                $table->index(['institution_conversation_id', 'id'], 'institution_message_thread_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        throw new RuntimeException('This schema repair cannot be rolled back safely because restored columns may contain message data.');
    }
};
