<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\VisaApplication;
use App\Models\Citizen;
use App\Models\User;
use App\Models\ConsularPost;
use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class VisaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $citizen;
    protected $consularPost;
    protected $department;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Créer les rôles nécessaires
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'supervisor']);
        Role::create(['name' => 'employee']);
        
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
        $this->user->assignRole('admin');
        
        $this->citizen = Citizen::factory()->create();
        
        Storage::fake('public');
    }

    /** @test */
    public function authenticated_user_can_view_visa_applications_index()
    {
        $this->actingAs($this->user);
        
        VisaApplication::factory()->count(3)->create([
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('visas.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.visas.index');
    }

    /** @test */
    public function unauthenticated_user_cannot_access_visa_applications()
    {
        $response = $this->get(route('visas.index'));
        
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function user_can_view_create_form()
    {
        $this->actingAs($this->user);
        
        $response = $this->get(route('visas.create'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.visas.create');
    }

    /** @test */
    public function user_can_create_visa_application()
    {
        $this->actingAs($this->user);
        
        $visaData = [
            'citizen_id' => $this->citizen->id,
            'visa_type' => 'tourist',
            'visa_category' => 'short_stay',
            'purpose_of_visit' => 'Tourism and leisure',
            'intended_arrival_date' => now()->addMonth()->format('Y-m-d'),
            'intended_departure_date' => now()->addMonth()->addDays(15)->format('Y-m-d'),
            'duration_of_stay' => 15,
            'is_urgent' => false,
            'documents' => [
                UploadedFile::fake()->image('passport.jpg'),
                UploadedFile::fake()->create('invitation_letter.pdf', 100)
            ]
        ];
        
        $response = $this->post(route('visas.store'), $visaData);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('visa_applications', [
            'citizen_id' => $this->citizen->id,
            'visa_type' => 'tourist',
            'visa_category' => 'short_stay',
            'status' => 'draft'
        ]);
    }

    /** @test */
    public function user_cannot_create_visa_without_required_fields()
    {
        $this->actingAs($this->user);
        
        $response = $this->post(route('visas.store'), []);
        
        $response->assertSessionHasErrors([
            'citizen_id', 
            'visa_type', 
            'visa_category',
            'intended_arrival_date',
            'intended_departure_date'
        ]);
    }

    /** @test */
    public function departure_date_must_be_after_arrival_date()
    {
        $this->actingAs($this->user);
        
        $visaData = [
            'citizen_id' => $this->citizen->id,
            'visa_type' => 'tourist',
            'visa_category' => 'short_stay',
            'intended_arrival_date' => now()->addMonth()->format('Y-m-d'),
            'intended_departure_date' => now()->addDays(15)->format('Y-m-d'), // Avant l'arrivée
        ];
        
        $response = $this->post(route('visas.store'), $visaData);
        
        $response->assertSessionHasErrors(['intended_departure_date']);
    }

    /** @test */
    public function user_can_view_visa_application_details()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('visas.show', $visa));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.visas.show');
        $response->assertViewHas('visaApplication', $visa);
    }

    /** @test */
    public function user_can_edit_draft_visa_application()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        $response = $this->get(route('visas.edit', $visa));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.visas.edit');
        $response->assertViewHas('visaApplication', $visa);
    }

    /** @test */
    public function user_cannot_edit_submitted_visa_application()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        
        $response = $this->get(route('visas.edit', $visa));
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_can_update_draft_visa_application()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft',
            'visa_type' => 'tourist'
        ]);
        
        $updateData = [
            'citizen_id' => $this->citizen->id,
            'visa_type' => 'business',
            'visa_category' => 'short_stay',
            'purpose_of_visit' => 'Business meetings',
            'intended_arrival_date' => now()->addMonth()->format('Y-m-d'),
            'intended_departure_date' => now()->addMonth()->addDays(10)->format('Y-m-d'),
            'duration_of_stay' => 10
        ];
        
        $response = $this->put(route('visas.update', $visa), $updateData);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('visa_applications', [
            'id' => $visa->id,
            'visa_type' => 'business',
            'purpose_of_visit' => 'Business meetings'
        ]);
    }

    /** @test */
    public function user_can_submit_visa_application()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        $response = $this->post(route('visas.submit', $visa));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('visa_applications', [
            'id' => $visa->id,
            'status' => 'submitted'
        ]);
    }

    /** @test */
    public function supervisor_can_start_review()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        
        $response = $this->post(route('visas.review', $visa));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('visa_applications', [
            'id' => $visa->id,
            'status' => 'under_review',
            'reviewed_by' => $supervisor->id
        ]);
    }

    /** @test */
    public function supervisor_can_approve_visa_application()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review'
        ]);
        
        $response = $this->post(route('visas.approve', $visa));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('visa_applications', [
            'id' => $visa->id,
            'status' => 'approved',
            'approved_by' => $supervisor->id
        ]);
    }

    /** @test */
    public function supervisor_can_reject_visa_application()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review'
        ]);
        
        $response = $this->post(route('visas.reject', $visa), [
            'rejection_reason' => 'Documents insuffisants'
        ]);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('visa_applications', [
            'id' => $visa->id,
            'status' => 'rejected',
            'rejected_by' => $supervisor->id,
            'rejection_reason' => 'Documents insuffisants'
        ]);
    }

    /** @test */
    public function user_can_schedule_interview()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review'
        ]);
        
        $interviewDate = now()->addDays(7)->format('Y-m-d H:i');
        
        $response = $this->post(route('visas.schedule-interview', $visa), [
            'interview_date' => $interviewDate
        ]);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('visa_applications', [
            'id' => $visa->id,
            'status' => 'interview_scheduled'
        ]);
    }

    /** @test */
    public function user_can_issue_approved_visa()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        
        $response = $this->post(route('visas.issue', $visa));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('visa_applications', [
            'id' => $visa->id,
            'status' => 'issued',
            'issued_by' => $this->user->id
        ]);
    }

    /** @test */
    public function user_can_mark_visa_as_collected()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'issued'
        ]);
        
        $response = $this->post(route('visas.collect', $visa));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('visa_applications', [
            'id' => $visa->id,
            'status' => 'collected',
            'collected_by' => $this->user->id
        ]);
    }

    /** @test */
    public function user_can_access_visa_dashboard()
    {
        $this->actingAs($this->user);
        
        VisaApplication::factory()->count(5)->create([
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('visas.dashboard'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.visas.dashboard');
    }

    /** @test */
    public function user_can_filter_visas_by_type()
    {
        $this->actingAs($this->user);
        
        VisaApplication::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'visa_type' => 'tourist'
        ]);
        VisaApplication::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'visa_type' => 'business'
        ]);
        VisaApplication::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'visa_type' => 'family'
        ]);
        
        $response = $this->get(route('visas.by-type', 'business'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.visas.by-type');
    }

    /** @test */
    public function user_can_view_pending_visas()
    {
        $this->actingAs($this->user);
        
        VisaApplication::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        VisaApplication::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review'
        ]);
        VisaApplication::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        
        $response = $this->get(route('visas.pending'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.visas.pending');
    }

    /** @test */
    public function user_can_search_visa_applications()
    {
        $this->actingAs($this->user);
        
        $citizen1 = Citizen::factory()->create(['first_name' => 'Jean', 'last_name' => 'Dupont']);
        $citizen2 = Citizen::factory()->create(['first_name' => 'Marie', 'last_name' => 'Martin']);
        
        VisaApplication::factory()->create([
            'citizen_id' => $citizen1->id,
            'consular_post_id' => $this->consularPost->id,
            'application_number' => 'VIS-2025-AMB-0001'
        ]);
        VisaApplication::factory()->create([
            'citizen_id' => $citizen2->id,
            'consular_post_id' => $this->consularPost->id,
            'application_number' => 'VIS-2025-AMB-0002'
        ]);
        
        $response = $this->get(route('visas.index', ['search' => 'Jean']));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function employee_cannot_approve_visa_applications()
    {
        $employee = User::factory()->create();
        $employee->assignRole('employee');
        $this->actingAs($employee);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review'
        ]);
        
        $response = $this->post(route('visas.approve', $visa));
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_cannot_delete_processed_visa()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        
        $response = $this->delete(route('visas.destroy', $visa));
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_can_delete_draft_visa()
    {
        $this->actingAs($this->user);
        
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        $response = $this->delete(route('visas.destroy', $visa));
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('visa_applications', [
            'id' => $visa->id
        ]);
    }

    /** @test */
    public function visa_workflow_follows_correct_sequence()
    {
        $this->actingAs($this->user);
        
        // Créer une demande de visa
        $visa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        // Soumettre
        $this->post(route('visas.submit', $visa));
        $this->assertEquals('submitted', $visa->fresh()->status);
        
        // Commencer l'examen (avec superviseur)
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $this->post(route('visas.review', $visa));
        $this->assertEquals('under_review', $visa->fresh()->status);
        
        // Approuver
        $this->post(route('visas.approve', $visa));
        $this->assertEquals('approved', $visa->fresh()->status);
        
        // Émettre
        $this->post(route('visas.issue', $visa));
        $this->assertEquals('issued', $visa->fresh()->status);
        
        // Collecter
        $this->post(route('visas.collect', $visa));
        $this->assertEquals('collected', $visa->fresh()->status);
    }

    /** @test */
    public function urgent_visa_has_higher_processing_priority()
    {
        $this->actingAs($this->user);
        
        $urgentVisa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'is_urgent' => true,
            'visa_type' => 'tourist'
        ]);
        
        $normalVisa = VisaApplication::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'is_urgent' => false,
            'visa_type' => 'tourist'
        ]);
        
        // Les visas urgents ont des frais doublés
        $this->assertEquals(50.00, $urgentVisa->calculateFees()); // Double du tarif normal
        $this->assertEquals(25.00, $normalVisa->calculateFees()); // Tarif normal
        
        // Les visas urgents ont un délai de traitement réduit
        $this->assertEquals(3, $urgentVisa->getExpectedProcessingDays());
        $this->assertEquals(7, $normalVisa->getExpectedProcessingDays());
    }
}
