<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['institution_folders', 'institution_documents'] as $table) {
            if (! Schema::hasColumn($table, 'user_id') && DB::table($table)->exists()) {
                throw new RuntimeException('Cannot repair '.$table.' because it contains records without an institution owner.');
            }
        }

        if (! Schema::hasColumn('institution_folders', 'user_id')) {
            Schema::table('institution_folders', function (Blueprint $table): void {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('name', 100);
                $table->unique(['user_id', 'name']);
            });
        }

        if (! Schema::hasColumn('institution_documents', 'user_id')) {
            Schema::table('institution_documents', function (Blueprint $table): void {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('institution_folder_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('institution_program_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name', 180);
                $table->string('category', 24);
                $table->string('path')->unique();
                $table->string('extension', 8);
                $table->unsignedBigInteger('size');
                $table->unsignedBigInteger('download_count')->default(0);
                $table->timestamp('shared_at')->nullable();
                $table->index(['user_id', 'created_at']);
            });
        }

        if (! Schema::hasColumn('users', 'institution_notification_preferences')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->json('institution_notification_preferences')->nullable();
            });
        }
    }

    public function down(): void
    {
        throw new RuntimeException('This repair cannot be rolled back safely because the restored columns can contain data.');
    }
};
