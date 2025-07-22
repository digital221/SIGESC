<?php

namespace App\Jobs;

use App\Models\ActivityLog;
use App\Models\Consulate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessConsulateUpdate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected Consulate $consulate,
        protected array $changes
    ) {
    }

    public function handle(): void
    {
        try {
            // Process logo if changed
            if (isset($this->changes['logo_path'])) {
                $this->processImage($this->consulate->logo_path);
            }

            // Process stamp if changed
            if (isset($this->changes['stamp_path'])) {
                $this->processImage($this->consulate->stamp_path);
            }

            // Clean up old files if needed
            $this->cleanupOldFiles();

            // Log to activity_logs table
            ActivityLog::create([
                'action' => 'update',
                'model_type' => Consulate::class,
                'model_id' => $this->consulate->id,
                'description' => 'Consulate update processed successfully',
                'consulate_id' => $this->consulate->id,
                'new_values' => $this->changes,
            ]);

            Log::info('Consulate update processed successfully', [
                'consulate_id' => $this->consulate->id,
                'consulate_name' => $this->consulate->name,
                'changes' => $this->changes,
            ]);
        } catch (\Exception $e) {
            Log::error('Error processing consulate update', [
                'consulate_id' => $this->consulate->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    protected function processImage(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            // Add any additional image processing logic here
            Log::info('Processing image', ['path' => $path]);
        }
    }

    protected function cleanupOldFiles(): void
    {
        // Clean up old logo if changed
        if (isset($this->changes['logo_path']) && isset($this->changes['old_logo_path'])) {
            $this->deleteFile($this->changes['old_logo_path']);
        }

        // Clean up old stamp if changed
        if (isset($this->changes['stamp_path']) && isset($this->changes['old_stamp_path'])) {
            $this->deleteFile($this->changes['old_stamp_path']);
        }
    }

    protected function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            Log::info('Deleted old file', ['path' => $path]);
        }
    }
}
