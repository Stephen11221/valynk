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
        Schema::create('institution_referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_student_id')->constrained()->cascadeOnDelete();
            $table->string('program');
            $table->date('referred_on');
            $table->string('status', 20);
            $table->string('stage', 20);
            $table->string('matched_with')->nullable();
            $table->date('matched_on')->nullable();
            $table->unsignedTinyInteger('score')->nullable();
            $table->index(['institution_student_id', 'referred_on']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institution_referrals');
    }
};
