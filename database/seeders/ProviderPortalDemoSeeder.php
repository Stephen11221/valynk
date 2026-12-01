<?php

namespace Database\Seeders;

use App\Models\DevelopmentChild;
use App\Models\DevelopmentConnection;
use App\Models\InstitutionConversation;
use App\Models\ProviderApplication;
use App\Models\ProviderDocument;
use App\Models\ProviderInvoice;
use App\Models\ProviderOpportunity;
use App\Models\ProviderPayment;
use App\Models\ProviderProfile;
use App\Models\User;
use App\Notifications\ProviderActivity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProviderPortalDemoSeeder extends Seeder
{
    public const EMAIL = 'nairobi-tutor@valynk.example.test';

    public const PASSWORD = 'ValynkDemo2026!';

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $provider = User::query()->firstOrCreate(['email' => self::EMAIL], [
            'name' => 'Amani Kiptoo', 'phone' => '+254 700 000 142', 'location' => 'Nairobi',
            'password' => self::PASSWORD, 'account_type' => 'Provider',
        ]);
        $profile = $provider->providerProfile()->firstOrCreate([], [
            'service' => 'Math and study skills tutoring', 'category' => 'Education',
            'status' => 'Approved', 'verification' => 'Verified',
            'verification_steps' => collect(array_keys(ProviderProfile::VERIFICATION_STEPS))->mapWithKeys(
                fn (string $step, int $index): array => [$step => now()->subDays(23 - $index * 3)->toIso8601String()],
            )->all(),
            'business' => [
                'name' => 'Nairobi Learning Studio',
                'description' => 'A fictional Nairobi tutoring practice supporting primary and secondary learners with maths, science and independent study.',
                'experience' => 'Tutors work with learners ages 9–17 in small groups and individual sessions.',
                'delivery_mode' => 'Hybrid', 'locations' => 'Westlands and online',
                'team' => 'Amani Kiptoo leads the tutoring team.',
                'payout_last4' => '0142', 'login_alerts' => true,
            ],
            'services' => ['price_cents' => 150000, 'offerings' => [['title' => 'Science revision', 'price_cents' => 180000]]],
        ]);
        $client = User::query()->firstOrCreate(['email' => 'demo-family@valynk.example.test'], [
            'name' => 'Miriam Kibet', 'location' => 'Nairobi', 'password' => self::PASSWORD, 'account_type' => 'Family',
        ]);

        foreach (['identity', 'qualification', 'certificate', 'insurance'] as $type) {
            $path = 'provider-documents/'.$provider->id.'/demo-'.$type.'.pdf';
            $source = public_path('development-assets/sample-report.pdf');
            if (! Storage::disk('local')->exists($path)) {
                Storage::disk('local')->put($path, file_get_contents($source));
            }
            ProviderDocument::query()->firstOrCreate(['user_id' => $provider->id, 'path' => $path], [
                'type' => $type, 'name' => 'Fictional demo '.$type.'.pdf', 'review_status' => 'Approved', 'reviewed_at' => now()->subDays(10),
                'expires_on' => $type === 'insurance' ? today('Africa/Nairobi')->addMonths(5)->toDateString() : null,
            ]);
        }

        $connections = [];
        foreach (['Requested' => 'Kito', 'Active' => 'Sifa', 'Completed' => 'Nia'] as $status => $name) {
            $child = DevelopmentChild::query()->firstOrCreate(['user_id' => $client->id, 'name' => $name], [
                'age' => 12, 'grade' => 'Grade 7', 'solution' => 'academic-learning',
            ]);
            $connections[$status] = DevelopmentConnection::query()->firstOrCreate([
                'user_id' => $client->id, 'provider_profile_id' => $profile->id, 'development_child_id' => $child->id,
            ], [
                'status' => $status,
                'match_evidence' => [
                    'service' => $profile->service, 'category' => $profile->category, 'location' => 'Nairobi',
                    'score' => 3, 'maximum' => 5, 'keywords' => ['education', 'study', 'tutor'],
                    'source' => 'This fictional connection demonstrates a saved assessment suggestion.',
                    'qualification' => 'Provider was approved and verified at the point of matching.',
                    'criteria' => ['expertise' => '3 matching terms in the listed service and category'],
                    'recommendation' => 'Discuss a short mathematics support programme.',
                ],
                'engagement_scope' => $status !== 'Requested' ? 'One-to-one mathematics sessions and progress updates for the family.' : null,
                'engagement_started_at' => $status !== 'Requested' ? now()->subDays(14) : null,
                'engagement_completed_at' => $status === 'Completed' ? now()->subDays(3) : null,
                'client_rating' => $status === 'Completed' ? 5 : null,
            ]);
        }
        $upcoming = now('Africa/Nairobi')->addDays(3)->setTime(16, 0)->utc();
        $delivered = now('Africa/Nairobi')->subDays(4)->setTime(16, 0)->utc();
        foreach (['Active' => ['Algebra practice', $upcoming, 'Scheduled'], 'Completed' => ['Science revision recap', $delivered, 'Completed']] as $status => [$title, $starts, $sessionStatus]) {
            $connections[$status]->appointments()->firstOrCreate(['title' => $title], [
                'provider_profile_id' => $profile->id, 'service' => $status === 'Completed' ? 'Science revision' : $profile->service,
                'starts_at' => $starts, 'ends_at' => $starts->copy()->addHour(), 'status' => $sessionStatus,
                'delivery_mode' => 'In person', 'venue' => 'Fictional Learning Studio, Westlands',
            ]);
        }

        $thread = InstitutionConversation::query()->firstOrCreate(['institution_id' => $client->id, 'recipient_id' => $provider->id]);
        $thread->messages()->firstOrCreate(['sender_id' => $client->id, 'body' => 'Could we focus next week’s session on fractions and word problems?']);
        $provider->supportMessages()->firstOrCreate(['sender_id' => $provider->id, 'body' => 'This is a fictional demo conversation.']);

        foreach (['Grade 7 mathematics support', 'STEM revision sessions', 'After-school study skills'] as $index => $title) {
            $listing = ProviderOpportunity::query()->firstOrCreate(['title' => $title, 'organisation' => 'Mwangaza Demo Academy'], [
                'category' => 'Education', 'delivery_mode' => $index === 1 ? 'Online' : 'Hybrid',
                'location' => 'Nairobi', 'age_group' => '11–15 years', 'published_at' => now()->subDays($index + 1),
                'deadline_at' => now()->addDays(14 + $index),
                'description' => 'A fictional academy is seeking a tutor for weekly small-group sessions.',
                'requirements' => 'Experience teaching upper primary or junior secondary learners. Submit a short delivery plan.',
            ]);
            if ($index === 1) {
                ProviderApplication::query()->firstOrCreate(['provider_opportunity_id' => $listing->id, 'provider_profile_id' => $profile->id], [
                    'statement' => 'We can deliver the revision sessions online and provide a short progress summary.', 'status' => 'Shortlisted',
                ]);
            }
        }

        $paid = ProviderInvoice::query()->firstOrCreate(['provider_profile_id' => $profile->id, 'reference' => 'DEMO-NLS-001'], [
            'client' => 'Miriam Kibet', 'description' => 'Fictional four-session tuition invoice', 'amount_cents' => 600000,
            'issued_on' => today('Africa/Nairobi')->subDays(11)->toDateString(), 'due_on' => today('Africa/Nairobi')->subDays(3)->toDateString(),
            'development_connection_id' => $connections['Completed']->id,
        ]);
        ProviderInvoice::query()->firstOrCreate(['provider_profile_id' => $profile->id, 'reference' => 'DEMO-NLS-002'], [
            'client' => 'Miriam Kibet', 'description' => 'Fictional upcoming maths tuition', 'amount_cents' => 450000,
            'issued_on' => today('Africa/Nairobi')->subDays(2)->toDateString(), 'due_on' => today('Africa/Nairobi')->addDays(12)->toDateString(),
            'development_connection_id' => $connections['Active']->id,
        ]);
        ProviderPayment::query()->firstOrCreate(['reference' => 'DEMO-SETTLEMENT-001'], [
            'provider_invoice_id' => $paid->id, 'method' => 'Bank transfer', 'amount_cents' => 600000, 'received_at' => now()->subDays(4),
        ]);
        DB::table('provider_profile_views')->insertOrIgnore([
            'provider_profile_id' => $profile->id, 'viewer_id' => $client->id, 'viewed_on' => today('Africa/Nairobi')->toDateString(),
        ]);

        if (! $provider->notifications()->where('type', ProviderActivity::class)->exists()) {
            $provider->notify(new ProviderActivity('match', 'A fictional maths request is ready to review', route('account.provider.evidence', $connections['Requested'])));
            $provider->notify(new ProviderActivity('payment', 'Demo invoice payment recorded', route('account.provider.invoices.show', $paid)));
            $provider->notify(new ProviderActivity('message', 'New message from the demo family', route('account.provider.section', ['section' => 'messages', 'thread' => $thread->id])));
        }
    }
}
