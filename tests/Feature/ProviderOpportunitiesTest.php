<?php

namespace Tests\Feature;

use App\Models\DevelopmentChild;
use App\Models\DevelopmentConnection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProviderOpportunitiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('account.provider.opportunities'))->assertRedirect(route('login'));
    }

    public function test_a_family_account_cannot_open_provider_opportunities(): void
    {
        $family = User::factory()->create(['account_type' => 'Family']);

        $this->actingAs($family)->get(route('account.provider.opportunities'))->assertForbidden();
    }

    public function test_a_provider_without_a_profile_sees_how_to_get_started(): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider']);

        $this->actingAs($provider)->get(route('account.provider.opportunities'))
            ->assertOk()
            ->assertSee('No match requests yet')
            ->assertSee('Add your service and category to set up your provider profile.')
            ->assertSee(route('account.profile.edit'));
    }

    public function test_a_provider_only_sees_requests_for_their_profile_without_family_details(): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider', 'location' => 'Nairobi']);
        $otherProvider = User::factory()->create(['account_type' => 'Provider']);
        $family = User::factory()->create(['account_type' => 'Family', 'name' => 'Private Family']);
        $child = DevelopmentChild::create(['user_id' => $family->id, 'name' => 'Private Child', 'age' => 10, 'grade' => 'Grade 5']);
        $profile = $provider->providerProfile()->create(['service' => 'Study skills coaching', 'category' => 'Education']);
        $otherProfile = $otherProvider->providerProfile()->create(['service' => 'Math tutoring', 'category' => 'Education']);

        foreach ([$profile->id => 'Requested', $otherProfile->id => 'Other Provider Status'] as $profileId => $status) {
            DevelopmentConnection::create([
                'user_id' => $family->id,
                'provider_profile_id' => $profileId,
                'development_child_id' => $child->id,
                'status' => $status,
            ]);
        }

        $this->actingAs($provider)->get(route('account.provider.opportunities'))
            ->assertOk()
            ->assertSee('Requested')
            ->assertSee('Study skills coaching')
            ->assertSee('Nairobi')
            ->assertDontSee('Other Provider Status')
            ->assertDontSee('Private Family')
            ->assertDontSee('Private Child');
    }

    public function test_the_provider_dashboard_links_to_opportunities(): void
    {
        $provider = User::factory()->create(['account_type' => 'Provider']);

        $this->actingAs($provider)->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('account.provider.opportunities'));
    }
}
