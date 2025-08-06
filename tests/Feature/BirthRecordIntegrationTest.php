<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\BirthRecord;
use App\Services\BirthRecordOcrService;
use App\Services\BirthRecordPdfService;
use App\Services\BirthRecordWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class BirthRecordIntegrationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $admin;
    protected $validator;
    protected $employee;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles and permissions
        $adminRole = Role::create(['name' => 'admin']);
        $validatorRole = Role::create(['name' => 'validator']);
        $employeeRole = Role::create(['name' => 'employee']);
        
        $permissions = [
            'birth-records.view',
            'birth-records.create',
            'birth-records.edit',
            'birth-records.validate',
            'birth-records.pdf',
            'birth-records.ocr',
            'birth-records.archive'
        ];
        
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
        
        $adminRole->givePermissionTo($permissions);
        $validatorRole->givePermissionTo(['birth-records.view', 'birth-records.validate', 'birth-records.pdf']);
        $employeeRole->givePermissionTo(['birth-records.view', 'birth-records.create', 'birth-records.edit']);
        
        // Create test users
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
        
        $this->validator = User::factory()->create();
        $this->validator->assignRole('validator');
        
        $this->employee = User::factory()->create();
        $this->employee->assignRole('employee');
        
        Storage::fake('private');
    }

    /** @test */
    public function test_complete_birth_record_workflow()
    {
        // 1. Create birth record as employee
        $this->actingAs($this->employee);
        
        $birthRecordData = [
            'annee_registre' => 2023,
            'numero_registre' => 1,
            'prenom_enfant' => 'Amadou',
            'nom_enfant' => 'FALL',
            'date_naissance' => '2023-01-15',
            'sexe' => 'masculin',
            'lieu_naissance' => 'Dakar',
            'prenom_mere' => 'Fatou',
            'nom_mere' => 'DIOP',
            'prenom_pere' => 'Moussa',
            'nom_pere' => 'FALL',
            'centre' => 'Centre État Civil Dakar',
            'commune' => 'Dakar',
            'ville' => 'Dakar',
            'region' => 'Dakar'
        ];
        
        $response = $this->post(route('birth-records.store'), $birthRecordData);
        $response->assertRedirect();
        
        $birthRecord = BirthRecord::first();
        $this->assertEquals('brouillon', $birthRecord->statut);
        $this->assertEquals($this->employee->id, $birthRecord->ajoute_par);
        
        // 2. Submit for validation
        $workflowService = app(BirthRecordWorkflowService::class);
        $result = $workflowService->submitForValidation($birthRecord, $this->employee);
        
        $this->assertTrue($result['success']);
        $birthRecord->refresh();
        $this->assertEquals('soumis', $birthRecord->statut);
        
        // 3. Start review as validator
        $this->actingAs($this->validator);
        $result = $workflowService->startReview($birthRecord, $this->validator);
        
        $this->assertTrue($result['success']);
        $birthRecord->refresh();
        $this->assertEquals('en_revision', $birthRecord->statut);
        
        // 4. Validate the record
        $result = $workflowService->validate($birthRecord, $this->validator, [
            'notes' => 'Acte validé après vérification complète'
        ]);
        
        $this->assertTrue($result['success']);
        $birthRecord->refresh();
        $this->assertEquals('valide', $birthRecord->statut);
        $this->assertNotNull($birthRecord->registre_reference);
        $this->assertNotNull($birthRecord->valide_le);
        
        // 5. Generate PDF
        $pdfService = app(BirthRecordPdfService::class);
        $pdfResult = $pdfService->generateOfficialCertificate($birthRecord);
        
        $this->assertTrue($pdfResult['success']);
        $this->assertNotNull($pdfResult['qr_code']);
        $this->assertStringContains('verify/birth-record', $pdfResult['qr_code']['verification_url']);
        
        // 6. Test public verification
        $year = $birthRecord->annee_registre;
        $number = str_pad($birthRecord->numero_registre, 4, '0', STR_PAD_LEFT);
        
        $response = $this->get(route('verify.birth-record', ['year' => $year, 'number' => $number]));
        $response->assertStatus(200);
        $response->assertViewIs('content.birth-records.verify');
        $response->assertViewHas('birthRecord', $birthRecord);
    }

    /** @test */
    public function test_ocr_processing_workflow()
    {
        $this->actingAs($this->admin);
        
        // Create a fake PDF file
        $pdfFile = UploadedFile::fake()->create('test-birth-certificate.pdf', 1024, 'application/pdf');
        
        // Mock OCR service for testing
        $ocrService = $this->createMock(BirthRecordOcrService::class);
        $ocrService->method('processPdfDocument')->willReturn([
            'success' => true,
            'confidence' => 85.5,
            'pages_processed' => 1,
            'extraction_method' => 'tesseract',
            'structured_data' => [
                'prenom_enfant' => 'Amadou',
                'nom_enfant' => 'FALL',
                'date_naissance' => '2023-01-15',
                'sexe' => 'masculin',
                'lieu_naissance' => 'Dakar',
                'prenom_mere' => 'Fatou',
                'nom_mere' => 'DIOP'
            ],
            'raw_text' => 'Sample extracted text from PDF...'
        ]);
        
        $this->app->instance(BirthRecordOcrService::class, $ocrService);
        
        // Test OCR processing
        $response = $this->post(route('birth-records.ocr.process-pdf'), [
            'pdf_file' => $pdfFile,
            'confidence_threshold' => 80
        ]);
        
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'confidence' => 85.5,
                'structured_data' => [
                    'prenom_enfant' => 'Amadou',
                    'nom_enfant' => 'FALL'
                ]
            ]
        ]);
    }

    /** @test */
    public function test_bulk_validation_workflow()
    {
        $this->actingAs($this->admin);
        
        // Create multiple birth records
        $birthRecords = BirthRecord::factory()->count(5)->create([
            'statut' => 'soumis',
            'soumis_le' => now(),
            'soumis_par' => $this->employee->id
        ]);
        
        $workflowService = app(BirthRecordWorkflowService::class);
        
        // Test bulk validation
        $result = $workflowService->bulkValidate(
            $birthRecords->pluck('id')->toArray(),
            $this->validator,
            ['notes' => 'Validation en masse']
        );
        
        $this->assertTrue($result['success']);
        $this->assertEquals(5, $result['summary']['success_count']);
        $this->assertEquals(0, $result['summary']['error_count']);
        
        // Verify all records are validated
        foreach ($birthRecords as $record) {
            $record->refresh();
            $this->assertEquals('valide', $record->statut);
            $this->assertNotNull($record->registre_reference);
        }
    }

    /** @test */
    public function test_pdf_generation_and_download()
    {
        $this->actingAs($this->validator);
        
        $birthRecord = BirthRecord::factory()->create([
            'statut' => 'valide',
            'valide_le' => now(),
            'valide_par' => $this->validator->id
        ]);
        
        // Test official certificate generation
        $response = $this->post(route('birth-records.pdf.generate-official', $birthRecord), [
            'watermark' => 'ORIGINAL',
            'include_parents' => true
        ]);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $birthRecord->refresh();
        $this->assertNotNull($birthRecord->pdf_generated_at);
        $this->assertNotNull($birthRecord->pdf_path);
        
        // Test PDF download
        $response = $this->get(route('birth-records.pdf.download', $birthRecord));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        
        // Test extract generation
        $response = $this->post(route('birth-records.pdf.generate-extract', $birthRecord), [
            'copy_number' => 1
        ]);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    /** @test */
    public function test_batch_pdf_generation()
    {
        $this->actingAs($this->admin);
        
        $birthRecords = BirthRecord::factory()->count(3)->create([
            'statut' => 'valide',
            'valide_le' => now(),
            'valide_par' => $this->validator->id
        ]);
        
        $response = $this->post(route('birth-records.pdf.batch-generate'), [
            'birth_record_ids' => $birthRecords->pluck('id')->toArray(),
            'type' => 'official',
            'create_archive' => true
        ]);
        
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'summary' => [
                'total' => 3,
                'success_count' => 3,
                'error_count' => 0
            ]
        ]);
        
        $responseData = $response->json();
        $this->assertArrayHasKey('archive', $responseData);
        $this->assertEquals(3, $responseData['archive']['file_count']);
    }

    /** @test */
    public function test_workflow_permissions()
    {
        $birthRecord = BirthRecord::factory()->create(['statut' => 'soumis']);
        
        // Test employee cannot validate
        $this->actingAs($this->employee);
        $response = $this->post(route('birth-records.validate', $birthRecord));
        $response->assertStatus(403);
        
        // Test validator can validate
        $this->actingAs($this->validator);
        $response = $this->post(route('birth-records.validate', $birthRecord), [
            'notes' => 'Validation test'
        ]);
        $response->assertStatus(200);
        
        $birthRecord->refresh();
        $this->assertEquals('valide', $birthRecord->statut);
    }

    /** @test */
    public function test_qr_code_verification()
    {
        $birthRecord = BirthRecord::factory()->create([
            'statut' => 'valide',
            'annee_registre' => 2023,
            'numero_registre' => 1
        ]);
        
        // Test successful verification
        $response = $this->get(route('verify.birth-record', [
            'year' => 2023,
            'number' => '0001'
        ]));
        
        $response->assertStatus(200);
        $response->assertViewIs('content.birth-records.verify');
        $response->assertViewHas('birthRecord');
        
        // Test failed verification
        $response = $this->get(route('verify.birth-record', [
            'year' => 2023,
            'number' => '9999'
        ]));
        
        $response->assertStatus(404);
        $response->assertViewIs('content.birth-records.verify-error');
    }

    /** @test */
    public function test_dashboard_statistics()
    {
        $this->actingAs($this->admin);
        
        // Create test data
        BirthRecord::factory()->count(10)->create(['statut' => 'valide']);
        BirthRecord::factory()->count(5)->create(['statut' => 'soumis']);
        BirthRecord::factory()->count(3)->create(['statut' => 'brouillon']);
        
        $response = $this->get(route('birth-records.statistics.api'));
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'general' => [
                'total',
                'validated',
                'pending',
                'draft'
            ],
            'monthly' => [
                'total',
                'validated',
                'pending',
                'rejected'
            ]
        ]);
        
        $data = $response->json();
        $this->assertEquals(18, $data['general']['total']);
        $this->assertEquals(10, $data['general']['validated']);
        $this->assertEquals(5, $data['general']['pending']);
    }

    /** @test */
    public function test_search_functionality()
    {
        $this->actingAs($this->employee);
        
        $birthRecord = BirthRecord::factory()->create([
            'prenom_enfant' => 'Amadou',
            'nom_enfant' => 'FALL',
            'statut' => 'valide'
        ]);
        
        // Test quick search
        $response = $this->post(route('birth-records.search.quick'), [
            'query' => 'Amadou FALL'
        ]);
        
        $response->assertStatus(200);
        $response->assertJsonFragment(['prenom_enfant' => 'Amadou']);
        
        // Test advanced search
        $response = $this->get(route('birth-records.search.advanced'), [
            'prenom_enfant' => 'Amadou',
            'statut' => 'valide'
        ]);
        
        $response->assertStatus(200);
    }

    /** @test */
    public function test_workflow_history_tracking()
    {
        $this->actingAs($this->admin);
        
        $birthRecord = BirthRecord::factory()->create(['statut' => 'brouillon']);
        $workflowService = app(BirthRecordWorkflowService::class);
        
        // Submit for validation
        $workflowService->submitForValidation($birthRecord, $this->employee);
        
        // Validate
        $workflowService->validate($birthRecord, $this->validator);
        
        // Archive
        $workflowService->archive($birthRecord, $this->admin);
        
        // Check workflow history
        $this->assertDatabaseHas('workflow_histories', [
            'birth_record_id' => $birthRecord->id,
            'status' => 'soumis'
        ]);
        
        $this->assertDatabaseHas('workflow_histories', [
            'birth_record_id' => $birthRecord->id,
            'status' => 'valide'
        ]);
        
        $this->assertDatabaseHas('workflow_histories', [
            'birth_record_id' => $birthRecord->id,
            'status' => 'archive'
        ]);
    }

    /** @test */
    public function test_error_handling_and_validation()
    {
        $this->actingAs($this->employee);
        
        // Test validation errors on creation
        $response = $this->post(route('birth-records.store'), []);
        $response->assertSessionHasErrors(['prenom_enfant', 'nom_enfant']);
        
        // Test invalid file upload for OCR
        $this->actingAs($this->admin);
        $invalidFile = UploadedFile::fake()->create('test.txt', 100, 'text/plain');
        
        $response = $this->post(route('birth-records.ocr.process-pdf'), [
            'pdf_file' => $invalidFile
        ]);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['pdf_file']);
    }

    /** @test */
    public function test_performance_with_large_dataset()
    {
        $this->actingAs($this->admin);
        
        // Create a larger dataset
        BirthRecord::factory()->count(100)->create();
        
        $startTime = microtime(true);
        
        // Test dashboard load time
        $response = $this->get(route('birth-records.dashboard'));
        $response->assertStatus(200);
        
        $endTime = microtime(true);
        $loadTime = $endTime - $startTime;
        
        // Assert reasonable load time (less than 2 seconds)
        $this->assertLessThan(2.0, $loadTime, 'Dashboard should load in less than 2 seconds');
        
        // Test API statistics performance
        $startTime = microtime(true);
        $response = $this->get(route('birth-records.statistics.api'));
        $response->assertStatus(200);
        $endTime = microtime(true);
        
        $apiTime = $endTime - $startTime;
        $this->assertLessThan(1.0, $apiTime, 'Statistics API should respond in less than 1 second');
    }
}
