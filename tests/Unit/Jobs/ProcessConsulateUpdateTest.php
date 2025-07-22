<?php

namespace Tests\Unit\Jobs;

use App\Jobs\ProcessConsulateUpdate;
use App\Models\Consulate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProcessConsulateUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_processes_consulate_update_successfully(): void
    {
        Storage::fake('public');

        // Create test files first
        Storage::disk('public')->put('consulates/logos/old-logo.jpg', 'old logo content');
        Storage::disk('public')->put('consulates/stamps/old-stamp.jpg', 'old stamp content');
        Storage::disk('public')->put('consulates/logos/new-logo.jpg', 'new logo content');
        Storage::disk('public')->put('consulates/stamps/new-stamp.jpg', 'new stamp content');

        $consulate = Consulate::factory()->create([
            'logo_path' => 'consulates/logos/old-logo.jpg',
            'stamp_path' => 'consulates/stamps/old-stamp.jpg',
        ]);

        $changes = [
            'logo_path' => 'consulates/logos/new-logo.jpg',
            'stamp_path' => 'consulates/stamps/new-stamp.jpg',
            'old_logo_path' => $consulate->logo_path,
            'old_stamp_path' => $consulate->stamp_path,
        ];

        $job = new ProcessConsulateUpdate($consulate, $changes);
        $job->handle();

        // Assert old files were deleted
        Storage::disk('public')->assertMissing($changes['old_logo_path']);
        Storage::disk('public')->assertMissing($changes['old_stamp_path']);

        // Assert new files were processed
        Storage::disk('public')->assertExists($changes['logo_path']);
        Storage::disk('public')->assertExists($changes['stamp_path']);
    }

    public function test_it_handles_partial_updates_gracefully(): void
    {
        Storage::fake('public');

        // Create test files first
        Storage::disk('public')->put('consulates/logos/old-logo.jpg', 'old logo content');
        Storage::disk('public')->put('consulates/logos/new-logo.jpg', 'new logo content');

        $consulate = Consulate::factory()->create([
            'logo_path' => 'consulates/logos/old-logo.jpg',
            'stamp_path' => null,
        ]);

        $changes = [
            'logo_path' => 'consulates/logos/new-logo.jpg',
            'old_logo_path' => $consulate->logo_path,
        ];

        $job = new ProcessConsulateUpdate($consulate, $changes);
        $job->handle();

        // Assert old logo was deleted
        Storage::disk('public')->assertMissing($changes['old_logo_path']);

        // Assert new logo was processed
        Storage::disk('public')->assertExists($changes['logo_path']);
    }

    public function test_it_logs_success_and_error_cases(): void
    {
        Storage::fake('public');

        $consulate = Consulate::factory()->create();
        $changes = ['name' => 'Updated Name'];

        $job = new ProcessConsulateUpdate($consulate, $changes);
        $job->handle();

        $this->assertDatabaseHas('activity_logs', [
            'description' => 'Consulate update processed successfully',
            'model_id' => $consulate->id,
            'model_type' => Consulate::class,
        ]);
    }
}
