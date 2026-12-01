<?php

namespace Tests\Feature;

use App\Models\InstitutionConversation;
use App\Models\InstitutionMessage;
use App\Models\InstitutionProgram;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InstitutionInboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_can_message_a_provider_and_receive_a_private_reply_and_attachment(): void
    {
        Storage::fake('local');
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $provider = User::factory()->create(['account_type' => 'Provider', 'name' => 'Learning Centre']);
        $program = InstitutionProgram::factory()->for($institution, 'institution')->create();

        $this->actingAs($institution)->get(route('account.institution.messages.create'))->assertOk();
        $this->post(route('account.institution.messages.start'), [
            'recipient_type' => 'Provider', 'email' => $provider->email, 'body' => 'Can you confirm the schedule?',
            'institution_program_id' => $program->id,
        ])->assertSessionHasNoErrors();
        $thread = InstitutionConversation::query()->sole();
        $providerInbox = route('account.inbox.index', ['thread' => $thread->id]);
        $institutionInbox = route('account.institution.messages.index', ['thread' => $thread->id]);
        $this->assertSame($program->id, $thread->institution_program_id);

        $this->actingAs($provider)->get($providerInbox)->assertOk()->assertSee('Can you confirm the schedule?');
        $this->assertNotNull($thread->messages()->first()->read_at);
        $this->post(route('account.inbox.send', $thread), [
            'body' => 'Confirmed.', 'attachment' => UploadedFile::fake()->create('Schedule.pdf', 20, 'application/pdf'),
        ])->assertRedirect($providerInbox);
        $reply = $thread->messages()->latest('id')->firstOrFail();
        Storage::disk('local')->assertExists($reply->attachment_path);

        $this->actingAs($institution)->get(route('account.institution.messages.index', ['q' => 'confirm the schedule']))
            ->assertOk()->assertSee('Learning Centre');
        $this->actingAs($institution)->get(route('account.institution.messages.index', ['tab' => 'unread']))
            ->assertOk()->assertSee('Learning Centre')->assertViewHas('counts', fn (array $counts): bool => $counts['unread'] === 1);
        $this->get($institutionInbox)->assertOk()->assertSee('Confirmed.')->assertSee('Schedule.pdf');
        $this->assertNotNull($reply->refresh()->read_at);
        $this->get(route('account.inbox.download', [$thread, $reply]))->assertDownload('Schedule.pdf');

        $outsider = User::factory()->create(['account_type' => 'Provider']);
        $this->actingAs($outsider)->get($providerInbox)->assertNotFound();
        $this->post(route('account.inbox.send', $thread), ['body' => 'Unauthorized'])->assertNotFound();
        $this->get(route('account.inbox.download', [$thread, $reply]))->assertNotFound();
    }

    public function test_institution_can_manage_parent_threads_without_hiding_them_from_the_parent(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $parent = User::factory()->create(['account_type' => 'Family', 'name' => 'Example Parent']);
        $thread = InstitutionConversation::factory()->for($institution, 'institution')->for($parent, 'recipient')->create();
        InstitutionMessage::factory()->for($thread, 'conversation')->create(['sender_id' => $parent->id, 'body' => 'Parent reply']);

        $this->actingAs($institution)->get(route('account.institution.messages.index', ['tab' => 'parent', 'q' => 'Example']))
            ->assertOk()->assertSee('Example Parent');
        foreach (['is_important', 'is_muted', 'is_archived'] as $preference) {
            $this->patch(route('account.institution.messages.preferences', $thread), ['preference' => $preference, 'enabled' => '1'])
                ->assertSessionHasNoErrors();
            $this->assertTrue($thread->refresh()->{$preference});
        }
        $this->get(route('account.institution.messages.index'))->assertOk()->assertDontSee('Example Parent');
        $this->get(route('account.institution.messages.index', ['tab' => 'archived']))->assertOk()->assertSee('Example Parent');
        $this->actingAs($parent)->get(route('account.inbox.index', ['thread' => $thread->id]))->assertOk()->assertSee('Parent reply');
        $this->patch(route('account.institution.messages.preferences', $thread), ['preference' => 'is_archived', 'enabled' => '0'])->assertForbidden();
    }

    public function test_existing_valynk_support_messages_are_visible_and_new_messages_use_the_same_thread(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $support = User::factory()->create();
        $support->forceFill(['is_admin' => true])->save();
        $reply = SupportMessage::factory()->create(['user_id' => $institution->id, 'sender_id' => $support->id, 'body' => 'Existing support reply']);

        $this->actingAs($institution)->get(route('account.institution.messages.index', ['thread' => 'support']))
            ->assertOk()->assertSee('Existing support reply');
        $this->assertNotNull($reply->refresh()->read_at);
        $this->post(route('account.institution.messages.start'), ['recipient_type' => 'Support', 'body' => 'Please help'])
            ->assertRedirect(route('account.institution.messages.index', ['thread' => 'support']));
        $this->assertDatabaseHas('support_messages', ['user_id' => $institution->id, 'body' => 'Please help']);
    }

    public function test_inbox_permissions_and_message_validation(): void
    {
        $this->get(route('account.institution.messages.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Individual']))->get(route('account.inbox.index'))->assertForbidden();
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $this->actingAs($institution)->post(route('account.institution.messages.start'), [
            'recipient_type' => 'Provider', 'email' => $provider->email,
        ])->assertSessionHasErrors('body');
        $this->post(route('account.institution.messages.start'), [
            'recipient_type' => 'Family', 'email' => $provider->email, 'body' => 'Hello',
        ])->assertSessionHasErrors('email');
        $this->assertDatabaseCount('institution_conversations', 0);
    }
}
