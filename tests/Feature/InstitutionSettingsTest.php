<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InstitutionSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_can_search_and_save_organization_and_theme_settings(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution', 'name' => 'Example Academy']);
        $index = route('account.institution.settings.index');
        $organization = route('account.institution.settings.index', ['tab' => 'organization']);

        $this->actingAs($institution)->get($index)
            ->assertOk()->assertSee('Profile Information')->assertSee('Session Management')->assertSee('No subscription on record.');
        $this->get(route('account.institution.settings.index', ['q' => 'device']))
            ->assertOk()->assertSee(route('account.institution.settings.index', ['tab' => 'security']).'#sessions');
        $this->from($organization)->put(route('account.institution.settings.organization'), [
            'type' => 'Private School', 'registration_number' => 'EX-2026-001', 'address' => 'Nairobi, Kenya',
            'contact_email' => 'office@example.test', 'website' => 'https://example.test', 'name' => 'Forged name',
        ])->assertSessionHasNoErrors()->assertRedirect($organization);
        $this->assertSame('Example Academy', $institution->refresh()->name);
        $this->get($index)->assertOk()->assertSee('EX-2026-001')->assertSee('office@example.test');
        $this->from($organization)->put(route('account.institution.settings.organization'), ['website' => 'javascript:alert(1)'])
            ->assertSessionHasErrorsIn('organization', ['website']);
        $this->assertSame('https://example.test', $institution->refresh()->institution_organization['website']);

        $this->from($index)->put(route('account.institution.settings.appearance'), ['theme' => 'dark'])
            ->assertSessionHasNoErrors()->assertRedirect($index);
        $this->get(route('account.institution.documents.index'))->assertOk()->assertSee('data-institution-theme="dark"', false);
        $this->from($index)->put(route('account.institution.settings.appearance'), ['theme' => 'unknown'])
            ->assertSessionHasErrorsIn('appearance', ['theme']);
        $this->assertSame('dark', $institution->refresh()->institution_theme);
    }

    public function test_password_update_checks_the_current_password_and_confirmation(): void
    {
        $institution = User::factory()->create(['account_type' => 'Institution', 'password' => 'old-secure-password']);
        $index = route('account.institution.settings.index');
        $endpoint = route('account.institution.settings.password');
        $this->actingAs($institution)->from($index)->put($endpoint, [
            'current_password' => 'invalid-password', 'password' => 'revised-secure-password', 'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrorsIn('changePassword', ['current_password', 'password']);
        $this->assertTrue(Hash::check('old-secure-password', $institution->refresh()->password));

        $this->put($endpoint, [
            'current_password' => 'old-secure-password', 'password' => 'revised-secure-password',
            'password_confirmation' => 'revised-secure-password',
        ])->assertSessionHasNoErrors()->assertRedirect($index);
        $this->assertTrue(Hash::check('revised-secure-password', $institution->refresh()->password));
    }

    public function test_session_actions_are_scoped_and_leave_the_current_session_intact(): void
    {
        config(['session.driver' => 'database']);
        $institution = User::factory()->create(['account_type' => 'Institution', 'password' => 'old-secure-password', 'remember_token' => 'original-token']);
        $other = User::factory()->create(['account_type' => 'Institution']);
        $androidId = str_repeat('A', 40);
        $windowsId = str_repeat('W', 40);
        $foreignId = str_repeat('F', 40);
        $currentId = str_repeat('C', 40);
        $this->insertSession($institution, $androidId, 'Android Chrome');
        $this->insertSession($institution, $windowsId, 'Windows Firefox');
        $this->insertSession($other, $foreignId, 'iPhone Safari');
        $this->insertSession($institution, $currentId, 'Linux Chrome', ['preserved_marker' => 'still signed in']);

        $index = route('account.institution.settings.index', ['tab' => 'security']);
        $this->actingAs($institution)->withCookie(config('session.cookie'), $currentId);
        $this->get($index)->assertOk()->assertSee('Android · Chrome')->assertSee('Windows · Firefox')->assertSee('192.168.×.×')
            ->assertDontSee('192.168.1.22')->assertDontSee($androidId)->assertDontSee('iPhone · Safari');
        $foreignHandle = $this->handle($foreignId);
        $this->delete(route('account.institution.settings.sessions.revoke', $foreignHandle), ['current_password' => 'old-secure-password'])->assertNotFound();
        $this->from($index)->delete(route('account.institution.settings.sessions.revoke', $this->handle($androidId)), ['current_password' => 'wrong'])
            ->assertSessionHasErrorsIn('sessions', ['current_password']);
        $this->assertDatabaseHas('sessions', ['id' => $androidId]);
        $this->delete(route('account.institution.settings.sessions.revoke', $this->handle($androidId)), ['current_password' => 'old-secure-password'])
            ->assertRedirect($index);
        $this->assertDatabaseMissing('sessions', ['id' => $androidId]);
        $this->assertDatabaseHas('sessions', ['id' => $windowsId]);
        $this->assertNotSame('original-token', $institution->refresh()->getRememberToken());

        $this->delete(route('account.institution.settings.sessions.others'), ['current_password' => 'old-secure-password'])
            ->assertRedirect($index)->assertSessionHas('preserved_marker', 'still signed in');
        $this->assertDatabaseMissing('sessions', ['id' => $windowsId]);
        $this->assertDatabaseHas('sessions', ['id' => $foreignId]);
        $this->assertDatabaseHas('sessions', ['id' => $currentId, 'user_id' => $institution->id]);
    }

    public function test_other_account_types_cannot_open_or_modify_institution_settings(): void
    {
        $index = route('account.institution.settings.index');
        $this->get($index)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Provider']))->get($index)->assertForbidden();
        $this->put(route('account.institution.settings.appearance'), ['theme' => 'dark'])->assertForbidden();
        $this->delete(route('account.institution.settings.sessions.others'))->assertForbidden();
    }

    /** @param array<string, string> $payload */
    private function insertSession(User $user, string $id, string $agent, array $payload = []): void
    {
        DB::table('sessions')->insert([
            'id' => $id, 'user_id' => $user->id, 'user_agent' => $agent, 'ip_address' => '192.168.1.22',
            'last_activity' => now()->timestamp, 'payload' => base64_encode(json_encode($payload, JSON_THROW_ON_ERROR)),
        ]);
    }

    private function handle(string $id): string
    {
        return hash_hmac('sha256', 'institution-session:'.$id, (string) config('app.key'));
    }
}
