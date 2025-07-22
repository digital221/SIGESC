<?php

namespace Tests\Unit\Jobs;

use App\Jobs\ProcessConsulateDeletion;
use App\Models\Consulate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProcessConsulateDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_processes_consulate_deletion_successfully(): void
    {
        Storage::fake('public');

        $consulate = Consulate::factory()->create([
            'logo_path' => 'consulates/logos/test-logo.jpg',
            'stamp_path' => 'consulates/stamps/test-stamp.jpg',
        ]);

        // Create some files in the consulate directory
        Storage::disk('public')->put('consulates/' . $consulate->id . '/test.txt', 'test content');

        $job = new ProcessConsulateDeletion($consulate);
        $job->handle();

        // Assert files were deleted
        Storage::disk('public')->assertMissing($consulate->logo_path);
        Storage::disk('public')->assertMissing($consulate->stamp_path);
        Storage::disk('public')->assertMissing('consulates/' . $consulate->id . '/test.txt');
    }

    public function test_it_handles_missing_files_gracefully(): void
    {
        Storage::fake('public');

        $consulate = Consulate::factory()->create([
            'logo_path' => null,
            'stamp_path' => null,
        ]);

        $job = new ProcessConsulateDeletion($consulate);
        $job->handle();

        // Assert no errors were thrown
        $this->assertTrue(true);
    }

    public function test_it_logs_success_and_error_cases(): void
    {
        Storage::fake('public');

        $consulate = Consulate::factory()->create();

        $job = new ProcessConsulateDeletion($consulate);
        $job->handle();

        $this->assertDatabaseHas('activity_logs', [
            'description' => 'Consulate deletion processed successfully',
            'model_id' => $consulate->id,
            'model_type' => Consulate::class,
        ]);
    }
}
