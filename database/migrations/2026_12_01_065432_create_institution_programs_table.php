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
        Schema::create('institution_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 180);
            $table->string('format', 100)->nullable();
            $table->string('category', 100);
            $table->string('provider', 180)->nullable();
            $table->string('stage', 20);
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->string('status', 20);
            $table->index(['user_id', 'starts_on']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institution_programs');
    }
};
