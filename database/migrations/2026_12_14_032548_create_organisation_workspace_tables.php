<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organisation_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name', 180);
            $table->string('type', 40);
            $table->string('location', 120);
            $table->string('contact_email');
            $table->timestamps();
        });

        Schema::create('organisation_requests', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignId('organisation_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('module', 30);
            $table->string('title', 180);
            $table->text('description');
            $table->unsignedInteger('quantity')->nullable();
            $table->string('status', 15)->default('draft');
            $table->text('response')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('response_read_at')->nullable();
            $table->timestamps();
            $table->index(['organisation_profile_id', 'module', 'created_at'], 'org_requests_module_index');
            $table->index(['status', 'created_at'], 'org_requests_review_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organisation_requests');
        Schema::dropIfExists('organisation_profiles');
    }
};
