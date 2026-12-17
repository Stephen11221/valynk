<?php

namespace Tests\Feature;

use App\Models\MasterclassBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class MasterclassControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_link_through_to_each_package(): void
    {
        $this->travelTo(Carbon::parse('2026-12-11 10:00', 'Africa/Nairobi'));

        $this->get(route('home'))->assertOk()->assertSee(route('parent-support'));
        $this->get(route('parent-support'))->assertOk()->assertSee(route('masterclasses.index'));
        $this->get(route('masterclasses.index'))->assertOk()->assertSee('Upcoming Masterclasses')
            ->assertSee(route('masterclasses.packages', 'digital-parenting'));
        $this->get(route('masterclasses.packages', 'digital-parenting'))->assertOk()->assertSee('Choose Your Access Option');
        foreach (['single', 'growth', 'group'] as $plan) {
            $this->get(route('masterclasses.details', ['digital-parenting', $plan]))->assertOk();
        }
        $this->get(route('masterclasses.packages', 'unknown'))->assertNotFound();
        $this->get(route('masterclasses.details', ['digital-parenting', 'unknown']))->assertNotFound();
        $this->get(route('masterclasses.calendar', 'digital-parenting'))->assertOk()
            ->assertHeader('Content-Type', 'text/calendar; charset=UTF-8')->assertSee('DTSTART:20270107T170000Z');
    }

    public function test_admin_masterclass_support_links_open_the_admin_inbox(): void
    {
        $admin = User::factory()->create(['account_type' => 'Admin']);
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->get(route('masterclasses.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.chat.index'))
            ->assertDontSee(route('account.chat.index'));
    }

    public function test_guest_creates_a_family_booking_with_the_server_price_and_can_edit_before_review(): void
    {
        $payload = $this->personalDetails() + [
            'email' => 'parent@example.test',
            'password' => 'secure-pass123',
            'password_confirmation' => 'secure-pass123',
            'guest_email' => 'guest@example.test',
            'amount' => 1,
            'status' => 'paid',
        ];

        $response = $this->post(route('masterclasses.save', ['digital-parenting', 'growth']), $payload);
        $booking = MasterclassBooking::query()->sole();
        $response->assertRedirect(route('masterclasses.review', $booking));
        $user = User::query()->where('email', 'parent@example.test')->sole();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('secure-pass123', $user->password));
        $this->assertDatabaseHas('masterclass_bookings', ['id' => $booking->id, 'user_id' => $user->id, 'amount' => 1000, 'credits' => 6, 'status' => 'draft']);
        $this->assertArrayNotHasKey('password', $booking->details);
        $this->get(route('masterclasses.review', $booking))->assertSee('KSh 1,000')->assertSee('guest@example.test');

        $this->post(route('masterclasses.save', ['class' => 'digital-parenting', 'plan' => 'growth', 'draft' => $booking->id]),
            array_replace($this->personalDetails(), ['attendance' => 'recording']))
            ->assertRedirect(route('masterclasses.review', $booking));
        $this->assertDatabaseCount('masterclass_bookings', 1);
        $this->assertSame('recording', $booking->refresh()->details['attendance']);

        $this->post(route('masterclasses.place', $booking), ['payment_method' => 'mpesa', 'status' => 'paid'])
            ->assertRedirect(route('masterclasses.status', $booking));
        $this->get(route('masterclasses.status', $booking))->assertSee('awaiting payment verification');
        $this->get(route('masterclasses.document', [$booking, 'invoice']))->assertSee('Pro Forma Invoice');
        $this->get(route('masterclasses.document', [$booking, 'receipt']))->assertNotFound();
        $this->get(route('masterclasses.dashboard'))->assertSee('Family Growth Dashboard')->assertSee('Awaiting verification');
    }

    public function test_group_booking_totals_use_the_validated_allocation_and_can_be_saved_for_later(): void
    {
        $owner = User::factory()->create(['account_type' => 'Family']);
        $this->actingAs($owner)->post(route('masterclasses.save', ['digital-parenting', 'group']), [
            ...$this->personalDetails(),
            'organisation' => 'Example School <script>',
            'organisation_type' => 'School',
            'organisation_email' => 'school@example.test',
            'designation' => 'Head of Learning',
            'beneficiaries' => 100,
            'credits_per_beneficiary' => 6,
            'credits' => 1,
        ])->assertRedirect();

        $booking = MasterclassBooking::query()->sole();
        $this->assertDatabaseHas('masterclass_bookings', ['id' => $booking->id, 'amount' => 72000, 'standard_amount' => 120000, 'credits' => 600]);
        $this->get(route('masterclasses.review', $booking))->assertSee('KSh 72,000')->assertSee('Example School <script>')
            ->assertDontSee('Example School <script>', false);
        $this->post(route('masterclasses.place', $booking), ['payment_method' => 'bank', 'destination' => 'dashboard'])
            ->assertRedirect(route('masterclasses.dashboard', ['view' => 'organisation']));
        $this->get(route('masterclasses.dashboard', ['view' => 'organisation']))->assertSee('Organisation Dashboard')->assertSee('Pending');
        $this->assertNull($booking->refresh()->access_code);
    }

    public function test_details_and_payment_choice_are_validated(): void
    {
        $this->post(route('masterclasses.save', ['digital-parenting', 'group']), [
            'email' => 'wrong', 'beneficiaries' => 0, 'credits_per_beneficiary' => 999,
        ])->assertSessionHasErrors(['name', 'phone', 'terms', 'email', 'password', 'beneficiaries', 'credits_per_beneficiary']);
        $this->assertDatabaseCount('masterclass_bookings', 0);

        $booking = MasterclassBooking::factory()->create();
        $this->actingAs(User::query()->findOrFail($booking->user_id))
            ->post(route('masterclasses.place', $booking), ['payment_method' => 'fake'])
            ->assertSessionHasErrors('payment_method');
        $this->assertSame('mpesa', $booking->refresh()->payment_method);
    }

    public function test_private_booking_routes_and_payment_verification_reject_other_accounts(): void
    {
        $booking = MasterclassBooking::factory()->create();
        $this->get(route('masterclasses.status', $booking))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());
        $this->get(route('masterclasses.review', $booking))->assertNotFound();
        $this->get(route('masterclasses.status', $booking))->assertNotFound();
        $this->get(route('masterclasses.document', [$booking, 'invoice']))->assertNotFound();
        $this->post(route('masterclasses.place', $booking), ['payment_method' => 'bank'])->assertNotFound();
        $this->patch(route('masterclasses.guest', $booking), ['guest_email' => 'test@example.test'])->assertNotFound();
        $this->post(route('admin.masterclass-payments.verify', $booking), $this->payment())->assertForbidden();
        $this->assertDatabaseHas('masterclass_bookings', ['id' => $booking->id, 'status' => 'pending', 'payment_method' => 'mpesa']);
    }

    public function test_admin_verifies_the_exact_amount_and_receipt_is_available_only_for_the_paid_booking(): void
    {
        $owner = User::factory()->create();
        $booking = MasterclassBooking::factory()->for($owner)->create();
        $otherBooking = MasterclassBooking::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.masterclass-payments.index'))->assertSee($booking->id);
        $this->post(route('admin.masterclass-payments.verify', $booking), $this->payment(199))->assertSessionHasErrors('amount');
        $this->post(route('admin.masterclass-payments.verify', $booking), array_replace($this->payment(), ['method' => 'card']))->assertConflict();
        $this->assertSame('pending', $booking->refresh()->status);
        $this->post(route('admin.masterclass-payments.verify', $booking), $this->payment())->assertRedirect();
        $this->post(route('admin.masterclass-payments.verify', $booking), $this->payment())->assertConflict();
        $this->post(route('admin.masterclass-payments.verify', $otherBooking), $this->payment())->assertSessionHasErrors('reference');
        $this->assertSame('pending', $otherBooking->refresh()->status);

        $this->actingAs($owner)->get(route('masterclasses.status', $booking))->assertSee('Your Booking is Confirmed!');
        $this->get(route('masterclasses.document', [$booking, 'receipt']))->assertSee('Payment Receipt')->assertSee('MPESA123');
        $this->get(route('masterclasses.dashboard'))->assertSee('1</strong> available', false);
    }

    public function test_active_sponsorship_caps_claims_and_reports_actual_credit_use(): void
    {
        $this->travelTo(Carbon::parse('2027-01-07 20:00', 'Africa/Nairobi'));
        config(['masterclasses.sessions.digital-parenting.live_url' => 'https://example.test/live']);
        $owner = User::factory()->create(['account_type' => 'Institution']);
        $booking = MasterclassBooking::factory()->for($owner)->create([
            'plan' => 'group',
            'amount' => 720,
            'standard_amount' => 1200,
            'credits' => 6,
            'details' => [...$this->personalDetails(), 'organisation' => 'Example School', 'beneficiaries' => 1, 'credits_per_beneficiary' => 6],
        ]);
        $beneficiary = User::factory()->create(['name' => 'Beneficiary For Test']);
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->post(route('admin.masterclass-payments.verify', $booking), $this->payment(720))->assertRedirect();
        $booking->refresh();

        $this->actingAs($owner)->get(route('masterclasses.status', $booking))->assertSee('Payment Successful!')->assertSee($booking->access_code);
        $this->post(route('masterclasses.claim', $booking->access_code))->assertForbidden();

        $this->actingAs($beneficiary)->get(route('masterclasses.sponsorship', $booking->access_code))->assertSee('Example School');
        $this->post(route('masterclasses.claim', $booking->access_code))->assertRedirect(route('masterclasses.dashboard', ['view' => 'family']));
        $this->post(route('masterclasses.claim', $booking->access_code))->assertRedirect();
        $this->get(route('masterclasses.dashboard'))->assertSee('6</strong> available', false);
        $this->actingAs(User::factory()->create())->post(route('masterclasses.claim', $booking->access_code))->assertConflict();

        $access = route('masterclasses.access', [$booking, 'digital-parenting', 'live']);
        $this->post($access)->assertNotFound();
        $this->actingAs($beneficiary)->post($access)->assertRedirect('https://example.test/live');
        $this->post($access)->assertRedirect('https://example.test/live');
        $this->assertDatabaseCount('masterclass_accesses', 1);
        $this->get(route('masterclasses.dashboard'))->assertSee('5</strong> available', false);
        $this->actingAs($owner)->get(route('masterclasses.dashboard'))->assertSee('Beneficiary For Test')->assertSee('Credit utilisation · 17%');

        $this->travel(2)->years();
        $this->get(route('masterclasses.sponsorship', $booking->access_code))->assertNotFound();
    }

    public function test_session_access_respects_the_single_booking_and_only_offers_available_content_to_the_guest(): void
    {
        $this->travelTo(Carbon::parse('2027-01-07 20:05', 'Africa/Nairobi'));
        config(['masterclasses.sessions.digital-parenting.live_url' => 'https://example.test/live']);
        $owner = User::factory()->create();
        $guest = User::factory()->create();
        $booking = MasterclassBooking::factory()->for($owner)->create([
            'status' => 'paid',
            'paid_at' => now(),
            'expires_at' => now()->addYear(),
            'details' => [...$this->personalDetails(), 'email' => $owner->email, 'guest_email' => $guest->email],
        ]);
        $gift = URL::temporarySignedRoute('masterclasses.gift', $booking->expires_at, [
            'booking' => $booking, 'class' => 'digital-parenting', 'version' => 'initial',
        ]);

        $this->actingAs($guest)->get($gift)->assertNotFound();
        $this->actingAs($owner)->post(route('masterclasses.access', [$booking, 'academic-potential', 'live']))->assertNotFound();
        $this->post(route('masterclasses.access', [$booking, 'digital-parenting', 'recording']))->assertNotFound();
        $this->assertDatabaseCount('masterclass_accesses', 0);
        $this->post(route('masterclasses.access', [$booking, 'digital-parenting', 'live']))->assertRedirect('https://example.test/live');

        $this->actingAs($guest)->get($gift)->assertRedirect('https://example.test/live');
        $this->get(route('masterclasses.gift', [$booking, 'digital-parenting']))->assertForbidden();
        $this->actingAs($owner)->patch(route('masterclasses.guest', $booking), ['guest_email' => $guest->email])->assertRedirect();
        $this->actingAs($guest)->get($gift)->assertNotFound();
    }

    /** @return array{name: string, phone: string, attendance: string, terms: string} */
    private function personalDetails(): array
    {
        return ['name' => 'Example Parent', 'phone' => '+254712345678', 'attendance' => 'live', 'terms' => '1'];
    }

    /** @return array{method: string, reference: string, amount: int} */
    private function payment(int $amount = 200): array
    {
        return ['method' => 'mpesa', 'reference' => 'mpesa123', 'amount' => $amount];
    }
}
