<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\VisaApplication;
use App\Models\Citizen;
use App\Models\User;
use App\Models\ConsularPost;
use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class VisaApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected $visaApplication;
    protected $citizen;
    protected $user;
    protected $consularPost;
    protected $department;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Créer les données de test
        $this->department = Department::factory()->create([
            'name' => 'Visas',
            'code' => 'VIS'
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
        
        $this->visaApplication = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'created_by' => $this->user->id,
            'consular_post_id' => $this->consularPost->id,
            'department_id' => $this->department->id
        ]);
    }

    /** @test */
    public function it_belongs_to_a_citizen()
    {
        $this->assertInstanceOf(Citizen::class, $this->visaApplication->citizen);
        $this->assertEquals($this->citizen->id, $this->visaApplication->citizen->id);
    }

    /** @test */
    public function it_belongs_to_a_creator()
    {
        $this->assertInstanceOf(User::class, $this->visaApplication->createdBy);
        $this->assertEquals($this->user->id, $this->visaApplication->createdBy->id);
    }

    /** @test */
    public function it_belongs_to_a_consular_post()
    {
        $this->assertInstanceOf(ConsularPost::class, $this->visaApplication->consularPost);
        $this->assertEquals($this->consularPost->id, $this->visaApplication->consularPost->id);
    }

    /** @test */
    public function it_generates_application_number_automatically()
    {
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'department_id' => $this->department->id
        ]);

        $this->assertNotNull($visa->application_number);
        $this->assertStringStartsWith('VIS-' . date('Y') . '-AMB-', $visa->application_number);
    }

    /** @test */
    public function it_can_be_filtered_by_status()
    {
        VisaApplication::factory()->create(['status' => 'draft']);
        VisaApplication::factory()->create(['status' => 'submitted']);
        VisaApplication::factory()->create(['status' => 'under_review']);
        VisaApplication::factory()->create(['status' => 'approved']);

        $this->assertCount(1, VisaApplication::byStatus('draft')->get());
        $this->assertCount(1, VisaApplication::byStatus('submitted')->get());
        $this->assertCount(1, VisaApplication::byStatus('under_review')->get());
        $this->assertCount(1, VisaApplication::byStatus('approved')->get());
    }

    /** @test */
    public function it_can_be_filtered_by_visa_type()
    {
        VisaApplication::factory()->create(['visa_type' => 'tourist']);
        VisaApplication::factory()->create(['visa_type' => 'business']);
        VisaApplication::factory()->create(['visa_type' => 'family']);

        $this->assertCount(1, VisaApplication::byVisaType('tourist')->get());
        $this->assertCount(1, VisaApplication::byVisaType('business')->get());
        $this->assertCount(1, VisaApplication::byVisaType('family')->get());
    }

    /** @test */
    public function it_can_filter_pending_applications()
    {
        VisaApplication::factory()->create(['status' => 'draft']);
        VisaApplication::factory()->create(['status' => 'submitted']);
        VisaApplication::factory()->create(['status' => 'under_review']);
        VisaApplication::factory()->create(['status' => 'approved']);
        VisaApplication::factory()->create(['status' => 'rejected']);

        $pendingApplications = VisaApplication::pending()->get();
        
        // Les demandes pending sont celles qui ne sont pas finalisées
        $this->assertCount(3, $pendingApplications);
    }

    /** @test */
    public function it_can_filter_approved_applications()
    {
        VisaApplication::factory()->create(['status' => 'approved']);
        VisaApplication::factory()->create(['status' => 'approved']);
        VisaApplication::factory()->create(['status' => 'rejected']);

        $approvedApplications = VisaApplication::approved()->get();
        
        $this->assertCount(2, $approvedApplications);
    }

    /** @test */
    public function it_can_filter_rejected_applications()
    {
        VisaApplication::factory()->create(['status' => 'rejected']);
        VisaApplication::factory()->create(['status' => 'rejected']);
        VisaApplication::factory()->create(['status' => 'approved']);

        $rejectedApplications = VisaApplication::rejected()->get();
        
        $this->assertCount(2, $rejectedApplications);
    }

    /** @test */
    public function it_has_status_display_accessor()
    {
        $visa = VisaApplication::factory()->create(['status' => 'under_review']);
        
        $this->assertNotNull($visa->status_display);
        $this->assertIsString($visa->status_display);
    }

    /** @test */
    public function it_has_status_color_accessor()
    {
        $visa = VisaApplication::factory()->create(['status' => 'approved']);
        
        $this->assertNotNull($visa->status_color);
        $this->assertIsString($visa->status_color);
    }

    /** @test */
    public function it_has_visa_type_display_accessor()
    {
        $visa = VisaApplication::factory()->create(['visa_type' => 'business']);
        
        $this->assertNotNull($visa->visa_type_display);
        $this->assertIsString($visa->visa_type_display);
    }

    /** @test */
    public function it_can_calculate_processing_days()
    {
        $visa = VisaApplication::factory()->create([
            'submitted_at' => now()->subDays(5)
        ]);
        
        $this->assertEquals(5, $visa->processing_days);
    }

    /** @test */
    public function it_can_check_if_overdue()
    {
        $overdueVisa = VisaApplication::factory()->create([
            'status' => 'under_review',
            'submitted_at' => now()->subDays(15) // Plus de 10 jours
        ]);
        
        $normalVisa = VisaApplication::factory()->create([
            'status' => 'under_review',
            'submitted_at' => now()->subDays(5) // Moins de 10 jours
        ]);
        
        $this->assertTrue($overdueVisa->is_overdue);
        $this->assertFalse($normalVisa->is_overdue);
    }

    /** @test */
    public function it_can_submit_application()
    {
        $visa = VisaApplication::factory()->create(['status' => 'draft']);
        
        $result = $visa->submit();
        
        $this->assertTrue($result);
        $this->assertEquals('submitted', $visa->fresh()->status);
        $this->assertNotNull($visa->fresh()->submitted_at);
    }

    /** @test */
    public function it_can_start_review()
    {
        $visa = VisaApplication::factory()->create(['status' => 'submitted']);
        
        $result = $visa->review($this->user);
        
        $this->assertTrue($result);
        $this->assertEquals('under_review', $visa->fresh()->status);
        $this->assertEquals($this->user->id, $visa->fresh()->reviewed_by);
        $this->assertNotNull($visa->fresh()->reviewed_at);
    }

    /** @test */
    public function it_can_approve_application()
    {
        $visa = VisaApplication::factory()->create(['status' => 'under_review']);
        
        $result = $visa->approve($this->user);
        
        $this->assertTrue($result);
        $this->assertEquals('approved', $visa->fresh()->status);
        $this->assertEquals($this->user->id, $visa->fresh()->approved_by);
        $this->assertNotNull($visa->fresh()->approved_at);
    }

    /** @test */
    public function it_can_reject_application()
    {
        $visa = VisaApplication::factory()->create(['status' => 'under_review']);
        
        $result = $visa->reject($this->user, 'Documents insuffisants');
        
        $this->assertTrue($result);
        $this->assertEquals('rejected', $visa->fresh()->status);
        $this->assertEquals($this->user->id, $visa->fresh()->rejected_by);
        $this->assertEquals('Documents insuffisants', $visa->fresh()->rejection_reason);
        $this->assertNotNull($visa->fresh()->rejected_at);
    }

    /** @test */
    public function it_can_schedule_interview()
    {
        $visa = VisaApplication::factory()->create(['status' => 'under_review']);
        $interviewDate = now()->addDays(7);
        
        $result = $visa->scheduleInterview($this->user, $interviewDate);
        
        $this->assertTrue($result);
        $this->assertEquals('interview_scheduled', $visa->fresh()->status);
        $this->assertEquals($interviewDate->format('Y-m-d H:i:s'), $visa->fresh()->interview_date->format('Y-m-d H:i:s'));
    }

    /** @test */
    public function it_can_issue_visa()
    {
        $visa = VisaApplication::factory()->create(['status' => 'approved']);
        
        $result = $visa->issue($this->user);
        
        $this->assertTrue($result);
        $this->assertEquals('issued', $visa->fresh()->status);
        $this->assertEquals($this->user->id, $visa->fresh()->issued_by);
        $this->assertNotNull($visa->fresh()->issued_at);
    }

    /** @test */
    public function it_can_collect_visa()
    {
        $visa = VisaApplication::factory()->create(['status' => 'issued']);
        
        $result = $visa->collect($this->user);
        
        $this->assertTrue($result);
        $this->assertEquals('collected', $visa->fresh()->status);
        $this->assertEquals($this->user->id, $visa->fresh()->collected_by);
        $this->assertNotNull($visa->fresh()->collected_at);
    }

    /** @test */
    public function it_validates_status_transitions()
    {
        $visa = VisaApplication::factory()->create(['status' => 'draft']);
        
        // Ne peut pas approuver une demande en draft
        $result = $visa->approve($this->user);
        $this->assertFalse($result);
        
        // Ne peut pas émettre un visa non approuvé
        $result = $visa->issue($this->user);
        $this->assertFalse($result);
        
        // Ne peut pas collecter un visa non émis
        $result = $visa->collect($this->user);
        $this->assertFalse($result);
    }

    /** @test */
    public function it_can_search_applications()
    {
        $citizen1 = Citizen::factory()->create(['first_name' => 'Jean', 'last_name' => 'Dupont']);
        $citizen2 = Citizen::factory()->create(['first_name' => 'Marie', 'last_name' => 'Martin']);
        
        VisaApplication::factory()->create(['citizen_id' => $citizen1->id, 'application_number' => 'VIS-2025-AMB-0001']);
        VisaApplication::factory()->create(['citizen_id' => $citizen2->id, 'application_number' => 'VIS-2025-AMB-0002']);
        
        $searchResults = VisaApplication::search('Jean')->get();
        $this->assertCount(1, $searchResults);
        
        $searchResults = VisaApplication::search('VIS-2025-AMB-0002')->get();
        $this->assertCount(1, $searchResults);
    }

    /** @test */
    public function it_calculates_fees_correctly()
    {
        $touristVisa = VisaApplication::factory()->create([
            'visa_type' => 'tourist',
            'is_urgent' => false
        ]);
        
        $this->assertEquals(25.00, $touristVisa->calculateFees());
        
        $businessVisa = VisaApplication::factory()->create([
            'visa_type' => 'business',
            'is_urgent' => false
        ]);
        
        $this->assertEquals(50.00, $businessVisa->calculateFees());
        
        $urgentVisa = VisaApplication::factory()->create([
            'visa_type' => 'tourist',
            'is_urgent' => true
        ]);
        
        $this->assertEquals(50.00, $urgentVisa->calculateFees()); // Double tarif pour urgent
    }

    /** @test */
    public function it_calculates_expected_processing_time()
    {
        $normalVisa = VisaApplication::factory()->create([
            'visa_type' => 'tourist',
            'is_urgent' => false
        ]);
        
        $this->assertEquals(7, $normalVisa->getExpectedProcessingDays());
        
        $urgentVisa = VisaApplication::factory()->create([
            'visa_type' => 'tourist',
            'is_urgent' => true
        ]);
        
        $this->assertEquals(3, $urgentVisa->getExpectedProcessingDays());
    }

    /** @test */
    public function it_can_check_if_interview_required()
    {
        $businessVisa = VisaApplication::factory()->create(['visa_type' => 'business']);
        $touristVisa = VisaApplication::factory()->create(['visa_type' => 'tourist']);
        
        $this->assertTrue($businessVisa->requiresInterview());
        $this->assertFalse($touristVisa->requiresInterview());
    }

    /** @test */
    public function it_can_get_validity_period()
    {
        $singleEntryVisa = VisaApplication::factory()->create(['visa_category' => 'short_stay']);
        $multipleEntryVisa = VisaApplication::factory()->create(['visa_category' => 'multiple_entry']);
        
        $this->assertEquals(90, $singleEntryVisa->getValidityDays()); // 3 mois
        $this->assertEquals(365, $multipleEntryVisa->getValidityDays()); // 1 an
    }
}
