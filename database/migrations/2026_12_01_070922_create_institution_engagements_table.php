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
        Schema::create('institution_engagements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_program_id')->constrained()->cascadeOnDelete();
            $table->date('starts_on');
            $table->date('next_session_on')->nullable();
            $table->string('status', 20);
            $table->string('health', 20)->nullable();
            $table->unsignedTinyInteger('score')->nullable();
            $table->unsignedTinyInteger('participation_rate')->nullable();
            $table->unsignedSmallInteger('sessions_completed')->nullable();
            $table->unsignedSmallInteger('sessions_planned')->nullable();
            $table->index(['institution_program_id', 'starts_on']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institution_engagements');
    }
};
