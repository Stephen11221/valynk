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
        Schema::create('institution_program_student', function (Blueprint $table) {
            $table->foreignId('institution_program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('institution_student_id')->constrained()->cascadeOnDelete();
            $table->primary(['institution_program_id', 'institution_student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institution_program_student');
    }
};
