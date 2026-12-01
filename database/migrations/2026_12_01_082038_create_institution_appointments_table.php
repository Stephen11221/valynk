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
        Schema::create('institution_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('institution_program_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('institution_student_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 180);
            $table->string('provider', 180)->nullable();
            $table->string('parent_name', 180)->nullable();
            $table->dateTime('starts_at');
            $table->string('status', 20);
            $table->string('attendance', 20)->nullable();
            $table->index(['user_id', 'starts_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institution_appointments');
    }
};
