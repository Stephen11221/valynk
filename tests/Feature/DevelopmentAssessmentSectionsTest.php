<?php

namespace Tests\Feature;

use App\Models\DevelopmentAssessment;
use App\Models\DevelopmentChild;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DevelopmentAssessmentSectionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_parent_can_continue_from_account_access_through_report_and_programme_enquiry(): void
    {
        $this->get(route('home'))
            ->assertSee('class="home-support-action" href="'.route('development.landing').'"', false)
            ->assertSee('class="home-support-action" href="'.route('parent-support').'"', false);
        $this->get(route('development.landing'))
            ->assertSee('development journey.')
            ->assertSee('class="home-support-action" href="'.route('development.family.access', 'performance-confidence').'"', false)
            ->assertSee(route('development.landing').'#solutions');
        $this->get(route('development.access'))->assertSee(route('development.login'))->assertSee(route('development.register', ['flow' => 'development']));
        $this->get(route('development.register', ['flow' => 'development']))->assertSee('Create Your VALYNK Account');
        $this->post(route('development.register.store'), [
            'flow' => 'development', 'solution' => 'performance-confidence',
            'name' => 'Parent Learner', 'email' => 'parent@example.test', 'phone' => '0700000000',
            'password' => 'a-strong-password', 'password_confirmation' => 'a-strong-password', 'terms' => 1,
            'child_name' => 'Test Learner', 'age' => 14, 'grade' => 'Grade 9', 'pwd_status' => 'no',
        ])->assertRedirect(route('development.home'));

        $child = DevelopmentChild::query()->sole();
        $assessment = $child->assessments()->sole();
        $this->get(route('development.home'))->assertSee(route('development.journey', $child));
        $this->get(route('development.journey', $child))->assertRedirect(route('development.sections', [$child, 1]));
        $this->get(route('development.sections', [$child, 1]))->assertSee('0 of 12 questions answered');

        foreach ($this->responses() as $section => $responses) {
            $this->post(route('development.sections.save', [$child, $section]), ['responses' => $responses, 'action' => 'continue'])
                ->assertRedirect(route('development.sections', [$child, $section + 1]));
        }

        $this->get(route('development.sections', [$child, 4]))->assertSee('12 of 12 questions answered')->assertSee('Parental consent');
        $this->get(route('development.report', $assessment))->assertNotFound();
        $this->post(route('development.sections.save', [$child, 4]), [
            'action' => 'continue', 'priorities' => ['focus'], 'guardian' => 1, 'consent' => 1, 'sharing' => 1,
        ])->assertRedirect(route('development.report', $assessment));

        $this->assertSame(['focus'], $assessment->fresh()->answers['development_priorities']);
        $this->get(route('development.report', $assessment))->assertSee('Complimentary Summary')->assertSee('3.7 / 5')
            ->assertSee(route('development.report.plan', $assessment))->assertSee(route('development.matches', $assessment));
        $this->get(route('development.report.plan', $assessment))->assertSee('Focus and concentration')->assertSee('Suggested 12-week plan');
        $this->get(route('development.report.download', [$assessment, 'report']))->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertSee('Complimentary Summary');
        $this->get(route('development.report.download', [$assessment, 'plan']))->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertSee('Focus and concentration');

        $this->get(route('development.plans', ['assessment' => $assessment->getKey()]))->assertSee('Group Impact Access')->assertSee('Family Duo');
        $this->get(route('development.checkout', ['assessment' => $assessment->getKey(), 'plan' => 'family-duo', 'method' => 'M-PESA']))
            ->assertSee('Payment preview')->assertSee('KSh 350')->assertSee('You selected M-PESA');

        $this->get(route('development.matches', $assessment))->assertSee(route('development.programme', [$assessment, 'pap']));
        $this->get(route('development.programme', [$assessment, 'pap']))->assertSee(route('development.enquiry', [$assessment, 'selection', 'programme' => 'pap']));
        $this->post(route('development.enquiry.save', [$assessment, 'selection']), ['programme' => 'pap'])->assertRedirect(route('development.enquiry', [$assessment, 'programme']));
        $this->post(route('development.enquiry.save', [$assessment, 'participant']), ['participant_confirmed' => 1, 'contact_phone' => '0700000000'])->assertRedirect(route('development.enquiry', [$assessment, 'intake']));
        $this->post(route('development.enquiry.save', [$assessment, 'intake']), ['intake' => 'alternative', 'payment_option' => 'commitment', 'payment_method' => 'M-PESA'])->assertRedirect(route('development.enquiry', [$assessment, 'review']));
        $this->post(route('development.enquiry.save', [$assessment, 'review']), ['enquiry_consent' => 1])->assertRedirect(route('development.enquiry', [$assessment, 'confirmation']));
        $this->get(route('development.enquiry', [$assessment, 'confirmation']))->assertSee('Programme Enquiry Saved!');
        $this->get(route('development.home'))->assertSee('Programme enquiry saved');
        $this->get(route('account.section', 'reports'))->assertSee(route('development.report.plan', $assessment));
        $this->get(route('development.home', ['view' => 'programmes']))->assertSee(route('development.enquiry', [$assessment, 'confirmation']));
    }

    public function test_signed_in_users_keep_their_homepage_support_links(): void
    {
        $response = $this->actingAs(User::factory()->create())->get(route('home'));

        $response->assertSee('class="home-support-action" href="'.route('development.landing').'"', false)
            ->assertSee('class="home-support-action" href="'.route('parent-support').'"', false)
            ->assertDontSee(route('development.register', ['flow' => 'development']));
        $this->get(route('development.landing'))
            ->assertSee('class="home-support-action" href="'.route('development.home').'"', false)
            ->assertDontSee(route('development.register', ['flow' => 'development']));
    }

    public function test_drafts_restore_answers_and_cannot_skip_required_sections_or_use_the_legacy_submission(): void
    {
        $assessment = $this->createAssessment();
        $child = $assessment->child;

        $this->get(route('development.sections', [$child, 4]))->assertRedirect(route('development.sections', [$child, 1]));
        $this->post(route('development.sections.save', [$child, 4]), ['action' => 'continue'])->assertUnprocessable();
        $this->post(route('development.assessment.save', [$child, 1]), [])->assertUnprocessable();
        $this->post(route('development.sections.save', [$child, 1]), ['action' => 'save', 'responses' => ['growth' => 'often']])->assertRedirect(route('development.home'));
        $this->post(route('development.sections.save', [$child, 1]), ['action' => 'continue', 'responses' => ['growth' => 'invented', 'focus' => 'always']])
            ->assertSessionHasErrors(['responses', 'responses.growth', 'responses.resilience']);
        $this->assertSame(['growth' => 'often'], $assessment->fresh()->answers['development_sections']);
        $this->assertSame(1, $assessment->fresh()->step);
    }

    public function test_editing_a_completed_section_returns_to_review_and_requires_consent_again(): void
    {
        $assessment = $this->createAssessment([
            'development_sections' => array_merge(...array_values($this->responses())),
            'development_priorities' => ['focus'],
        ]);
        $assessment->update(['step' => 5, 'consented_at' => now()]);
        $child = $assessment->child;

        $this->post(route('development.sections.save', [$child, 1]), [
            'action' => 'continue', 'return_to_review' => 1, 'responses' => array_replace($this->responses()[1], ['growth' => 'sometimes']),
        ])->assertRedirect(route('development.sections', [$child, 4]));
        $this->get(route('development.report', $assessment))->assertNotFound();
        $this->post(route('development.sections.save', [$child, 4]), ['action' => 'continue', 'priorities' => ['focus', 'confidence', 'routines', 'resilience']])
            ->assertSessionHasErrors(['priorities', 'guardian', 'consent', 'sharing']);
        $this->assertNull($assessment->fresh()->consented_at);
        $this->assertSame(['focus'], $assessment->fresh()->answers['development_priorities']);
    }

    public function test_other_parents_cannot_read_or_change_the_childs_assessment_and_exports(): void
    {
        $assessment = $this->createAssessment();
        $assessment->update(['consented_at' => now()]);

        $this->actingAs(User::factory()->create(['account_type' => 'Family']));
        $this->get(route('development.sections', [$assessment->child, 1]))->assertNotFound();
        $this->post(route('development.sections.save', [$assessment->child, 1]), ['action' => 'save'])->assertNotFound();
        $this->get(route('development.report.plan', $assessment))->assertNotFound();
        $this->get(route('development.report.download', [$assessment, 'plan']))->assertNotFound();
        $this->get(route('development.checkout', ['assessment' => $assessment->getKey(), 'plan' => 'child-access', 'method' => 'Card']))->assertNotFound();
    }

    /** @return array<int, array<string, string>> */
    private function responses(): array
    {
        return [
            1 => ['growth' => 'always', 'resilience' => 'often', 'confidence' => 'rarely', 'outlook' => 'unobserved'],
            2 => ['initiative' => 'often', 'distractions' => 'rarely', 'self_regulation' => 'sometimes', 'responsibility' => 'often'],
            3 => ['focus' => 'rarely', 'routines' => 'sometimes', 'strategies' => 'often', 'performance' => 'always'],
        ];
    }

    private function createAssessment(array $answers = ['development_sections' => []]): DevelopmentAssessment
    {
        $parent = User::factory()->create(['account_type' => 'Family']);
        $this->actingAs($parent);
        $child = DevelopmentChild::create(['user_id' => $parent->id, 'name' => 'Test Learner', 'age' => 14, 'grade' => 'Grade 9']);

        return $child->assessments()->create(['answers' => $answers, 'step' => 1]);
    }
}
