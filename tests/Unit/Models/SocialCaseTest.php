<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\SocialCase;
use App\Models\Citizen;
use App\Models\User;
use App\Models\ConsularPost;
use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class SocialCaseTest extends TestCase
{
    use RefreshDatabase;

    protected $socialCase;
    protected $citizen;
    protected $user;
    protected $consularPost;
    protected $department;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Créer les données de test
        $this->department = Department::factory()->create([
            'name' => 'Affaires Sociales',
            'code' => 'AS'
        ]);
        
        $this->consularPost = ConsularPost::factory()->create([
            'name' => 'Ambassade Test',
            'code' => 'AMB'
        ]);
        
        $this->user = User::factory()->create([
            'department_id' => $this->department->id,
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $this->citizen = Citizen::factory()->create();
        
        $this->socialCase = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'created_by' => $this->user->id,
            'consular_post_id' => $this->consularPost->id,
            'department_id' => $this->department->id
        ]);
    }

    /** @test */
    public function it_belongs_to_a_citizen()
    {
        $this->assertInstanceOf(Citizen::class, $this->socialCase->citizen);
        $this->assertEquals($this->citizen->id, $this->socialCase->citizen->id);
    }

    /** @test */
    public function it_belongs_to_a_creator()
    {
        $this->assertInstanceOf(User::class, $this->socialCase->createdBy);
        $this->assertEquals($this->user->id, $this->socialCase->createdBy->id);
    }

    /** @test */
    public function it_can_be_assigned_to_a_user()
    {
        $assignedUser = User::factory()->create();
        $this->socialCase->update(['assigned_to' => $assignedUser->id]);
        
        $this->assertInstanceOf(User::class, $this->socialCase->assignedTo);
        $this->assertEquals($assignedUser->id, $this->socialCase->assignedTo->id);
    }

    /** @test */
    public function it_generates_case_number_automatically()
    {
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'department_id' => $this->department->id
        ]);

        $this->assertNotNull($case->case_number);
        $this->assertStringStartsWith('SC-' . date('Y') . '-AMB-', $case->case_number);
    }

    /** @test */
    public function it_can_be_filtered_by_status()
    {
        SocialCase::factory()->create(['status' => 'draft']);
        SocialCase::factory()->create(['status' => 'submitted']);
        SocialCase::factory()->create(['status' => 'under_review']);
        SocialCase::factory()->create(['status' => 'approved']);

        $this->assertCount(1, SocialCase::byStatus('draft')->get());
        $this->assertCount(1, SocialCase::byStatus('submitted')->get());
        $this->assertCount(1, SocialCase::byStatus('under_review')->get());
        $this->assertCount(1, SocialCase::byStatus('approved')->get());
    }

    /** @test */
    public function it_can_be_filtered_by_case_type()
    {
        SocialCase::factory()->create(['case_type' => 'assistance']);
        SocialCase::factory()->create(['case_type' => 'repatriation']);
        SocialCase::factory()->create(['case_type' => 'emergency_aid']);

        $this->assertCount(1, SocialCase::byType('assistance')->get());
        $this->assertCount(1, SocialCase::byType('repatriation')->get());
        $this->assertCount(1, SocialCase::byType('emergency_aid')->get());
    }

    /** @test */
    public function it_can_be_filtered_by_priority()
    {
        SocialCase::factory()->create(['priority' => 'low']);
        SocialCase::factory()->create(['priority' => 'medium']);
        SocialCase::factory()->create(['priority' => 'high']);
        SocialCase::factory()->create(['priority' => 'urgent']);

        $this->assertCount(1, SocialCase::byPriority('low')->get());
        $this->assertCount(1, SocialCase::byPriority('medium')->get());
        $this->assertCount(1, SocialCase::byPriority('high')->get());
        $this->assertCount(1, SocialCase::byPriority('urgent')->get());
    }

    /** @test */
    public function it_can_filter_pending_cases()
    {
        SocialCase::factory()->create(['status' => 'draft']);
        SocialCase::factory()->create(['status' => 'submitted']);
        SocialCase::factory()->create(['status' => 'under_review']);
        SocialCase::factory()->create(['status' => 'completed']);
        SocialCase::factory()->create(['status' => 'cancelled']);

        $pendingCases = SocialCase::pending()->get();
        
        $this->assertCount(3, $pendingCases);
    }

    /** @test */
    public function it_can_filter_urgent_cases()
    {
        SocialCase::factory()->create(['priority' => 'urgent']);
        SocialCase::factory()->create(['priority' => 'urgent']);
        SocialCase::factory()->create(['priority' => 'high']);

        $urgentCases = SocialCase::urgent()->get();
        
        $this->assertCount(2, $urgentCases);
    }

    /** @test */
    public function it_can_filter_cases_requiring_follow_up()
    {
        SocialCase::factory()->create(['requires_follow_up' => true]);
        SocialCase::factory()->create(['requires_follow_up' => true]);
        SocialCase::factory()->create(['requires_follow_up' => false]);

        $followUpCases = SocialCase::requiresFollowUp()->get();
        
        $this->assertCount(2, $followUpCases);
    }

    /** @test */
    public function it_can_filter_overdue_cases()
    {
        SocialCase::factory()->create([
            'status' => 'under_review',
            'created_at' => now()->subDays(35) // Plus de 30 jours
        ]);
        SocialCase::factory()->create([
            'status' => 'under_review',
            'created_at' => now()->subDays(25) // Moins de 30 jours
        ]);

        $overdueCases = SocialCase::overdue()->get();
        
        $this->assertCount(1, $overdueCases);
    }

    /** @test */
    public function it_has_status_display_accessor()
    {
        $case = SocialCase::factory()->create(['status' => 'under_review']);
        
        $this->assertNotNull($case->status_display);
        $this->assertIsString($case->status_display);
    }

    /** @test */
    public function it_has_status_color_accessor()
    {
        $case = SocialCase::factory()->create(['status' => 'approved']);
        
        $this->assertNotNull($case->status_color);
        $this->assertIsString($case->status_color);
    }

    /** @test */
    public function it_has_case_type_display_accessor()
    {
        $case = SocialCase::factory()->create(['case_type' => 'repatriation']);
        
        $this->assertNotNull($case->case_type_display);
        $this->assertIsString($case->case_type_display);
    }

    /** @test */
    public function it_has_priority_display_accessor()
    {
        $case = SocialCase::factory()->create(['priority' => 'urgent']);
        
        $this->assertNotNull($case->priority_display);
        $this->assertIsString($case->priority_display);
    }

    /** @test */
    public function it_has_priority_color_accessor()
    {
        $case = SocialCase::factory()->create(['priority' => 'urgent']);
        
        $this->assertNotNull($case->priority_color);
        $this->assertIsString($case->priority_color);
    }

    /** @test */
    public function it_can_calculate_days_open()
    {
        $case = SocialCase::factory()->create([
            'created_at' => now()->subDays(10)
        ]);
        
        $this->assertEquals(10, $case->days_open);
    }

    /** @test */
    public function it_can_check_if_overdue()
    {
        $overdueCase = SocialCase::factory()->create([
            'status' => 'under_review',
            'created_at' => now()->subDays(35)
        ]);
        
        $normalCase = SocialCase::factory()->create([
            'status' => 'under_review',
            'created_at' => now()->subDays(15)
        ]);
        
        $this->assertTrue($overdueCase->is_overdue);
        $this->assertFalse($normalCase->is_overdue);
    }

    /** @test */
    public function it_can_submit_case()
    {
        $case = SocialCase::factory()->create(['status' => 'draft']);
        
        $result = $case->submit();
        
        $this->assertTrue($result);
        $this->assertEquals('submitted', $case->fresh()->status);
        $this->assertNotNull($case->fresh()->submitted_at);
    }

    /** @test */
    public function it_can_start_review()
    {
        $case = SocialCase::factory()->create(['status' => 'submitted']);
        
        $result = $case->startReview($this->user);
        
        $this->assertTrue($result);
        $this->assertEquals('under_review', $case->fresh()->status);
        $this->assertEquals($this->user->id, $case->fresh()->assigned_to);
        $this->assertNotNull($case->fresh()->review_started_at);
    }

    /** @test */
    public function it_can_approve_case()
    {
        $case = SocialCase::factory()->create(['status' => 'under_review']);
        
        $result = $case->approve($this->user, 1500.00);
        
        $this->assertTrue($result);
        $this->assertEquals('approved', $case->fresh()->status);
        $this->assertEquals($this->user->id, $case->fresh()->decided_by);
        $this->assertEquals(1500.00, $case->fresh()->approved_amount);
        $this->assertNotNull($case->fresh()->decided_at);
    }

    /** @test */
    public function it_can_reject_case()
    {
        $case = SocialCase::factory()->create(['status' => 'under_review']);
        
        $result = $case->reject($this->user, 'Critères non remplis');
        
        $this->assertTrue($result);
        $this->assertEquals('rejected', $case->fresh()->status);
        $this->assertEquals($this->user->id, $case->fresh()->decided_by);
        $this->assertEquals('Critères non remplis', $case->fresh()->rejection_reason);
        $this->assertNotNull($case->fresh()->decided_at);
    }

    /** @test */
    public function it_can_start_progress()
    {
        $case = SocialCase::factory()->create(['status' => 'approved']);
        
        $result = $case->startProgress($this->user);
        
        $this->assertTrue($result);
        $this->assertEquals('in_progress', $case->fresh()->status);
        $this->assertNotNull($case->fresh()->progress_started_at);
    }

    /** @test */
    public function it_can_complete_case()
    {
        $case = SocialCase::factory()->create(['status' => 'in_progress']);
        
        $result = $case->complete($this->user, 'Assistance fournie avec succès');
        
        $this->assertTrue($result);
        $this->assertEquals('completed', $case->fresh()->status);
        $this->assertEquals('Assistance fournie avec succès', $case->fresh()->completion_notes);
        $this->assertNotNull($case->fresh()->completed_at);
    }

    /** @test */
    public function it_can_cancel_case()
    {
        $case = SocialCase::factory()->create(['status' => 'submitted']);
        
        $result = $case->cancel($this->user, 'Demande retirée par le citoyen');
        
        $this->assertTrue($result);
        $this->assertEquals('cancelled', $case->fresh()->status);
        $this->assertEquals('Demande retirée par le citoyen', $case->fresh()->cancellation_reason);
        $this->assertNotNull($case->fresh()->cancelled_at);
    }

    /** @test */
    public function it_can_schedule_follow_up()
    {
        $case = SocialCase::factory()->create(['status' => 'in_progress']);
        $followUpDate = now()->addDays(7);
        
        $result = $case->scheduleFollowUp($followUpDate, 'Vérifier l\'avancement');
        
        $this->assertTrue($result);
        $this->assertTrue($case->fresh()->requires_follow_up);
        $this->assertEquals($followUpDate->format('Y-m-d'), $case->fresh()->follow_up_date->format('Y-m-d'));
        $this->assertEquals('Vérifier l\'avancement', $case->fresh()->follow_up_notes);
    }

    /** @test */
    public function it_validates_status_transitions()
    {
        $case = SocialCase::factory()->create(['status' => 'draft']);
        
        // Ne peut pas approuver un cas en draft
        $result = $case->approve($this->user, 1000.00);
        $this->assertFalse($result);
        
        // Ne peut pas commencer le progrès d'un cas non approuvé
        $result = $case->startProgress($this->user);
        $this->assertFalse($result);
        
        // Ne peut pas compléter un cas qui n'est pas en cours
        $result = $case->complete($this->user, 'Test');
        $this->assertFalse($result);
    }

    /** @test */
    public function it_can_search_cases()
    {
        $citizen1 = Citizen::factory()->create(['first_name' => 'Jean', 'last_name' => 'Dupont']);
        $citizen2 = Citizen::factory()->create(['first_name' => 'Marie', 'last_name' => 'Martin']);
        
        SocialCase::factory()->create(['citizen_id' => $citizen1->id, 'case_number' => 'SC-2025-AMB-0001']);
        SocialCase::factory()->create(['citizen_id' => $citizen2->id, 'case_number' => 'SC-2025-AMB-0002']);
        
        $searchResults = SocialCase::search('Jean')->get();
        $this->assertCount(1, $searchResults);
        
        $searchResults = SocialCase::search('SC-2025-AMB-0002')->get();
        $this->assertCount(1, $searchResults);
    }

    /** @test */
    public function urgent_cases_are_auto_assigned_to_supervisors()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        
        $urgentCase = SocialCase::factory()->create([
            'priority' => 'urgent',
            'status' => 'submitted'
        ]);
        
        // Simuler l'auto-assignation
        $urgentCase->autoAssignUrgent();
        
        $this->assertNotNull($urgentCase->fresh()->assigned_to);
    }

    /** @test */
    public function it_calculates_resolution_time_correctly()
    {
        $case = SocialCase::factory()->create([
            'created_at' => now()->subDays(10),
            'completed_at' => now()
        ]);
        
        $this->assertEquals(10, $case->getResolutionDays());
    }

    /** @test */
    public function it_can_generate_case_summary()
    {
        $summary = $this->socialCase->generateSummary();
        
        $this->assertIsArray($summary);
        $this->assertArrayHasKey('case_number', $summary);
        $this->assertArrayHasKey('citizen_name', $summary);
        $this->assertArrayHasKey('case_type', $summary);
        $this->assertArrayHasKey('status', $summary);
        $this->assertArrayHasKey('priority', $summary);
        $this->assertArrayHasKey('days_open', $summary);
    }
}
