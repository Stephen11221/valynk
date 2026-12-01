<?php

namespace Tests\Feature;

use App\Models\InstitutionConversation;
use App\Models\SupportMessage;
use App\Models\User;
use App\Notifications\InstitutionActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_filters_open_and_read_states_are_persisted(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $index = route('account.institution.notifications.index');
        InstitutionActivity::record($institution, 'appointment', 'New consultation', 'A calendar appointment.', route('account.institution.appointments.index'));
        InstitutionActivity::record($institution, 'announcement', 'New term briefing', 'An institution announcement.', $index);
        $appointment = $institution->notifications()->where('data->category', 'appointment')->sole();

        $this->actingAs($institution)->get($index)->assertOk()->assertSee('New consultation')->assertSee('New term briefing')->assertSee('Notifications, 2 unread');
        $this->get(route('account.institution.notifications.index', ['tab' => 'announcement']))
            ->assertOk()->assertSee('New term briefing')->assertDontSee('New consultation');
        $this->get(route('account.institution.notifications.index', ['q' => 'calendar']))
            ->assertOk()->assertSee('New consultation')->assertDontSee('New term briefing');
        $this->patch(route('account.institution.notifications.update', $appointment), ['action' => 'important'])->assertSessionHasNoErrors();
        $this->get(route('account.institution.notifications.index', ['tab' => 'important']))
            ->assertOk()->assertSee('New consultation')->assertDontSee('New term briefing');

        $this->post(route('account.institution.notifications.open', $appointment))->assertRedirect(route('account.institution.appointments.index'));
        $this->assertFalse($appointment->refresh()->unread());
        $this->patch(route('account.institution.notifications.update', $appointment), ['action' => 'unread'])->assertSessionHasNoErrors();
        $this->assertTrue($appointment->refresh()->unread());

        $this->post(route('account.institution.notifications.read-all'))->assertRedirect($index);
        $this->assertSame(0, $institution->unreadNotifications()->count());
    }

    public function test_appointment_events_respect_saved_notification_preferences(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $settings = route('account.institution.notifications.settings');
        $this->actingAs($institution)->get($settings)->assertOk()->assertSee('In-app notifications');
        $this->put(route('account.institution.notifications.settings.update'), [
            'appointment' => '0', 'document' => '1', 'referral' => '1', 'message' => '1',
        ])->assertRedirect($settings);
        $details = ['title' => 'Calendar Review', 'starts_at' => '2025-05-01T09:00', 'status' => 'Upcoming'];
        $this->post(route('account.institution.appointments.store'), $details)->assertSessionHasNoErrors();
        $this->assertSame(0, $institution->notifications()->count());

        $this->put(route('account.institution.notifications.settings.update'), [
            'appointment' => '1', 'document' => '1', 'referral' => '1', 'message' => '1',
        ])->assertRedirect($settings);
        $this->post(route('account.institution.appointments.store'), $details)->assertSessionHasNoErrors();
        $this->get(route('account.institution.notifications.index'))->assertOk()->assertSee('New appointment scheduled');
    }

    public function test_incoming_messages_notify_only_the_institution_and_muted_threads_do_not_alert(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $provider = User::factory()->create(['account_type' => 'Provider']);
        $thread = InstitutionConversation::factory()->for($institution, 'institution')->for($provider, 'recipient')->create();

        $this->actingAs($provider)->post(route('account.inbox.send', $thread), ['body' => 'Test reply'])->assertSessionHasNoErrors();
        $this->assertSame(1, $institution->notifications()->where('data->category', 'message')->count());
        $this->assertSame(0, $provider->notifications()->count());
        $thread->update(['is_muted' => true]);
        $this->post(route('account.inbox.send', $thread), ['body' => 'Muted reply'])->assertSessionHasNoErrors();
        $this->assertSame(1, $institution->notifications()->count());

        $agent = User::factory()->create();
        $agent->forceFill(['is_admin' => true])->save();
        SupportMessage::factory()->create(['user_id' => $institution->id, 'sender_id' => $institution->id, 'body' => 'Question']);
        $this->actingAs($agent)->postJson(route('admin.chat.store', $institution), ['body' => 'Support reply'])->assertCreated();
        $this->assertSame(2, $institution->notifications()->count());
    }

    public function test_notification_ids_and_actions_are_private_to_the_institution(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution']);
        $other = User::factory()->create(['account_type' => 'Institution']);
        $index = route('account.institution.notifications.index');
        InstitutionActivity::record($other, 'system', 'Other Institution Alert', 'Private activity.', $index);
        $notification = $other->notifications()->sole();

        $this->get($index)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Provider']))->get($index)->assertForbidden();
        $this->actingAs($institution)->get($index)->assertOk()->assertDontSee('Other Institution Alert');
        $this->patch(route('account.institution.notifications.update', $notification), ['action' => 'read'])->assertNotFound();
        $this->post(route('account.institution.notifications.open', $notification))->assertNotFound();
        $this->post(route('account.institution.notifications.read-all'))->assertRedirect($index);
        $this->assertTrue($notification->refresh()->unread());
    }
}
