<?php

namespace Tests\Feature;

use App\Models\DevelopmentChild;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_login_keep_the_selected_program_without_creating_a_child(): void
    {
        $program = 'academic-learning';
        $access = route('development.family.access', $program);
        $credentials = ['email' => 'parent@example.test', 'password' => 'long-secure-pass'];
        $this->get($access)->assertOk()->assertSee('Create your account');
        $this->post(route('development.family.store', $program), $credentials + [
            'first_name' => 'Alex', 'last_name' => 'Parent', 'phone' => '+254700000000', 'location' => 'Kenya',
            'password_confirmation' => $credentials['password'], 'terms' => 1, 'account_type' => 'Provider',
        ])->assertRedirect($login = route('development.family.access', [$program, 'step' => 'login']));
        $this->assertGuest();
        $this->assertSame('Family', User::sole()->account_type);
        $this->assertDatabaseCount('development_children', 0);
        $this->get($login)->assertOk()->assertSee('Sign in to your account');
        $this->post(route('login.authenticate'), $credentials)->assertRedirect($access);
        $this->get($access)->assertRedirect($overview = route('development.workspace', ['overview', 'solution' => $program]));
        $this->get($overview)->assertOk()->assertSee(route('development.workspace', ['children', 'add' => 1, 'solution' => $program]));
    }

    public function test_unknown_programs_and_incomplete_registration_cannot_create_accounts(): void
    {
        $this->get(route('development.family.access', 'unknown'))->assertNotFound();
        $this->post(route('development.family.store', 'unknown'))->assertNotFound();
        $this->post(route('development.family.store', 'academic-learning'))->assertSessionHasErrors(['email', 'terms', 'password']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_encrypted_learning_profile_and_curriculum_are_scoped_to_the_parent(): void
    {
        $parent = User::factory()->create(['account_type' => 'Family']);
        $profile = [
            'name' => 'Avery', 'birth_date' => today()->subYears(10)->toDateString(), 'country' => 'Kenya',
            'education' => 'In formal education', 'relationship' => 'Parent', 'language' => 'Kiswahili',
            'curriculum' => 'Kenyan Competency-Based Education', 'grade' => 'Grade 5', 'guardian' => 1,
            'solution' => 'performance-confidence',
        ];
        $store = route('development.workspace.children.store');
        $this->actingAs($parent)->get(route('development.workspace', ['children', 'add' => 1]))->assertOk()->assertSee('Preferred language');
        $this->post($store, ['grade' => 'Year 5', 'guardian' => 0] + $profile)->assertSessionHasErrors(['grade', 'guardian']);
        $this->post($store, $profile)->assertSessionHasNoErrors()->assertRedirect();
        $child = DevelopmentChild::sole();
        $this->assertSame(10, $child->age);
        $this->assertSame($parent->id, $child->user_id);
        $this->assertStringNotContainsString('Kiswahili', $child->getRawOriginal('learning_profile'));
        $this->assertArrayNotHasKey('learning_profile', $child->toArray());
        $this->get(route('development.workspace', 'children'))->assertOk()->assertSee('Kiswahili');
        $this->get(route('development.journey', $child))->assertRedirect(route('development.sections', [$child, 1]));
        unset($profile['solution']);
        $update = route('development.workspace.profile', $child);
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))->patch($update, $profile)->assertNotFound();
        $this->actingAs($parent)->patch($update, ['language' => 'English'] + $profile)->assertRedirect();
        $this->assertSame('English', $child->fresh()->learning_profile['language']);
    }
}
