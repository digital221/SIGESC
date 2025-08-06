<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\ConsularCard;
use App\Models\Citizen;
use App\Models\User;
use App\Models\ConsularPost;
use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class ConsularCardControllerTest extends TestCase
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
            'name' => 'Cartes Consulaires',
            'code' => 'CC'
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
    public function authenticated_user_can_view_consular_cards_index()
    {
        $this->actingAs($this->user);
        
        ConsularCard::factory()->count(3)->create([
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('consular-cards.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.consular-cards.index');
    }

    /** @test */
    public function unauthenticated_user_cannot_access_consular_cards()
    {
        $response = $this->get(route('consular-cards.index'));
        
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function user_can_view_create_form()
    {
        $this->actingAs($this->user);
        
        $response = $this->get(route('consular-cards.create'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.consular-cards.create');
    }

    /** @test */
    public function user_can_create_consular_card()
    {
        $this->actingAs($this->user);
        
        $cardData = [
            'citizen_id' => $this->citizen->id,
            'card_type' => 'standard',
            'is_urgent' => false,
            'notes' => 'Test card creation',
            'documents' => [
                UploadedFile::fake()->image('passport.jpg'),
                UploadedFile::fake()->create('birth_certificate.pdf', 100)
            ]
        ];
        
        $response = $this->post(route('consular-cards.store'), $cardData);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('consular_cards', [
            'citizen_id' => $this->citizen->id,
            'card_type' => 'standard',
            'is_urgent' => false,
            'status' => 'draft'
        ]);
    }

    /** @test */
    public function user_cannot_create_card_without_required_fields()
    {
        $this->actingAs($this->user);
        
        $response = $this->post(route('consular-cards.store'), []);
        
        $response->assertSessionHasErrors(['citizen_id', 'card_type']);
    }

    /** @test */
    public function user_can_view_consular_card_details()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('consular-cards.show', $card));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.consular-cards.show');
        $response->assertViewHas('consularCard', $card);
    }

    /** @test */
    public function user_can_edit_consular_card()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        $response = $this->get(route('consular-cards.edit', $card));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.consular-cards.edit');
        $response->assertViewHas('consularCard', $card);
    }

    /** @test */
    public function user_can_update_consular_card()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft',
            'notes' => 'Original notes'
        ]);
        
        $updateData = [
            'citizen_id' => $this->citizen->id,
            'card_type' => 'premium',
            'is_urgent' => true,
            'notes' => 'Updated notes'
        ];
        
        $response = $this->put(route('consular-cards.update', $card), $updateData);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('consular_cards', [
            'id' => $card->id,
            'card_type' => 'premium',
            'is_urgent' => true,
            'notes' => 'Updated notes'
        ]);
    }

    /** @test */
    public function user_cannot_update_approved_card()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        
        $updateData = [
            'citizen_id' => $this->citizen->id,
            'card_type' => 'premium',
            'notes' => 'Updated notes'
        ];
        
        $response = $this->put(route('consular-cards.update', $card), $updateData);
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_can_submit_card()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        $response = $this->post(route('consular-cards.submit', $card));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('consular_cards', [
            'id' => $card->id,
            'status' => 'submitted'
        ]);
    }

    /** @test */
    public function supervisor_can_approve_card()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        
        $response = $this->post(route('consular-cards.approve', $card));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('consular_cards', [
            'id' => $card->id,
            'status' => 'approved',
            'approved_by' => $supervisor->id
        ]);
    }

    /** @test */
    public function supervisor_can_reject_card()
    {
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        
        $response = $this->post(route('consular-cards.reject', $card), [
            'rejection_reason' => 'Documents manquants'
        ]);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('consular_cards', [
            'id' => $card->id,
            'status' => 'rejected',
            'rejected_by' => $supervisor->id,
            'rejection_reason' => 'Documents manquants'
        ]);
    }

    /** @test */
    public function user_can_print_approved_card()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        
        $response = $this->post(route('consular-cards.print', $card));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('consular_cards', [
            'id' => $card->id,
            'status' => 'printed',
            'printed_by' => $this->user->id
        ]);
    }

    /** @test */
    public function user_can_deliver_printed_card()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'printed'
        ]);
        
        $response = $this->post(route('consular-cards.deliver', $card));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('consular_cards', [
            'id' => $card->id,
            'status' => 'delivered',
            'delivered_by' => $this->user->id
        ]);
    }

    /** @test */
    public function user_can_access_dashboard()
    {
        $this->actingAs($this->user);
        
        ConsularCard::factory()->count(5)->create([
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('consular-cards.dashboard'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.consular-cards.dashboard');
    }

    /** @test */
    public function user_can_get_cards_data_via_ajax()
    {
        $this->actingAs($this->user);
        
        ConsularCard::factory()->count(3)->create([
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('consular-cards.data'));
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data'
        ]);
    }

    /** @test */
    public function user_can_filter_cards_by_status()
    {
        $this->actingAs($this->user);
        
        ConsularCard::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        ConsularCard::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        ConsularCard::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        
        $response = $this->get(route('consular-cards.data', ['status' => 'submitted']));
        
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertEquals(1, $data['recordsTotal']);
    }

    /** @test */
    public function user_can_search_cards()
    {
        $this->actingAs($this->user);
        
        $citizen1 = Citizen::factory()->create(['first_name' => 'Jean', 'last_name' => 'Dupont']);
        $citizen2 = Citizen::factory()->create(['first_name' => 'Marie', 'last_name' => 'Martin']);
        
        ConsularCard::factory()->create([
            'citizen_id' => $citizen1->id,
            'consular_post_id' => $this->consularPost->id
        ]);
        ConsularCard::factory()->create([
            'citizen_id' => $citizen2->id,
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('consular-cards.data', ['search' => ['value' => 'Jean']]));
        
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertEquals(1, $data['recordsTotal']);
    }

    /** @test */
    public function user_can_get_card_details_via_ajax()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id
        ]);
        
        $response = $this->get(route('consular-cards.details', $card));
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'id',
            'card_number',
            'status',
            'citizen',
            'created_at'
        ]);
    }

    /** @test */
    public function user_can_view_pending_cards()
    {
        $this->actingAs($this->user);
        
        ConsularCard::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        ConsularCard::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        ConsularCard::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'delivered'
        ]);
        
        $response = $this->get(route('consular-cards.pending'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.consular-cards.pending');
    }

    /** @test */
    public function user_can_view_print_queue()
    {
        $this->actingAs($this->user);
        
        ConsularCard::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        ConsularCard::factory()->create([
            'consular_post_id' => $this->consularPost->id,
            'status' => 'approved'
        ]);
        
        $response = $this->get(route('consular-cards.print-queue'));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.consular-cards.print-queue');
    }

    /** @test */
    public function employee_cannot_approve_cards()
    {
        $employee = User::factory()->create();
        $employee->assignRole('employee');
        $this->actingAs($employee);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'submitted'
        ]);
        
        $response = $this->post(route('consular-cards.approve', $card));
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_cannot_delete_delivered_card()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'delivered'
        ]);
        
        $response = $this->delete(route('consular-cards.destroy', $card));
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_can_delete_draft_card()
    {
        $this->actingAs($this->user);
        
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        $response = $this->delete(route('consular-cards.destroy', $card));
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('consular_cards', [
            'id' => $card->id
        ]);
    }

    /** @test */
    public function card_workflow_follows_correct_sequence()
    {
        $this->actingAs($this->user);
        
        // Créer une carte
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'status' => 'draft'
        ]);
        
        // Soumettre
        $this->post(route('consular-cards.submit', $card));
        $this->assertEquals('submitted', $card->fresh()->status);
        
        // Approuver (avec superviseur)
        $supervisor = User::factory()->create();
        $supervisor->assignRole('supervisor');
        $this->actingAs($supervisor);
        
        $this->post(route('consular-cards.approve', $card));
        $this->assertEquals('approved', $card->fresh()->status);
        
        // Imprimer
        $this->post(route('consular-cards.print', $card));
        $this->assertEquals('printed', $card->fresh()->status);
        
        // Livrer
        $this->post(route('consular-cards.deliver', $card));
        $this->assertEquals('delivered', $card->fresh()->status);
    }
}
