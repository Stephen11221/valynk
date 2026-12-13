<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name', 180);
            $table->string('county', 100);
            $table->string('level', 30);
            $table->string('contact_role', 100);
            $table->timestamps();
        });

        Schema::create('school_programme_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('school_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->uuid('submission_key')->nullable();
            $table->string('pathway', 30);
            $table->string('title', 180);
            $table->text('details');
            $table->unsignedInteger('group_size')->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('status', 20)->default('submitted');
            $table->text('response')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['school_profile_id', 'pathway', 'id'], 'school_requests_pathway_index');
            $table->unique(['school_profile_id', 'submission_key'], 'school_requests_submission_unique');
            $table->index(['status', 'id'], 'school_requests_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_programme_requests');
        Schema::dropIfExists('school_profiles');
    }
};
