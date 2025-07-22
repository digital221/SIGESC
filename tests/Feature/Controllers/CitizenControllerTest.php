<?php

namespace Tests\Feature\Controllers;

use App\Models\Citizen;
use App\Models\Consulate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CitizenControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected Consulate $consulate;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // Create roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'consulate_staff']);

        // Create admin user
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        // Create consulate and staff
        $this->consulate = Consulate::factory()->create();
        $this->staff = User::factory()->create(['consulate_id' => $this->consulate->id]);
        $this->staff->assignRole('consulate_staff');
    }

    public function test_admin_can_view_citizens_list()
    {
        Citizen::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)
            ->getJson('/api/citizens');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'first_name',
                        'last_name',
                        'citizen_code',
                        'consulate' => [
                            'id',
                            'name'
                        ]
                    ]
                ]
            ]);
    }

    public function test_staff_can_only_view_their_consulate_citizens()
    {
        Citizen::factory()->count(2)->create(['consulate_id' => $this->consulate->id]);
        Citizen::factory()->count(3)->create();

        $response = $this->actingAs($this->staff)
            ->getJson('/api/citizens');

        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data'));
    }

    public function test_admin_can_create_citizen()
    {
        $data = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'passport_number' => 'P123456',
            'consulate_id' => $this->consulate->id,
            'email' => 'john.doe@example.com',
            'phone' => '+1234567890'
        ];
        $photo = UploadedFile::fake()->image('photo.jpg');
        $signature = UploadedFile::fake()->image('signature.jpg');

        $response = $this->actingAs($this->admin)
            ->postJson('/api/citizens', array_merge($data, [
                'photo' => $photo,
                'signature' => $signature
            ]));

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'first_name',
                    'last_name',
                    'citizen_code',
                    'photo_url',
                    'signature_url'
                ]
            ]);

        $this->assertDatabaseHas('citizens', [
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'passport_number' => $data['passport_number']
        ]);

        Storage::disk('public')->assertExists('citizens/photos/' . $photo->hashName());
        Storage::disk('public')->assertExists('citizens/signatures/' . $signature->hashName());
    }

    public function test_staff_can_create_citizen_for_their_consulate()
    {
        $data = [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'passport_number' => 'P789012',
            'consulate_id' => $this->consulate->id,
            'email' => 'jane.smith@example.com',
            'phone' => '+0987654321'
        ];

        $response = $this->actingAs($this->staff)
            ->postJson('/api/citizens', $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('citizens', [
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'consulate_id' => $this->consulate->id
        ]);
    }

    public function test_staff_cannot_create_citizen_for_other_consulate()
    {
        $otherConsulate = Consulate::factory()->create();
        $data = [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'passport_number' => 'P789012',
            'consulate_id' => $otherConsulate->id
        ];

        $response = $this->actingAs($this->staff)
            ->postJson('/api/citizens', $data);

        $response->assertStatus(403);
    }

    public function test_admin_can_update_citizen()
    {
        $citizen = Citizen::factory()->create();
        $data = [
            'first_name' => 'Updated',
            'last_name' => 'Name'
        ];
        $photo = UploadedFile::fake()->image('new_photo.jpg');

        $response = $this->actingAs($this->admin)
            ->putJson("/api/citizens/{$citizen->id}", array_merge($data, [
                'photo' => $photo
            ]));

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name']
                ]
            ]);

        Storage::disk('public')->assertExists('citizens/photos/' . $photo->hashName());
    }

    public function test_staff_can_update_citizen_from_their_consulate()
    {
        $citizen = Citizen::factory()->create(['consulate_id' => $this->consulate->id]);
        $data = [
            'first_name' => 'Updated',
            'last_name' => 'Name'
        ];

        $response = $this->actingAs($this->staff)
            ->putJson("/api/citizens/{$citizen->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('citizens', [
            'id' => $citizen->id,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name']
        ]);
    }

    public function test_staff_cannot_update_citizen_from_other_consulate()
    {
        $otherConsulate = Consulate::factory()->create();
        $citizen = Citizen::factory()->create(['consulate_id' => $otherConsulate->id]);
        $data = [
            'first_name' => 'Updated',
            'last_name' => 'Name'
        ];

        $response = $this->actingAs($this->staff)
            ->putJson("/api/citizens/{$citizen->id}", $data);

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_citizen()
    {
        $citizen = Citizen::factory()->create();

        $response = $this->actingAs($this->admin)
            ->deleteJson("/api/citizens/{$citizen->id}");

        $response->assertStatus(204);
        $this->assertSoftDeleted('citizens', ['id' => $citizen->id]);
    }

    public function test_staff_can_delete_citizen_from_their_consulate()
    {
        $citizen = Citizen::factory()->create(['consulate_id' => $this->consulate->id]);

        $response = $this->actingAs($this->staff)
            ->deleteJson("/api/citizens/{$citizen->id}");

        $response->assertStatus(204);
        $this->assertSoftDeleted('citizens', ['id' => $citizen->id]);
    }

    public function test_staff_cannot_delete_citizen_from_other_consulate()
    {
        $otherConsulate = Consulate::factory()->create();
        $citizen = Citizen::factory()->create(['consulate_id' => $otherConsulate->id]);

        $response = $this->actingAs($this->staff)
            ->deleteJson("/api/citizens/{$citizen->id}");

        $response->assertStatus(403);
    }

    public function test_admin_can_toggle_citizen_status()
    {
        $citizen = Citizen::factory()->create(['is_active' => true]);

        $response = $this->actingAs($this->admin)
            ->patchJson("/api/citizens/{$citizen->id}/toggle-status");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'is_active' => false
                ]
            ]);
    }

    public function test_staff_can_toggle_citizen_status_from_their_consulate()
    {
        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id,
            'is_active' => true
        ]);

        $response = $this->actingAs($this->staff)
            ->patchJson("/api/citizens/{$citizen->id}/toggle-status");

        $response->assertStatus(200);
        $this->assertDatabaseHas('citizens', [
            'id' => $citizen->id,
            'is_active' => false
        ]);
    }

    public function test_staff_cannot_toggle_citizen_status_from_other_consulate()
    {
        $otherConsulate = Consulate::factory()->create();
        $citizen = Citizen::factory()->create([
            'consulate_id' => $otherConsulate->id,
            'is_active' => true
        ]);

        $response = $this->actingAs($this->staff)
            ->patchJson("/api/citizens/{$citizen->id}/toggle-status");

        $response->assertStatus(403);
    }
}
