<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('provider_profiles', function (Blueprint $table): void {
            $table->json('business')->nullable();
            $table->json('services')->nullable();
            $table->json('verification_steps')->nullable();
            $table->text('verification_feedback')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('service_active')->default(true);
        });

        Schema::table('provider_documents', function (Blueprint $table): void {
            $table->string('review_status')->default('Pending');
            $table->text('review_feedback')->nullable();
            $table->date('expires_on')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('superseded_at')->nullable();
            $table->foreignId('supersedes_id')->nullable()->constrained('provider_documents')->nullOnDelete();
        });

        Schema::table('development_connections', function (Blueprint $table): void {
            $table->json('match_evidence')->nullable();
            $table->text('engagement_scope')->nullable();
            $table->timestamp('engagement_started_at')->nullable();
            $table->timestamp('engagement_completed_at')->nullable();
            $table->timestamp('provider_saved_at')->nullable();
            $table->unsignedTinyInteger('client_rating')->nullable();
        });

        Schema::table('institution_conversations', function (Blueprint $table): void {
            $table->timestamp('recipient_archived_at')->nullable();
        });

        Schema::create('provider_profile_views', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('provider_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('viewer_id')->constrained('users')->cascadeOnDelete();
            $table->date('viewed_on');
            $table->unique(['provider_profile_id', 'viewed_on', 'viewer_id'], 'provider_daily_profile_view');
        });

        Schema::create('provider_opportunities', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('organisation');
            $table->string('category');
            $table->string('location')->nullable();
            $table->string('delivery_mode');
            $table->string('age_group')->nullable();
            $table->text('description');
            $table->text('requirements');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('deadline_at')->nullable();
            $table->timestamps();
            $table->index(['category', 'published_at']);
        });

        Schema::create('provider_applications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('provider_opportunity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('provider_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('development_connection_id')->nullable()->constrained()->nullOnDelete();
            $table->text('statement');
            $table->string('status')->default('Submitted');
            $table->timestamps();
            $table->unique(['provider_profile_id', 'provider_opportunity_id'], 'provider_opportunity_application');
        });

        Schema::create('provider_appointments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('provider_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('development_connection_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('service')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('delivery_mode');
            $table->string('venue');
            $table->string('status')->default('Scheduled');
            $table->timestamps();
            $table->index(['provider_profile_id', 'starts_at']);
        });

        Schema::create('provider_invoices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('provider_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('development_connection_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference');
            $table->string('client');
            $table->text('description');
            $table->unsignedBigInteger('amount_cents');
            $table->date('issued_on');
            $table->date('due_on');
            $table->timestamps();
            $table->unique(['provider_profile_id', 'reference']);
            $table->index(['provider_profile_id', 'issued_on']);
        });

        Schema::create('provider_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('provider_invoice_id')->constrained()->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->unsignedBigInteger('amount_cents');
            $table->string('method');
            $table->timestamp('received_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_payments');
        Schema::dropIfExists('provider_invoices');
        Schema::dropIfExists('provider_appointments');
        Schema::dropIfExists('provider_applications');
        Schema::dropIfExists('provider_opportunities');
        Schema::dropIfExists('provider_profile_views');

        Schema::table('institution_conversations', fn (Blueprint $table) => $table->dropColumn('recipient_archived_at'));
        Schema::table('development_connections', fn (Blueprint $table) => $table->dropColumn([
            'match_evidence', 'engagement_scope', 'engagement_started_at', 'engagement_completed_at', 'provider_saved_at', 'client_rating',
        ]));
        Schema::table('provider_documents', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('supersedes_id');
            $table->dropColumn(['review_status', 'review_feedback', 'expires_on', 'reviewed_at', 'superseded_at']);
        });
        Schema::table('provider_profiles', fn (Blueprint $table) => $table->dropColumn([
            'business', 'services', 'verification_steps', 'verification_feedback', 'is_published', 'service_active',
        ]));
    }
};
