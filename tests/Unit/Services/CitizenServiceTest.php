<?php

namespace Tests\Unit\Services;

use App\Contracts\CitizenRepositoryInterface;
use App\Events\CitizenCreated;
use App\Events\CitizenDeleted;
use App\Events\CitizenStatusChanged;
use App\Events\CitizenUpdated;
use App\Models\Citizen;
use App\Models\Consulate;
use App\Services\CitizenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class CitizenServiceTest extends TestCase
{
    use RefreshDatabase;

    protected CitizenService $service;
    protected CitizenRepositoryInterface $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = Mockery::mock(CitizenRepositoryInterface::class);
        $this->service = new CitizenService($this->repository);
        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_it_can_create_citizen()
    {
        Event::fake();
        $consulate = Consulate::factory()->create();
        $data = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'passport_number' => 'P123456',
            'consulate_id' => $consulate->id
        ];
        $photo = UploadedFile::fake()->image('photo.jpg');
        $signature = UploadedFile::fake()->image('signature.jpg');

        $citizen = new Citizen($data);
        $citizen->id = 1;
        $citizen->photo_path = 'citizens/photos/test.jpg';
        $citizen->signature_path = 'citizens/signatures/test.jpg';

        $this->repository->shouldReceive('findByPassport')
            ->andReturn(null);
        $this->repository->shouldReceive('create')
            ->once()
            ->andReturn($citizen);

        $result = $this->service->create($data, $photo, $signature);

        $this->assertNotNull($result);
        $this->assertEquals($data['first_name'], $result->first_name);
        $this->assertEquals($data['last_name'], $result->last_name);
        // Check that files were stored (the exact filename is UUID-based)
        $this->assertNotNull($result->photo_path);
        $this->assertNotNull($result->signature_path);
        Event::assertDispatched(CitizenCreated::class);
    }

    public function test_it_can_update_citizen()
    {
        Event::fake();
        $citizen = Citizen::factory()->create();
        $data = [
            'first_name' => 'Jane',
            'last_name' => 'Smith'
        ];
        $photo = UploadedFile::fake()->image('new_photo.jpg');

        $this->repository->shouldReceive('update')
            ->once()
            ->with($citizen, \Mockery::type('array'))
            ->andReturn(true);

        $result = $this->service->update($citizen, $data, $photo);

        $this->assertInstanceOf(Citizen::class, $result);
        Event::assertDispatched(CitizenUpdated::class);
    }

    public function test_it_can_delete_citizen()
    {
        Event::fake();
        $citizen = Citizen::factory()->create([
            'photo_path' => 'citizens/photos/old.jpg',
            'signature_path' => 'citizens/signatures/old.jpg'
        ]);

        $this->repository->shouldReceive('delete')
            ->once()
            ->andReturn(true);

        $result = $this->service->delete($citizen);

        $this->assertTrue($result);
        Event::assertDispatched(CitizenDeleted::class);
    }

    public function test_it_can_toggle_citizen_status()
    {
        Event::fake();
        $citizen = Citizen::factory()->create(['is_active' => true]);

        $this->repository->shouldReceive('toggleStatus')
            ->once()
            ->andReturn(true);

        $result = $this->service->toggleStatus($citizen);

        $this->assertTrue($result);
        Event::assertDispatched(CitizenStatusChanged::class);
    }

    public function test_it_can_get_citizens_with_expired_passports()
    {
        $consulate = new Consulate(['name' => 'Test Consulate']);
        $citizen1 = new Citizen(['passport_expiry' => now()->subDays(1)]);
        $citizen1->consulate = $consulate;
        $citizen2 = new Citizen(['passport_expiry' => now()->subDays(2)]);
        $citizen2->consulate = $consulate;

        $expiredCitizens = \Illuminate\Database\Eloquent\Collection::make([$citizen1, $citizen2]);

        $this->repository->shouldReceive('getWithExpiredPassports')
            ->once()
            ->andReturn($expiredCitizens);

        $result = $this->service->getWithExpiredPassports();

        $this->assertCount(2, $result);
        $this->assertArrayHasKey('days_until_expiry', $result[0]);
    }

    public function test_it_can_get_citizens_with_expiring_passports()
    {
        $consulate = new Consulate(['name' => 'Test Consulate']);
        $citizen1 = new Citizen(['passport_expiry' => now()->addDays(15)]);
        $citizen1->consulate = $consulate;
        $citizen2 = new Citizen(['passport_expiry' => now()->addDays(20)]);
        $citizen2->consulate = $consulate;

        $expiringCitizens = \Illuminate\Database\Eloquent\Collection::make([$citizen1, $citizen2]);

        $this->repository->shouldReceive('getWithExpiringPassports')
            ->once()
            ->with(30)
            ->andReturn($expiringCitizens);

        $result = $this->service->getWithExpiringPassports(30);

        $this->assertCount(2, $result);
        $this->assertArrayHasKey('days_until_expiry', $result[0]);
    }

    public function test_it_can_generate_unique_citizen_code()
    {
        $firstName = 'John';
        $lastName = 'Doe';

        $this->repository->shouldReceive('findByPassport')
            ->andReturn(null);

        $code = $this->service->generateCitizenCode($firstName, $lastName);

        $this->assertIsString($code);
        $this->assertEquals(7, strlen($code));
        $this->assertEquals('DOEJ', substr($code, 0, 4));
    }
}
