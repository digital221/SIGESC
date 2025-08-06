<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\SocialCase;
use App\Models\Citizen;
use App\Models\User;
use App\Models\ConsularPost;
use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class SocialAffairsControllerTest extends TestCase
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
        $this->user->assignRole('admin');
        
        $this->citizen = Citizen::factory()->create();
        
        Storage::fake('public');
    }

    /** @test */
    public function authenticated_user_can_view_social_cases_index()
    {
        $this->actingAs($this->user);
        
        SocialCase::factory()->count(3)->create([
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('social-affairs.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.social-affairs.index');
    }

    /** @test */
    public function unauthenticated_user_cannot_access_social_cases()
    {
        $response = $this->get(route('social-affairs.index'));
        
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function user_can_view_create_form()
    {
        $this->actingAs($this->user);
        
        $response = $this->get(route('social-affairs.create'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.social-affairs.create');
    }

    /** @test */
    public function user_can_create_social_case()
    {
        $this->actingAs($this->user);
        
        $caseData = [
            'citizen_id' => $this->citizen->id,
            'case_type' => 'assistance',
            'priority' => 'medium',
            'title' => 'Demande d\'assistance financière',
            'description' => 'Citoyen en difficulté financière nécessitant une aide d\'urgence',
            'requested_amount' => 1500.00,
            'supporting_documents' => [
                UploadedFile::fake()->create('medical_certificate.pdf', 100),
                UploadedFile::fake()->create('financial_statement.pdf', 150)
            ]
        ];
        
        $response = $this->post(route('social-affairs.store'), $caseData);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('social_cases', [
            'citizen_id' => $this->citizen->id,
            'case_type' => 'assistance',
            'priority' => 'medium',
            'title' => 'Demande d\'assistance financière',
            'status' => 'draft',
            'requested_amount' => 1500.00
        ]);
    }

    /** @test */
    public function user_cannot_create_case_without_required_fields()
    {
        $this->actingAs($this->user);
        
        $response = $this->post(route('social-affairs.store'), []);
        
        $response->assertSessionHasErrors([
            'citizen_id', 
            'case_type', 
            'priority',
            'title',
            'description'
        ]);
    }

    /** @test */
    public function urgent_cases_are_auto_assigned_to_supervisors()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        
        $this->actingAs($this->user);
        
        $caseData = [
            'citizen_id' => $this->citizen->id,
            'case_type' => 'emergency_aid',
            'priority' => 'urgent',
            'title' => 'Urgence médicale',
            'description' => 'Besoin urgent d\'assistance médicale',
            'requested_amount' => 2000.00
        ];
        
        $response = $this->post(route('social-affairs.store'), $caseData);
        
        $response->assertRedirect();
        
        $case = SocialCase::where('title', 'Urgence médicale')->first();
        $this->assertNotNull($case->assigned_to);
    }

    /** @test */
    public function user_can_view_social_case_details()
    {
        $this->actingAs($this->user);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('social-affairs.show', $case));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.social-affairs.show');
        $response->assertViewHas('socialCase', $case);
    }

    /** @test */
    public function user_can_edit_draft_social_case()
    {
        $this->actingAs($this->user);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        $response = $this->get(route('social-affairs.edit', $case));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.social-affairs.edit');
        $response->assertViewHas('socialCase', $case);
    }

    /** @test */
    public function user_cannot_edit_completed_social_case()
    {
        $this->actingAs($this->user);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'completed'
        ]);
        
        $response = $this->get(route('social-affairs.edit', $case));
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_can_update_draft_social_case()
    {
        $this->actingAs($this->user);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft',
            'title' => 'Titre original'
        ]);
        
        $updateData = [
            'citizen_id' => $this->citizen->id,
            'case_type' => 'repatriation',
            'priority' => 'high',
            'title' => 'Titre mis à jour',
            'description' => 'Description mise à jour',
            'requested_amount' => 2500.00
        ];
        
        $response = $this->put(route('social-affairs.update', $case), $updateData);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('social_cases', [
            'id' => $case->id,
            'case_type' => 'repatriation',
            'priority' => 'high',
            'title' => 'Titre mis à jour',
            'requested_amount' => 2500.00
        ]);
    }

    /** @test */
    public function user_can_submit_social_case()
    {
        $this->actingAs($this->user);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        $response = $this->post(route('social-affairs.submit', $case));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('social_cases', [
            'id' => $case->id,
            'status' => 'submitted'
        ]);
    }

    /** @test */
    public function supervisor_can_start_review()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        
        $response = $this->post(route('social-affairs.start-review', $case));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('social_cases', [
            'id' => $case->id,
            'status' => 'under_review',
            'assigned_to' => $supervisor->id
        ]);
    }

    /** @test */
    public function supervisor_can_approve_social_case()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review',
            'requested_amount' => 1500.00
        ]);
        
        $response = $this->post(route('social-affairs.approve', $case), [
            'approved_amount' => 1200.00,
            'approval_notes' => 'Approuvé avec montant ajusté'
        ]);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('social_cases', [
            'id' => $case->id,
            'status' => 'approved',
            'decided_by' => $supervisor->id,
            'approved_amount' => 1200.00,
            'approval_notes' => 'Approuvé avec montant ajusté'
        ]);
    }

    /** @test */
    public function supervisor_can_reject_social_case()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review'
        ]);
        
        $response = $this->post(route('social-affairs.reject', $case), [
            'rejection_reason' => 'Critères d\'éligibilité non remplis'
        ]);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('social_cases', [
            'id' => $case->id,
            'status' => 'rejected',
            'decided_by' => $supervisor->id,
            'rejection_reason' => 'Critères d\'éligibilité non remplis'
        ]);
    }

    /** @test */
    public function user_can_complete_approved_case()
    {
        $this->actingAs($this->user);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'in_progress'
        ]);
        
        $response = $this->post(route('social-affairs.complete', $case), [
            'completion_notes' => 'Assistance fournie avec succès',
            'satisfaction_rating' => 5
        ]);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('social_cases', [
            'id' => $case->id,
            'status' => 'completed',
            'completion_notes' => 'Assistance fournie avec succès',
            'satisfaction_rating' => 5
        ]);
    }

    /** @test */
    public function user_can_access_social_affairs_dashboard()
    {
        $this->actingAs($this->user);
        
        SocialCase::factory()->count(5)->create([
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('social-affairs.dashboard'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.social-affairs.dashboard');
    }

    /** @test */
    public function user_can_filter_cases_by_type()
    {
        $this->actingAs($this->user);
        
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'case_type' => 'assistance'
        ]);
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'case_type' => 'repatriation'
        ]);
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'case_type' => 'emergency_aid'
        ]);
        
        $response = $this->get(route('social-affairs.by-type', 'repatriation'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.social-affairs.by-type');
    }

    /** @test */
    public function user_can_filter_cases_by_status()
    {
        $this->actingAs($this->user);
        
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        
        $response = $this->get(route('social-affairs.index', ['status' => 'submitted']));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function user_can_filter_cases_by_priority()
    {
        $this->actingAs($this->user);
        
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'priority' => 'low'
        ]);
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'priority' => 'urgent'
        ]);
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'priority' => 'urgent'
        ]);
        
        $response = $this->get(route('social-affairs.index', ['priority' => 'urgent']));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function user_can_search_social_cases()
    {
        $this->actingAs($this->user);
        
        $citizen1 = Citizen::factory()->create(['first_name' => 'Jean', 'last_name' => 'Dupont']);
        $citizen2 = Citizen::factory()->create(['first_name' => 'Marie', 'last_name' => 'Martin']);
        
        SocialCase::factory()->create([
            'citizen_id' => $citizen1->id,
            'consular_post_id' => $this->consularPost->id,
            'case_number' => 'SC-2025-AMB-0001'
        ]);
        SocialCase::factory()->create([
            'citizen_id' => $citizen2->id,
            'consular_post_id' => $this->consularPost->id,
            'case_number' => 'SC-2025-AMB-0002'
        ]);
        
        $response = $this->get(route('social-affairs.index', ['search' => 'Jean']));
        
        $response->assertStatus(200);
    }

    /** @test */
    public function employee_cannot_approve_social_cases()
    {
        $employee = User::factory()->create();
        $employee->assignRole('employee');
        $this->actingAs($employee);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review'
        ]);
        
        $response = $this->post(route('social-affairs.approve', $case), [
            'approved_amount' => 1000.00
        ]);
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_cannot_delete_processed_case()
    {
        $this->actingAs($this->user);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'completed'
        ]);
        
        $response = $this->delete(route('social-affairs.destroy', $case));
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_can_delete_draft_case()
    {
        $this->actingAs($this->user);
        
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        $response = $this->delete(route('social-affairs.destroy', $case));
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('social_cases', [
            'id' => $case->id
        ]);
    }

    /** @test */
    public function social_case_workflow_follows_correct_sequence()
    {
        $this->actingAs($this->user);
        
        // Créer un cas social
        $case = SocialCase::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        // Soumettre
        $this->post(route('social-affairs.submit', $case));
        $this->assertEquals('submitted', $case->fresh()->status);
        
        // Commencer l'examen (avec superviseur)
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $this->post(route('social-affairs.start-review', $case));
        $this->assertEquals('under_review', $case->fresh()->status);
        
        // Approuver
        $this->post(route('social-affairs.approve', $case), [
            'approved_amount' => 1000.00
        ]);
        $this->assertEquals('approved', $case->fresh()->status);
        
        // Commencer le traitement
        $case->startProgress($supervisor);
        $this->assertEquals('in_progress', $case->fresh()->status);
        
        // Compléter
        $this->post(route('social-affairs.complete', $case), [
            'completion_notes' => 'Assistance fournie',
            'satisfaction_rating' => 4
        ]);
        $this->assertEquals('completed', $case->fresh()->status);
    }

    /** @test */
    public function dashboard_shows_correct_statistics()
    {
        $this->actingAs($this->user);
        
        // Créer des cas avec différents statuts
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved',
            'approved_amount' => 1500.00
        ]);
        SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'completed',
            'approved_amount' => 2000.00
        ]);
        
        $response = $this->get(route('social-affairs.dashboard'));
        
        $response->assertStatus(200);
        $response->assertViewHas('stats');
        
        $stats = $response->viewData('stats');
        $this->assertEquals(4, $stats['total_cases']);
        $this->assertEquals(2, $stats['pending_cases']);
        $this->assertEquals(1, $stats['approved_cases']);
        $this->assertEquals(1, $stats['completed_cases']);
        $this->assertEquals(3500.00, $stats['total_approved_amount']);
    }

    /** @test */
    public function overdue_cases_are_properly_identified()
    {
        $this->actingAs($this->user);
        
        // Cas en retard (plus de 30 jours)
        $overdueCase = SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review',
            'created_at' => now()->subDays(35)
        ]);
        
        // Cas normal
        $normalCase = SocialCase::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'under_review',
            'created_at' => now()->subDays(15)
        ]);
        
        $response = $this->get(route('social-affairs.dashboard'));
        
        $response->assertStatus(200);
        $stats = $response->viewData('stats');
        $this->assertEquals(1, $stats['overdue_cases']);
    }
}
