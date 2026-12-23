<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');
        $response->assertSee('footerHtml', false);
    }

    /**
     * The public login page renders its primary account controls.
     */
    public function test_the_login_page_loads(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Welcome Back!');
        $response->assertSee('Email Login');
        $response->assertSee('Secure & Protected');
        $response->assertSee(route('register'));
    }

    /**
     * An administrator with a valid password reaches the dashboard.
     */
    public function test_login_submission_redirects_to_dashboard(): void
    {
        $admin = User::factory()->create(['password' => 'secure-password']);
        $admin->forceFill(['is_admin' => true])->save();

        $response = $this->post(route('login.authenticate'), [
            'email' => $admin->email,
            'password' => 'secure-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * The public registration page renders account type and detail controls.
     */
    public function test_the_registration_page_loads(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Create Your VALYNK Account');
        $response->assertSee('Individual');
        $response->assertSee('Family');
        $response->assertSee('Provider');
        $response->assertSee('data-account-type="School"', false);
        $response->assertDontSee('data-account-type="Institution"', false);
        $response->assertSee('Partner / Other');
        $response->assertSee('Create Account');
    }

    /**
     * A valid registration creates an account and returns to login.
     */
    public function test_registration_submission_creates_account(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '712345678',
            'account_type' => 'Individual',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'location' => 'Nairobi',
            'terms' => '1',
            'is_admin' => '1',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
            'account_type' => 'Individual',
        ]);
        $this->assertInstanceOf(User::class, User::where('email', 'jane@example.com')->first());
        $this->assertFalse((bool) User::where('email', 'jane@example.com')->first()->is_admin);
    }
}
