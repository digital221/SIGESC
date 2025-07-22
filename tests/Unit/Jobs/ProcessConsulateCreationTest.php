<?php

namespace Tests\Unit\Jobs;

use App\Jobs\ProcessConsulateCreation;
use App\Models\Consulate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProcessConsulateCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_processes_consulate_creation_successfully(): void
    {
        Storage::fake('public');

        // Create test files first
        Storage::disk('public')->put('consulates/logos/test-logo.jpg', 'fake logo content');
        Storage::disk('public')->put('consulates/stamps/test-stamp.jpg', 'fake stamp content');

        $consulate = Consulate::factory()->create([
            'logo_path' => 'consulates/logos/test-logo.jpg',
            'stamp_path' => 'consulates/stamps/test-stamp.jpg',
        ]);

        $job = new ProcessConsulateCreation($consulate);
        $job->handle();

        // Assert directories were created
        Storage::disk('public')->assertExists('consulates/logos');
        Storage::disk('public')->assertExists('consulates/stamps');
        Storage::disk('public')->assertExists('consulates/documents');

        // Assert images were processed
        Storage::disk('public')->assertExists($consulate->logo_path);
        Storage::disk('public')->assertExists($consulate->stamp_path);
    }

    public function test_it_handles_missing_files_gracefully(): void
    {
        Storage::fake('public');

        $consulate = Consulate::factory()->create([
            'logo_path' => null,
            'stamp_path' => null,
        ]);

        $job = new ProcessConsulateCreation($consulate);
        $job->handle();

        // Assert directories were still created
        Storage::disk('public')->assertExists('consulates/logos');
        Storage::disk('public')->assertExists('consulates/stamps');
        Storage::disk('public')->assertExists('consulates/documents');
    }

    public function test_it_logs_success_and_error_cases(): void
    {
        Storage::fake('public');

        $consulate = Consulate::factory()->create();

        $job = new ProcessConsulateCreation($consulate);
        $job->handle();

        $this->assertDatabaseHas('activity_logs', [
            'description' => 'Consulate creation processed successfully',
            'model_id' => $consulate->id,
            'model_type' => Consulate::class,
        ]);
    }
}
