<?php

namespace Tests\Feature;

use App\Models\DevelopmentChild;
use App\Models\DevelopmentConnection;
use App\Models\MasterclassBooking;
use App\Models\ProviderInvoice;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class FamilyWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_workspace_requires_a_personal_account_and_known_section(): void
    {
        $this->get(route('development.workspace'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['account_type' => 'Provider']))
            ->get(route('development.workspace'))->assertForbidden();
        foreach (['Family', 'Individual'] as $type) {
            $this->actingAs(User::factory()->create(['account_type' => $type]));
            $this->get(route('dashboard'))->assertOk()->assertSee(route('development.workspace'));
            $this->get(route('development.landing'))->assertOk()->assertSee(route('development.workspace'));
            $this->get(route('development.workspace'))->assertOk()->assertSee('Family development overview');
        }
        $this->get(route('development.workspace', 'invalid'))->assertNotFound();
    }

    public function test_family_pages_show_only_owned_records_and_consented_reports(): void
    {
        $parent = User::factory()->create(['account_type' => 'Family']);
        $other = User::factory()->create(['account_type' => 'Family']);
        $child = $this->child($parent, 'My learner');
        $private = $this->child($other, 'Other private learner');
        $private->assessments()->create(['answers' => [], 'consented_at' => now()]);
        $report = $child->assessments()->create(['answers' => ['development_sections' => ['growth' => 'often']], 'consented_at' => now()]);
        $draft = $child->assessments()->create(['answers' => []]);
        $connection = $this->connection($child);
        ProviderInvoice::factory()->create(['development_connection_id' => $connection->id, 'provider_profile_id' => $connection->provider_profile_id, 'reference' => 'FAMILY-INVOICE', 'amount_cents' => 123456]);
        ProviderInvoice::factory()->create(['development_connection_id' => $this->connection($private)->id, 'reference' => 'PRIVATE-INVOICE']);
        MasterclassBooking::factory()->create(['user_id' => $parent->id]);
        $this->actingAs($parent);
        foreach (['overview', 'children', 'learning-access', 'personal', 'programs', 'assessments', 'reports', 'bookings', 'participation', 'progress', 'subscription', 'payments', 'referrals', 'notifications', 'settings', 'safeguarding', 'support'] as $section) {
            $this->get(route('development.workspace', $section))->assertOk()
                ->assertDontSee('Other private learner')->assertDontSee('PRIVATE-INVOICE');
        }
        $this->get(route('development.workspace'))->assertSee('My learner');
        $this->get(route('development.workspace', 'payments'))->assertSee('FAMILY-INVOICE')
            ->assertSee('Invoiced · KSh 1,234.56')->assertSee('Outstanding · KSh 1,234.56');
        $this->get(route('development.workspace', 'reports'))->assertSee(route('development.report', $report))
            ->assertDontSee(route('development.report', $draft));
    }

    public function test_family_navigation_stays_with_the_child_and_assessment_pages(): void
    {
        $parent = User::factory()->create(['account_type' => 'Individual']);
        $child = $this->child($parent, 'Learner');
        $child->assessments()->create(['answers' => ['development_sections' => []], 'step' => 1]);
        $this->actingAs($parent);
        foreach ([
            route('development.child') => 'children',
            route('development.sections', [$child, 1]) => 'assessments',
            route('development.providers') => 'programs',
            route('development.plans') => 'subscription',
        ] as $url => $active) {
            $document = HTMLDocument::createFromString($this->get($url)->assertOk()->getContent(), LIBXML_NOERROR);
            $link = $document->querySelector('#family-sidebar a[aria-current="page"]');
            $this->assertSame(route('development.workspace', $active), $link?->getAttribute('href'), $url);
        }
    }

    public function test_profile_corrections_preserve_assessment_consent_and_respect_ownership(): void
    {
        $parent = User::factory()->create(['account_type' => 'Family']);
        $child = $this->child($parent, 'Original');
        $report = $child->assessments()->create(['answers' => ['test' => 'answer'], 'consented_at' => now()]);
        $url = route('development.workspace.child', $child);
        $data = ['name' => 'Updated', 'age' => 10, 'grade' => '5', 'school' => 'New school'];
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))->patch($url, $data)->assertNotFound();
        $this->actingAs($parent)->patch($url, ['age' => 2] + $data)->assertSessionHasErrors('age');
        $this->patch($url, $data)->assertRedirect(route('development.workspace', 'children'));
        $this->assertSame('Updated', $child->fresh()->name);
        $this->assertNotNull($report->fresh()->consented_at);
        $this->assertSame('answer', $report->fresh()->answers['test']);
    }

    public function test_only_the_family_can_rate_an_unrated_completed_engagement(): void
    {
        $user = User::factory()->create(['account_type' => 'Family']);
        $connection = $this->connection($this->child($user, 'Child'));
        $url = route('development.workspace.rate', $connection);
        $this->actingAs($user)->post($url, ['rating' => 4])->assertNotFound();
        $connection->update(['status' => 'Completed']);
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))->post($url, ['rating' => 4])->assertNotFound();
        $this->actingAs($user)->post($url, ['rating' => 6])->assertSessionHasErrors('rating');
        $this->post($url, ['rating' => 4])->assertRedirect(route('development.workspace', 'progress'));
        $this->post($url, ['rating' => 2])->assertNotFound();
        $this->assertSame(4, $connection->fresh()->client_rating);
    }

    public function test_reading_notifications_does_not_change_another_account(): void
    {
        $user = User::factory()->create(['account_type' => 'Family']);
        $other = User::factory()->create(['account_type' => 'Family']);
        foreach ([$user, $other] as $account) {
            $account->notifications()->create(['id' => (string) Str::uuid(), 'type' => 'test', 'data' => ['title' => $account->email]]);
        }
        $this->actingAs($user)->get(route('development.workspace', 'notifications'))->assertSee($user->email)->assertDontSee($other->email);
        $this->patch(route('development.workspace.read'))->assertRedirect(route('development.workspace', 'notifications'));
        $this->assertCount(0, $user->unreadNotifications);
        $this->assertCount(1, $other->unreadNotifications);
    }

    public function test_catalogue_connects_published_programs_to_the_assessment_flow(): void
    {
        $user = User::factory()->create(['account_type' => 'Family']);
        $this->actingAs($user)->get(route('development.workspace', ['programs', 'view' => 'catalogue']))
            ->assertOk()->assertSee(route('development.workspace', ['children', 'add' => 1, 'solution' => 'academic-learning']))
            ->assertSee(route('development.workspace', ['children', 'add' => 1, 'solution' => 'performance-confidence']))
            ->assertSee('data-open-dialog="program-academic-learning"', false)
            ->assertSee('<dialog id="program-academic-learning"', false)
            ->assertSee('data-close-dialog', false)
            ->assertDontSee(route('development.workspace', ['children', 'add' => 1, 'solution' => 'wellbeing']));
    }

    public function test_demo_is_public_and_separate_from_family_records(): void
    {
        $this->get(route('development.demo'))->assertOk()->assertSee('family-demo.js')->assertSee('family-demo.css');
    }

    public function test_learning_view_requires_owner_permission_and_an_active_engagement(): void
    {
        $parent = User::factory()->create(['account_type' => 'Family']);
        $record = $this->connection($this->child($parent, 'Learner'));
        $url = route('development.workspace.access', $record);
        $this->actingAs($parent)->patch($url, ['enabled' => true])->assertNotFound();
        $record->update(['status' => 'Accepted']);
        $this->get($url)->assertNotFound();
        $this->patch($url, ['enabled' => true])->assertRedirect();
        $this->get($url)->assertOk()->assertSee('Learner')->assertDontSee($parent->email);
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))->get($url)->assertNotFound();
        $this->patch($url, ['enabled' => false])->assertNotFound();
        $this->actingAs($parent)->patch($url, ['enabled' => false])->assertRedirect();
        $this->get($url)->assertNotFound();
    }

    public function test_progress_notes_and_profile_filters_are_private_to_the_family(): void
    {
        $parent = User::factory()->create(['account_type' => 'Family']);
        $child = $this->child($parent, 'Learner');
        $this->child($parent, 'Sibling');
        $record = $this->connection($child);
        $record->update(['status' => 'Active']);
        $url = route('development.workspace.notes', $record);
        $progress = route('development.workspace', ['progress', 'child' => $child->id]);
        $note = ['observation' => '<b>More confident</b>', 'next_step' => 'Practise reading'];
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))->post($url, $note)->assertNotFound();
        $this->get($progress)->assertNotFound();
        $this->actingAs($parent)->post($url)->assertSessionHasErrors('observation');
        $this->post($url, $note)->assertRedirect();
        $this->get($progress)->assertOk()->assertSee($note['observation'])->assertSee('Practise reading')->assertDontSee('<h2>Sibling</h2>', false);
        $this->assertArrayNotHasKey('family_progress_notes', $record->fresh()->toArray());
    }

    public function test_only_the_family_can_complete_and_reopen_a_participation_activity(): void
    {
        $user = User::factory()->create(['account_type' => 'Family']);
        $record = $this->connection($this->child($user, 'Learner'));
        $record->update(['status' => 'Active']);
        $this->actingAs($user)->post(route('development.workspace.notes', $record), [
            'observation' => 'Progress', 'next_step' => 'Read together',
        ])->assertRedirect();
        $activity = route('development.workspace.activity', [$record, 0]);
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))->patch($activity, ['completed' => true])->assertNotFound();
        $this->actingAs($user)->patch(route('development.workspace.activity', [$record, 1]), ['completed' => true])->assertNotFound();
        $this->patch($activity, ['completed' => true])->assertRedirect();
        $this->get(route('development.workspace', ['participation', 'tab' => 'activities']))->assertOk()->assertSee('Read together · Completed');
        $this->get(route('development.workspace', ['participation', 'tab' => 'milestones']))->assertSee('1 of 1 activities completed');
        $this->patch($activity, ['completed' => false])->assertRedirect();
        $this->assertFalse($record->fresh()->family_progress_notes[0]['completed']);
    }

    public function test_one_notification_can_be_read_without_marking_the_others(): void
    {
        $parent = User::factory()->create(['account_type' => 'Family']);
        foreach (['First update', 'Second update'] as $title) {
            $parent->notifications()->create(['id' => (string) Str::uuid(), 'type' => 'test', 'data' => compact('title')]);
        }
        $url = route('development.workspace.notification', $parent->notifications->first());
        $this->actingAs(User::factory()->create(['account_type' => 'Family']))->patch($url)->assertNotFound();
        $this->actingAs($parent)->patch($url)->assertRedirect();
        $this->assertCount(1, $parent->unreadNotifications);
        $this->get(route('development.workspace', ['notifications', 'unread' => true]))
            ->assertOk()->assertDontSee($parent->notifications->first()->data['title'])->assertSee($parent->notifications->last()->data['title']);
    }

    private function child(User $user, string $name): DevelopmentChild
    {
        return DevelopmentChild::create(['user_id' => $user->id, 'name' => $name, 'age' => 10, 'grade' => '5']);
    }

    private function connection(DevelopmentChild $child): DevelopmentConnection
    {
        $profile = User::factory()->create(['account_type' => 'Provider'])->providerProfile()->create(['service' => 'Tutoring', 'category' => 'Education']);

        return DevelopmentConnection::create(['user_id' => $child->user_id, 'development_child_id' => $child->id, 'provider_profile_id' => $profile->id]);
    }
}
