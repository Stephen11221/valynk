<?php

namespace Tests\Feature;

use App\Models\InstitutionConversation;
use App\Models\InstitutionDocument;
use App\Models\InstitutionFolder;
use App\Models\InstitutionProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InstitutionDocumentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_can_create_a_folder_upload_filter_and_download_a_document(): void
    {
        Storage::fake('local');
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create(['name' => 'Science Club']);
        $index = route('account.institution.documents.index');

        $this->actingAs($institution)->get($index)->assertOk()->assertSee('Storage Overview');
        $this->post(route('account.institution.documents.folders.store'), ['name' => 'Progress Reports'])
            ->assertRedirect(route('account.institution.documents.folders'));
        $folder = $institution->institutionFolders()->sole();
        $this->get(route('account.institution.documents.create', ['folder' => $folder->id]))
            ->assertOk()->assertViewHas('record', fn (InstitutionDocument $record): bool => (int) $record->institution_folder_id === $folder->id);
        $this->post(route('account.institution.documents.store'), [
            'document' => UploadedFile::fake()->create('Science Progress.pdf', 20, 'application/pdf'),
            'category' => 'reports', 'institution_folder_id' => $folder->id, 'institution_program_id' => $program->id,
        ])->assertSessionHasNoErrors()->assertRedirect($index);

        $document = $institution->institutionDocuments()->sole();
        Storage::disk('local')->assertExists($document->path);
        $this->get(route('account.institution.documents.index', ['folder' => $folder->id, 'program' => $program->id, 'category' => 'reports', 'q' => 'Science']))
            ->assertOk()->assertSee('Science Progress.pdf')->assertViewHas('documents', fn ($results): bool => $results->total() === 1);
        $this->get(route('account.institution.documents.download', $document))->assertDownload('Science Progress.pdf');
        $this->assertSame(1, $document->refresh()->download_count);

        $this->put(route('account.institution.documents.update', $document), ['name' => 'May Progress', 'category' => 'assessments'])
            ->assertSessionHasNoErrors()->assertRedirect($index);
        $this->get(route('account.institution.documents.index', ['category' => 'reports']))
            ->assertOk()->assertViewHas('documents', fn ($results): bool => $results->total() === 0);
        $this->get(route('account.institution.documents.download', $document))->assertDownload('May Progress.pdf');
    }

    public function test_shared_copies_are_available_only_to_conversation_participants_and_survive_library_removal(): void
    {
        Storage::fake('local');
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $thread = InstitutionConversation::factory()->for($institution, 'institution')->for($provider, 'recipient')->create();
        $foreignThread = InstitutionConversation::factory()->create();
        $document = InstitutionDocument::factory()->for($institution, 'institution')->create(['name' => 'Program Notes.pdf']);
        Storage::disk('local')->put($document->path, 'Sample private document');

        $this->actingAs($institution)->post(route('account.institution.documents.share', $document), ['conversation' => $foreignThread->id])
            ->assertSessionHasErrors('conversation');
        $this->post(route('account.institution.documents.share', $document), ['conversation' => $thread->id])
            ->assertRedirect(route('account.institution.messages.index', ['thread' => $thread->id]));
        $message = $thread->messages()->sole();
        $this->assertNotNull($document->refresh()->shared_at);
        Storage::disk('local')->assertExists($message->attachment_path);

        $this->delete(route('account.institution.documents.destroy', $document))->assertRedirect(route('account.institution.documents.index'));
        Storage::disk('local')->assertMissing($document->path);
        $this->actingAs($provider)->get(route('account.inbox.download', [$thread, $message]))->assertDownload('Program Notes.pdf');
        $this->actingAs(User::factory()->create(['account_type' => 'Provider']))
            ->get(route('account.inbox.download', [$thread, $message]))->assertNotFound();
    }

    public function test_other_institutions_cannot_see_documents_or_link_foreign_folders(): void
    {
        Storage::fake('local');
        $foreign = InstitutionDocument::factory()->create(['name' => 'Private Report.pdf']);
        $folder = InstitutionFolder::factory()->create(['user_id' => $foreign->user_id]);
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $index = route('account.institution.documents.index');

        $this->get($index)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))->get($index)->assertForbidden();
        $this->actingAs($institution)->get($index)->assertOk()->assertDontSee('Private Report.pdf');
        $this->get(route('account.institution.documents.download', $foreign))->assertNotFound();
        $this->get(route('account.institution.documents.edit', $foreign))->assertNotFound();
        $this->delete(route('account.institution.documents.destroy', $foreign))->assertNotFound();

        $this->post(route('account.institution.documents.store'), [
            'document' => UploadedFile::fake()->create('unsupported.txt', 20, 'text/plain'),
            'category' => 'reports', 'institution_folder_id' => $folder->id,
        ])->assertSessionHasErrors(['institution_folder_id']);
        $this->post(route('account.institution.documents.store'), [
            'document' => UploadedFile::fake()->create('unsupported.txt', 20, 'text/plain'), 'category' => 'reports',
        ])->assertSessionHasErrors('document');
        $this->assertDatabaseCount('institution_documents', 1);
    }
}
