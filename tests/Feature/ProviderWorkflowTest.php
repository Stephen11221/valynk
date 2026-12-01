<?php

namespace Tests\Feature;

use App\Models\DevelopmentChild;
use App\Models\DevelopmentConnection;
use App\Models\InstitutionConversation;
use App\Models\ProviderApplication;
use App\Models\ProviderAppointment;
use App\Models\ProviderDocument;
use App\Models\ProviderInvoice;
use App\Models\ProviderOpportunity;
use App\Models\User;
use App\Notifications\ProviderActivity;
use Database\Seeders\ProviderPortalDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProviderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_verification_requires_a_complete_application_and_staff_decisions(): void
    {
        Storage::fake('local');
        $provider = $this->provider(verified: false);
        $admin = User::factory()->create(['is_admin' => true]);
        $profile = $provider->providerProfile;
        $verification = route('account.provider.section', 'verification');
        $submit = route('account.provider.verification.submit');
        $review = route('admin.providers.workflows.review', $provider);

        $this->actingAs($provider)->from($verification)->post($submit)->assertSessionHasErrors('verification');
        $this->put(route('account.provider.profile.update'), [
            'tab' => 'business', 'name' => 'Nairobi Study Studio', 'description' => 'Mathematics and science tutoring',
            'phone' => '+254 711 000 000', 'is_published' => '1',
        ])->assertForbidden();
        $this->post($review, ['step' => 'approved'])->assertForbidden();

        foreach (['identity', 'qualification'] as $type) {
            $this->post(route('account.provider.documents.store'), [
                'type' => $type, 'document' => UploadedFile::fake()->create($type.'.pdf', 20, 'application/pdf'),
            ])->assertSessionHasNoErrors();
        }
        $this->post($submit)->assertSessionHasNoErrors();
        $this->assertSame('Under Review', $profile->fresh()->verification);
        $this->get(route('account.provider.overview'))->assertOk()->assertSee('VALYNK is reviewing your submission');

        $this->actingAs($admin)->post($review, ['step' => 'approved'])->assertConflict();
        $this->from(route('admin.providers.workflows.index', $provider))->post($review, ['step' => 'documents'])->assertSessionHasErrors('step');
        foreach (ProviderDocument::query()->whereBelongsTo($provider)->get() as $file) {
            $this->post(route('admin.providers.workflows.documents.review', [$provider, $file]), [
                'review_status' => 'Approved', 'review_feedback' => 'Current document checked.',
            ])->assertSessionHasNoErrors();
        }
        foreach (['documents', 'call', 'review', 'approved'] as $step) {
            $this->post($review, ['step' => $step])->assertSessionHasNoErrors()->assertRedirect();
        }
        $this->assertTrue($profile->fresh()->isVerified());
        $this->post(route('admin.providers.workflows.certificate', $provider), [
            'certificate' => UploadedFile::fake()->create('certificate.pdf', 30, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $this->actingAs($provider)->get($verification)->assertOk()->assertSee('Download certificate');
        $this->put(route('account.provider.profile.update'), [
            'tab' => 'services', 'service' => 'Mathematics tutoring', 'category' => 'Education', 'price' => '1500.50',
            'service_active' => '1', 'offerings' => [['title' => 'Science revision', 'price' => '1800']],
        ])->assertSessionHasNoErrors();
        $this->put(route('account.provider.profile.update'), [
            'tab' => 'business', 'name' => 'Nairobi Study Studio', 'description' => 'Mathematics and science tutoring',
            'phone' => '+254 711 000 000', 'is_published' => '1',
        ])->assertSessionHasNoErrors();
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))
            ->get(route('development.provider', $profile))->assertOk()->assertSee('KSh 1,500.50')->assertSee('Science revision')
            ->assertDontSee('Current document checked.');

        $identity = ProviderDocument::query()->whereBelongsTo($provider)->where('type', 'identity')->firstOrFail();
        $this->actingAs($provider)->post(route('account.provider.documents.replace', $identity), [
            'document' => UploadedFile::fake()->create('identity-new.pdf', 30, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $this->assertSame('Approved', $identity->fresh()->review_status);
        $this->assertNotNull($identity->fresh()->superseded_at);
        $this->assertDatabaseHas('provider_documents', ['supersedes_id' => $identity->id, 'type' => 'identity', 'review_status' => 'Pending']);
        Storage::disk('local')->assertExists($identity->path);
    }

    public function test_opportunity_applications_require_eligibility_and_are_idempotent_before_the_deadline(): void
    {
        $provider = $this->provider();
        $unverified = $this->provider(verified: false);
        $other = $this->provider();
        $admin = User::factory()->create(['is_admin' => true]);
        $open = ProviderOpportunity::factory()->create(['title' => 'Revision workshop']);
        $closed = ProviderOpportunity::factory()->create(['deadline_at' => now()->subHour()]);
        $ineligible = ProviderOpportunity::factory()->create(['category' => 'Healthcare']);
        $wrongLocation = ProviderOpportunity::factory()->create(['delivery_mode' => 'In person', 'location' => 'Mombasa']);
        $data = ['statement' => 'I can deliver weekly maths revision and reporting.'];

        $this->actingAs($unverified)->post(route('account.provider.opportunities.apply', $open), $data)->assertForbidden();
        $this->actingAs($provider)->get(route('account.provider.opportunities', ['q' => 'Revision']))->assertOk()->assertSee('Revision workshop');
        $this->post(route('account.provider.opportunities.apply', $open), ['statement' => 'Short'])->assertSessionHasErrors('statement');
        $this->post(route('account.provider.opportunities.apply', $ineligible), $data)->assertNotFound();
        $this->post(route('account.provider.opportunities.apply', $wrongLocation), $data)->assertNotFound();
        $this->post(route('account.provider.opportunities.apply', $closed), $data)->assertSessionHasErrors('statement');
        foreach (range(1, 2) as $attempt) {
            $this->post(route('account.provider.opportunities.apply', $open), $data)
                ->assertRedirect(route('account.provider.opportunities.show', $open));
        }
        $this->assertDatabaseCount('provider_applications', 1);
        $application = ProviderApplication::query()->sole();
        $this->actingAs($admin)->patch(route('admin.providers.workflows.applications.update', [$provider, $application]), [
            'status' => 'Shortlisted',
        ])->assertRedirect();
        $this->patch(route('admin.providers.workflows.applications.update', [$other, $application]), ['status' => 'Accepted'])->assertNotFound();
        $this->actingAs($provider)->get(route('account.provider.opportunities', ['tab' => 'applied']))->assertOk()->assertSee('Shortlisted');
        $this->actingAs($other)->get(route('account.provider.opportunities.show', $open))->assertOk()->assertDontSee($data['statement']);
    }

    public function test_matching_evidence_is_saved_from_a_consented_family_suggestion_and_downloaded_privately(): void
    {
        $provider = $this->provider();
        $profile = $provider->providerProfile;
        $other = $this->provider();
        $family = User::factory()->create(['account_type' => 'Family', 'name' => 'Private parent']);
        $child = $this->child($family);
        $assessment = $child->assessments()->create(['step' => 5, 'answers' => ['private' => 'private answers'], 'consented_at' => now()]);
        $route = route('development.provider', ['provider' => $profile, 'assessment' => $assessment->id]);

        $this->actingAs($family)->get(route('development.matches', $assessment))->assertOk()->assertSee($route);
        $this->get($route)->assertOk();
        $this->get($route)->assertOk();
        $this->post(route('development.connect', $profile), [
            'child_id' => $child->id, 'assessment' => $assessment->id, 'consent' => 1,
        ])->assertRedirect(route('development.bookings'));
        $match = DevelopmentConnection::query()->sole();
        $this->assertSame(3, $match->match_evidence['score']);
        $profile->update(['service' => 'New service name']);
        $this->actingAs($provider)->get(route('account.provider.overview'))->assertViewHas('profileViews', 1);
        $this->get(route('account.provider.evidence', $match))->assertOk()
            ->assertSee('3 of 5 relevance keywords matched')->assertSee('Math and study skills tutoring')
            ->assertDontSee('Private parent')->assertDontSee('private answers');
        $pdf = $this->get(route('account.provider.evidence.download', $match))->assertDownload('VALYNK-match-'.$match->id.'.pdf');
        $this->assertStringStartsWith('%PDF-1.4', $pdf->getContent());
        $this->assertStringContainsString('3 of 5 relevance keywords matched', $pdf->getContent());
        $this->actingAs($other)->get(route('account.provider.evidence.download', $match))->assertNotFound();
    }

    public function test_accepted_engagements_can_be_scheduled_without_provider_or_client_conflicts(): void
    {
        $provider = $this->provider();
        $other = $this->provider();
        $client = User::factory()->create(['account_type' => 'Family']);
        $connection = $this->connection($provider, $client, 'Requested');
        $second = $this->connection($other, $client, 'Active');
        $starts = now('Africa/Nairobi')->addDays(2)->setTime(15, 0);
        $ends = $starts->copy()->addHour();
        $data = [
            'development_connection_id' => $connection->id, 'title' => 'Algebra review',
            'starts_at' => $starts->format('Y-m-d\TH:i'), 'ends_at' => $ends->format('Y-m-d\TH:i'),
            'delivery_mode' => 'In person', 'venue' => 'Westlands',
        ];

        $this->actingAs($provider)->patch(route('account.provider.matches.update', $connection), ['action' => 'accept'])
            ->assertSessionHasErrors('scope');
        $this->patch(route('account.provider.matches.update', $connection), ['action' => 'accept', 'scope' => 'Four maths sessions.'])
            ->assertSessionHasNoErrors();
        $this->get(route('account.provider.engagements.show', $connection))->assertOk()->assertSee('Four maths sessions.');
        $this->post(route('account.provider.appointments.store'), array_replace($data, ['ends_at' => $data['starts_at']]))
            ->assertSessionHasErrors('ends_at');
        $this->post(route('account.provider.appointments.store'), $data)->assertRedirect(route('account.provider.section', 'appointments'));
        $this->post(route('account.provider.appointments.store'), $data)->assertSessionHasErrors('starts_at');
        $this->assertSame($starts->copy()->utc()->format('Y-m-d H:i'), ProviderAppointment::query()->sole()->starts_at->format('Y-m-d H:i'));
        $appointment = ProviderAppointment::query()->sole();
        $this->actingAs($other)->get(route('account.provider.appointments.edit', $appointment))->assertNotFound();
        $this->post(route('account.provider.appointments.store'), array_replace($data, ['development_connection_id' => $second->id]))
            ->assertSessionHasErrors('starts_at');
        $this->actingAs($provider)->patch(route('account.provider.appointments.status', $appointment), ['status' => 'Completed'])->assertSessionHasErrors('status');
        $this->patch(route('account.provider.appointments.status', $appointment), ['status' => 'Cancelled'])->assertRedirect();
        $this->actingAs($other)->post(route('account.provider.appointments.store'), array_replace($data, ['development_connection_id' => $second->id]))
            ->assertRedirect(route('account.provider.section', 'appointments'));
        $this->get(route('account.provider.section', ['section' => 'appointments', 'view' => 'week', 'date' => $starts->toDateString()]))
            ->assertOk()->assertSee('Algebra review');
    }

    public function test_engagement_inbox_persists_read_state_and_protects_private_attachments(): void
    {
        Storage::fake('local');
        $provider = $this->provider();
        $other = $this->provider();
        $client = User::factory()->create(['account_type' => 'Family']);
        $engagement = $this->connection($provider, $client, 'Active');

        $this->actingAs($provider)->post(route('account.provider.engagements.conversation', $engagement))->assertRedirect();
        $thread = InstitutionConversation::query()->sole();
        $this->actingAs($client)->post(route('account.inbox.send', $thread), [
            'body' => 'Here is an agreed revision schedule.',
            'attachment' => UploadedFile::fake()->create('Schedule.pdf', 15, 'application/pdf'),
        ])->assertRedirect();
        $message = $thread->messages()->sole();
        $this->assertNull($message->read_at);
        $this->actingAs($other)->get(route('account.provider.section', ['section' => 'messages', 'thread' => $thread->id]))->assertNotFound();
        $download = route('account.inbox.download', [$thread, $message]);
        $this->get($download)->assertNotFound();
        $this->actingAs($provider)->get(route('account.provider.section', ['section' => 'messages', 'thread' => $thread->id]))
            ->assertOk()->assertSee('Here is an agreed revision schedule.');
        $this->assertNotNull($message->fresh()->read_at);
        $this->get($download)->assertDownload('Schedule.pdf');
        $this->patch(route('account.provider.messages.archive', $thread), ['archived' => 1])->assertRedirect();
        $this->get(route('account.provider.section', ['section' => 'messages', 'tab' => 'archived']))->assertOk()->assertSee($client->name);
        $alert = $provider->notifications()->where('type', ProviderActivity::class)->sole();
        $this->actingAs($other)->patch(route('account.provider.notifications.read', $alert))->assertNotFound();
        $this->actingAs($provider)->patch(route('account.provider.notifications.read', $alert))->assertRedirect();
        $this->get(route('account.provider.overview'))->assertOk()->assertDontSee('Notifications, 1 unread');
    }

    public function test_invoices_and_reports_share_payment_records_and_prevent_duplicate_or_excess_settlements(): void
    {
        $provider = $this->provider();
        $other = $this->provider();
        $admin = User::factory()->create(['is_admin' => true]);
        $invoice = ProviderInvoice::factory()->create(['provider_profile_id' => $provider->providerProfile->id, 'amount_cents' => 100000]);
        $route = route('admin.providers.workflows.payments.store', [$provider, $invoice]);
        $payment = [
            'reference' => 'TEST-MPESA-1', 'amount' => '600.00', 'method' => 'M-Pesa',
            'received_at' => now('Africa/Nairobi')->subHour()->format('Y-m-d\TH:i'),
        ];

        $this->actingAs($provider)->post($route, $payment)->assertForbidden();
        $this->actingAs($admin)->get(route('admin.providers.workflows.index', $provider))->assertOk();
        $this->post($route, $payment)->assertSessionHasNoErrors();
        $this->post($route, $payment)->assertSessionHasNoErrors();
        $this->post($route, array_replace($payment, ['reference' => 'TEST-MPESA-2']))->assertSessionHasErrors('amount');
        $this->assertDatabaseCount('provider_payments', 1);

        $this->actingAs($provider)->get(route('account.provider.section', 'earnings'))->assertOk()
            ->assertSee('KSh 600.00')->assertSee('KSh 400.00')->assertSee('TEST-MPESA-1');
        $this->get(route('account.provider.invoices.pdf', $invoice))->assertDownload('VALYNK-invoice-'.$invoice->id.'.pdf');
        $export = $this->get(route('account.provider.reports.export'))->assertDownload('VALYNK-provider-impact.csv');
        $this->assertStringContainsString('"Payments received (KSh)",600.00', $export->streamedContent());

        $this->actingAs($other)->get(route('account.provider.invoices.show', $invoice))->assertNotFound();
        $this->get(route('account.provider.invoices.pdf', $invoice))->assertNotFound();
    }

    public function test_the_local_seed_populates_the_same_overview_and_connected_sections(): void
    {
        Storage::fake('local');
        $this->seed(ProviderPortalDemoSeeder::class);
        $this->seed(ProviderPortalDemoSeeder::class);
        $provider = User::query()->firstWhere('email', ProviderPortalDemoSeeder::EMAIL);
        $this->assertDatabaseCount('provider_invoices', 2);

        $this->actingAs($provider)->get(route('dashboard'))->assertOk()->assertSee('Nairobi Learning Studio');
        $this->get(route('account.provider.overview'))->assertOk()->assertSee('KSh 6,000.00');
        $this->get(route('account.provider.profile.preview'))->assertOk()->assertSee('Nairobi Learning Studio');
        foreach ([
            'verification' => 'Download certificate', 'profile' => 'Nairobi Learning Studio',
            'engagements' => 'Miriam Kibet', 'appointments' => 'Algebra practice', 'messages' => 'Miriam Kibet',
            'documents' => 'Fictional demo insurance.pdf', 'reports' => 'Science revision',
        ] as $section => $text) {
            $this->get(route('account.provider.section', $section))->assertOk()->assertSee($text);
        }
    }

    public function test_settings_persist_preferences_and_require_the_current_password(): void
    {
        $provider = $this->provider();
        $provider->update(['password' => 'original-password']);
        $settings = route('account.provider.section', 'settings');
        $this->actingAs($provider)->from($settings)->put(route('account.provider.settings.update'), [
            'login_alerts' => '1', 'show_gallery' => '0',
        ])->assertRedirect($settings);
        $this->assertTrue((bool) $provider->providerProfile->fresh()->business['login_alerts']);
        $this->assertFalse((bool) $provider->providerProfile->fresh()->business['show_gallery']);

        $payload = ['password' => 'updated-password', 'password_confirmation' => 'updated-password'];
        $this->put(route('account.provider.settings.password'), $payload + ['current_password' => 'incorrect'])
            ->assertSessionHasErrors('current_password');
        $this->put(route('account.provider.settings.password'), $payload + ['current_password' => 'original-password'])
            ->assertSessionHasNoErrors()->assertRedirect($settings);
        $this->assertTrue(Hash::check('updated-password', $provider->fresh()->password));
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post(route('login.authenticate'), ['email' => $provider->email, 'password' => 'updated-password'])->assertRedirect(route('dashboard'));
        $this->get(route('account.provider.section', 'notifications'))->assertOk()->assertSee('Successful sign-in to your account');
    }

    private function provider(bool $verified = true): User
    {
        $user = User::factory()->create(['account_type' => 'Provider', 'location' => 'Nairobi', 'phone' => '+254 700 000 121']);
        $user->providerProfile()->create([
            'status' => $verified ? 'Approved' : 'Pending',
            'verification' => $verified ? 'Verified' : 'Not Verified',
            'category' => 'Education', 'service' => 'Math and study skills tutoring', 'is_published' => $verified,
            'business' => ['name' => 'Study Studio', 'description' => 'Maths tutoring', 'experience' => 'Ten years of tutoring.'],
        ]);

        return $user;
    }

    private function child(User $client): DevelopmentChild
    {
        return DevelopmentChild::query()->create([
            'user_id' => $client->id, 'name' => 'Private student', 'age' => 13, 'grade' => 'Grade 7', 'solution' => 'academic-learning',
        ]);
    }

    private function connection(User $provider, User $client, string $status): DevelopmentConnection
    {
        return DevelopmentConnection::query()->create([
            'user_id' => $client->id, 'provider_profile_id' => $provider->providerProfile->id,
            'development_child_id' => $this->child($client)->id, 'status' => $status,
        ]);
    }
}
