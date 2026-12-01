<?php

namespace Tests\Feature;

use App\Models\DevelopmentChild;
use App\Models\DevelopmentConnection;
use App\Models\ProviderDocument;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ProviderPortalTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['verification', 'Application & Verification'])]
    #[TestWith(['profile', 'Profile & Services'])]
    #[TestWith(['matches', 'Matches Dashboard'])]
    #[TestWith(['engagements', 'Active Engagements'])]
    #[TestWith(['appointments', 'Appointments'])]
    #[TestWith(['messages', 'VALYNK Support'])]
    #[TestWith(['earnings', 'Earnings & Invoices'])]
    #[TestWith(['documents', 'Documents & Compliance'])]
    #[TestWith(['notifications', 'Notifications'])]
    #[TestWith(['settings', 'Settings & Security'])]
    #[TestWith(['reports', 'Reports & Impact'])]
    public function test_a_provider_can_open_each_portal_section(string $section, string $heading): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider']);

        $this->actingAs($provider)->get(route('account.provider.section', $section))->assertOk()->assertSee($heading);
    }

    public function test_a_family_cannot_open_provider_sections_or_submit_documents(): void
    {
        $family = User::factory()->create(['account_type' => 'Family']);

        $this->actingAs($family)->get(route('account.provider.section', 'documents'))->assertForbidden();
        $this->post(route('account.provider.documents.store'))->assertForbidden();
    }

    public function test_verification_displays_the_saved_review_status(): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $provider->providerProfile()->create(['service' => 'Tutoring', 'category' => 'Education', 'status' => 'Approved', 'verification' => 'Verified']);

        $this->actingAs($provider)->get(route('account.provider.section', 'verification'))
            ->assertOk()->assertSee('You are an approved and verified provider')->assertSee('Education');
    }

    public function test_match_evidence_and_download_are_private_to_the_provider(): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $otherProvider = User::factory()->create(['account_type' => 'Provider']);
        $match = $this->createConnection($provider);

        $this->actingAs($provider)->get(route('account.provider.evidence', $match))->assertOk()
            ->assertSee('Request #'.$match->id)->assertSee('Tutoring')
            ->assertDontSee('Private Learner')->assertDontSee('Private Family');
        $download = $this->get(route('account.provider.evidence.download', $match))
            ->assertDownload('VALYNK-match-'.$match->id.'.pdf')->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('A compatibility score was not recorded', $download->getContent());
        $this->assertStringNotContainsString('Private Learner', $download->getContent());

        $this->actingAs($otherProvider)->get(route('account.provider.evidence', $match))->assertNotFound();
        $this->get(route('account.provider.evidence.download', $match))->assertNotFound();
    }

    public function test_match_status_filter_applies_to_the_provider_requests(): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $requested = $this->createConnection($provider);
        $completed = $this->createConnection($provider, 'Completed');

        $this->actingAs($provider)->get(route('account.provider.section', ['section' => 'matches', 'status' => 'Completed']))
            ->assertOk()
            ->assertSee(route('account.provider.evidence', $completed))
            ->assertDontSee(route('account.provider.evidence', $requested));
    }

    public function test_activity_combines_match_requests_and_support_replies(): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $support = User::factory()->create();
        $support->forceFill(['is_admin' => true])->save();
        $match = $this->createConnection($provider);
        SupportMessage::factory()->create(['user_id' => $provider->id, 'sender_id' => $support->id, 'body' => 'Private support content']);

        $this->actingAs($provider)->get(route('account.provider.section', 'notifications'))
            ->assertSee('Match request #'.$match->id.' received')
            ->assertSee('VALYNK support replied')
            ->assertDontSee('Private support content');
    }

    public function test_provider_documents_are_uploaded_privately_and_scoped_to_their_owner(): void
    {
        Storage::fake('local');
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $otherProvider = User::factory()->create(['account_type' => 'Provider']);

        $this->actingAs($provider)->post(route('account.provider.documents.store'), [
            'type' => 'qualification',
            'document' => UploadedFile::fake()->create('Certificate.pdf', 20, 'application/pdf'),
        ])->assertRedirect(route('account.provider.section', 'documents'));

        $document = ProviderDocument::query()->sole();
        $this->assertSame($provider->id, $document->user_id);
        Storage::disk('local')->assertExists($document->path);
        $this->get(route('account.provider.section', 'documents'))->assertSee('Certificate.pdf');
        $this->get(route('account.provider.documents.download', $document))->assertDownload();
        $this->actingAs($otherProvider)->get(route('account.provider.section', 'documents'))->assertDontSee('Certificate.pdf');
        $this->get(route('account.provider.documents.download', $document))->assertNotFound();
    }

    public function test_a_provider_cannot_upload_an_unsupported_document(): void
    {
        Storage::fake('local');
        $provider = User::factory()->create(['account_type' => 'Provider']);

        $this->actingAs($provider)->post(route('account.provider.documents.store'), [
            'type' => 'invalid',
            'document' => UploadedFile::fake()->create('script.html', 2, 'text/html'),
        ])->assertSessionHasErrors(['type', 'document']);
        $this->assertDatabaseCount('provider_documents', 0);
    }

    private function createConnection(User $provider, string $status = 'Requested'): DevelopmentConnection
    {
        $profile = $provider->providerProfile()->first() ?? $provider->providerProfile()->create(['service' => 'Tutoring', 'category' => 'Education']);
        $family = User::factory()->create(['account_type' => 'Family', 'name' => 'Private Family']);
        $child = DevelopmentChild::query()->create(['user_id' => $family->id, 'name' => 'Private Learner', 'age' => 10, 'grade' => 'Grade 5']);

        return DevelopmentConnection::query()->create([
            'user_id' => $family->id,
            'provider_profile_id' => $profile->id,
            'development_child_id' => $child->id,
            'status' => $status,
        ]);
    }
}
