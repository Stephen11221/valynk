<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('institution_documents', function (Blueprint $table) {
            $table->id();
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
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institution_documents');
    }
};
