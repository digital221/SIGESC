<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\ConsularCard;
use App\Models\Citizen;
use App\Models\User;
use App\Models\ConsularPost;
use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

class ConsularCardTest extends TestCase
{
    use RefreshDatabase;

    protected $consularCard;
    protected $citizen;
    protected $user;
    protected $consularPost;
    protected $department;

    protected function setUp(): void
    {
        parent::setUp();
        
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
        
        $this->citizen = Citizen::factory()->create();
        
        $this->consularCard = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'created_by' => $this->user->id,
            'consular_post_id' => $this->consularPost->id,
            'department_id' => $this->department->id
        ]);
    }

    /** @test */
    public function it_belongs_to_a_citizen()
    {
        $this->assertInstanceOf(Citizen::class, $this->consularCard->citizen);
        $this->assertEquals($this->citizen->id, $this->consularCard->citizen->id);
    }

    /** @test */
    public function it_belongs_to_a_creator()
    {
        $this->assertInstanceOf(User::class, $this->consularCard->createdBy);
        $this->assertEquals($this->user->id, $this->consularCard->createdBy->id);
    }

    /** @test */
    public function it_belongs_to_a_consular_post()
    {
        $this->assertInstanceOf(ConsularPost::class, $this->consularCard->consularPost);
        $this->assertEquals($this->consularPost->id, $this->consularCard->consularPost->id);
    }

    /** @test */
    public function it_belongs_to_a_department()
    {
        $this->assertInstanceOf(Department::class, $this->consularCard->department);
        $this->assertEquals($this->department->id, $this->consularCard->department->id);
    }

    /** @test */
    public function it_generates_card_number_automatically()
    {
        $card = ConsularCard::factory()->create([
            'citizen_id' => $this->citizen->id,
            'consular_post_id' => $this->consularPost->id,
            'department_id' => $this->department->id
        ]);

        $this->assertNotNull($card->card_number);
        $this->assertStringStartsWith('CC-' . date('Y') . '-AMB-', $card->card_number);
    }

    /** @test */
    public function it_can_be_filtered_by_status()
    {
        ConsularCard::factory()->create(['status' => 'draft']);
        ConsularCard::factory()->create(['status' => 'submitted']);
        ConsularCard::factory()->create(['status' => 'approved']);

        $draftCards = ConsularCard::byStatus('draft')->get();
        $submittedCards = ConsularCard::byStatus('submitted')->get();
        $approvedCards = ConsularCard::byStatus('approved')->get();

        $this->assertCount(1, $draftCards);
        $this->assertCount(1, $submittedCards);
        $this->assertCount(1, $approvedCards);
    }

    /** @test */
    public function it_can_filter_pending_cards()
    {
        ConsularCard::factory()->create(['status' => 'draft']);
        ConsularCard::factory()->create(['status' => 'submitted']);
        ConsularCard::factory()->create(['status' => 'approved']);
        ConsularCard::factory()->create(['status' => 'printed']);

        $pendingCards = ConsularCard::pending()->get();
        
        // Les cartes pending sont celles qui ne sont pas encore imprimées
        $this->assertCount(3, $pendingCards);
    }

    /** @test */
    public function it_can_filter_active_cards()
    {
        ConsularCard::factory()->create(['status' => 'delivered', 'expires_at' => now()->addYear()]);
        ConsularCard::factory()->create(['status' => 'delivered', 'expires_at' => now()->subYear()]);
        ConsularCard::factory()->create(['status' => 'draft']);

        $activeCards = ConsularCard::active()->get();
        
        $this->assertCount(1, $activeCards);
    }

    /** @test */
    public function it_can_filter_expired_cards()
    {
        ConsularCard::factory()->create(['status' => 'delivered', 'expires_at' => now()->addYear()]);
        ConsularCard::factory()->create(['status' => 'delivered', 'expires_at' => now()->subYear()]);
        ConsularCard::factory()->create(['status' => 'delivered', 'expires_at' => now()->subMonths(6)]);

        $expiredCards = ConsularCard::expired()->get();
        
        $this->assertCount(2, $expiredCards);
    }

    /** @test */
    public function it_has_status_display_accessor()
    {
        $card = ConsularCard::factory()->create(['status' => 'submitted']);
        
        $this->assertNotNull($card->status_display);
        $this->assertIsString($card->status_display);
    }

    /** @test */
    public function it_has_status_color_accessor()
    {
        $card = ConsularCard::factory()->create(['status' => 'approved']);
        
        $this->assertNotNull($card->status_color);
        $this->assertIsString($card->status_color);
    }

    /** @test */
    public function it_can_calculate_days_until_expiry()
    {
        $card = ConsularCard::factory()->create([
            'expires_at' => now()->addDays(30)
        ]);
        
        $this->assertEquals(30, $card->days_until_expiry);
    }

    /** @test */
    public function it_can_check_if_expired()
    {
        $expiredCard = ConsularCard::factory()->create([
            'expires_at' => now()->subDay()
        ]);
        
        $validCard = ConsularCard::factory()->create([
            'expires_at' => now()->addYear()
        ]);
        
        $this->assertTrue($expiredCard->is_expired);
        $this->assertFalse($validCard->is_expired);
    }

    /** @test */
    public function it_can_submit_card()
    {
        $card = ConsularCard::factory()->create(['status' => 'draft']);
        
        $result = $card->submit();
        
        $this->assertTrue($result);
        $this->assertEquals('submitted', $card->fresh()->status);
        $this->assertNotNull($card->fresh()->submitted_at);
    }

    /** @test */
    public function it_can_approve_card()
    {
        $card = ConsularCard::factory()->create(['status' => 'submitted']);
        
        $result = $card->approve($this->user);
        
        $this->assertTrue($result);
        $this->assertEquals('approved', $card->fresh()->status);
        $this->assertEquals($this->user->id, $card->fresh()->approved_by);
        $this->assertNotNull($card->fresh()->approved_at);
    }

    /** @test */
    public function it_can_reject_card()
    {
        $card = ConsularCard::factory()->create(['status' => 'submitted']);
        
        $result = $card->reject($this->user, 'Documents incomplets');
        
        $this->assertTrue($result);
        $this->assertEquals('rejected', $card->fresh()->status);
        $this->assertEquals($this->user->id, $card->fresh()->rejected_by);
        $this->assertEquals('Documents incomplets', $card->fresh()->rejection_reason);
        $this->assertNotNull($card->fresh()->rejected_at);
    }

    /** @test */
    public function it_can_print_card()
    {
        $card = ConsularCard::factory()->create(['status' => 'approved']);
        
        $result = $card->print($this->user);
        
        $this->assertTrue($result);
        $this->assertEquals('printed', $card->fresh()->status);
        $this->assertEquals($this->user->id, $card->fresh()->printed_by);
        $this->assertNotNull($card->fresh()->printed_at);
    }

    /** @test */
    public function it_can_deliver_card()
    {
        $card = ConsularCard::factory()->create(['status' => 'printed']);
        
        $result = $card->deliver($this->user);
        
        $this->assertTrue($result);
        $this->assertEquals('delivered', $card->fresh()->status);
        $this->assertEquals($this->user->id, $card->fresh()->delivered_by);
        $this->assertNotNull($card->fresh()->delivered_at);
    }

    /** @test */
    public function it_validates_status_transitions()
    {
        $card = ConsularCard::factory()->create(['status' => 'draft']);
        
        // Ne peut pas approuver une carte en draft
        $result = $card->approve($this->user);
        $this->assertFalse($result);
        
        // Ne peut pas imprimer une carte non approuvée
        $result = $card->print($this->user);
        $this->assertFalse($result);
        
        // Ne peut pas livrer une carte non imprimée
        $result = $card->deliver($this->user);
        $this->assertFalse($result);
    }

    /** @test */
    public function it_can_search_cards()
    {
        $citizen1 = Citizen::factory()->create(['first_name' => 'Jean', 'last_name' => 'Dupont']);
        $citizen2 = Citizen::factory()->create(['first_name' => 'Marie', 'last_name' => 'Martin']);
        
        ConsularCard::factory()->create(['citizen_id' => $citizen1->id, 'card_number' => 'CC-2025-AMB-0001']);
        ConsularCard::factory()->create(['citizen_id' => $citizen2->id, 'card_number' => 'CC-2025-AMB-0002']);
        
        $searchResults = ConsularCard::search('Jean')->get();
        $this->assertCount(1, $searchResults);
        
        $searchResults = ConsularCard::search('CC-2025-AMB-0002')->get();
        $this->assertCount(1, $searchResults);
    }

    /** @test */
    public function it_calculates_fees_correctly()
    {
        $card = ConsularCard::factory()->create([
            'card_type' => 'standard',
            'is_urgent' => false
        ]);
        
        $this->assertEquals(35.00, $card->calculateFees());
        
        $urgentCard = ConsularCard::factory()->create([
            'card_type' => 'standard',
            'is_urgent' => true
        ]);
        
        $this->assertEquals(70.00, $urgentCard->calculateFees());
    }

    /** @test */
    public function it_generates_qr_code_data()
    {
        $qrData = $this->consularCard->generateQRData();
        
        $this->assertIsArray($qrData);
        $this->assertArrayHasKey('card_number', $qrData);
        $this->assertArrayHasKey('citizen_name', $qrData);
        $this->assertArrayHasKey('expires_at', $qrData);
        $this->assertArrayHasKey('verification_url', $qrData);
    }

    /** @test */
    public function it_can_check_if_renewable()
    {
        $renewableCard = ConsularCard::factory()->create([
            'status' => 'delivered',
            'expires_at' => now()->addMonths(2) // Expire dans 2 mois
        ]);
        
        $nonRenewableCard = ConsularCard::factory()->create([
            'status' => 'delivered',
            'expires_at' => now()->addYear() // Expire dans 1 an
        ]);
        
        $this->assertTrue($renewableCard->is_renewable);
        $this->assertFalse($nonRenewableCard->is_renewable);
    }
}
