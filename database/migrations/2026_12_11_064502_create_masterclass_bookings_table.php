<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masterclass_bookings', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('plan');
            $table->string('session_key');
            $table->unsignedInteger('amount');
            $table->unsignedInteger('standard_amount');
            $table->unsignedInteger('credits');
            $table->string('status')->index()->default('draft');
            $table->text('details');
            $table->string('payment_method')->nullable();
            $table->string('payment_reference', 80)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('access_code', 32)->nullable()->unique();
            $table->unique(['payment_method', 'payment_reference']);
            $table->timestamps();
        });

        Schema::create('masterclass_beneficiaries', function (Blueprint $table): void {
            $table->foreignUuid('booking_id')->constrained('masterclass_bookings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['booking_id', 'user_id']);
            $table->timestamp('created_at');
        });

        Schema::create('masterclass_accesses', function (Blueprint $table): void {
            $table->foreignUuid('booking_id')->constrained('masterclass_bookings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('session_key');
            $table->primary(['booking_id', 'user_id', 'session_key']);
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masterclass_accesses');
        Schema::dropIfExists('masterclass_beneficiaries');
        Schema::dropIfExists('masterclass_bookings');
    }
};
