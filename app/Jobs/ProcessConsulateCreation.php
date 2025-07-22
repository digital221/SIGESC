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

class ProcessConsulateCreation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Consulate $consulate)
    {
    }

    public function handle(): void
    {
        try {
            // Process logo if exists
            if ($this->consulate->logo_path) {
                $this->processImage($this->consulate->logo_path);
            }

            // Process stamp if exists
            if ($this->consulate->stamp_path) {
                $this->processImage($this->consulate->stamp_path);
            }

            // Create necessary directories
            $this->createDirectories();

            // Log to activity_logs table
            ActivityLog::create([
                'action' => 'create',
                'model_type' => Consulate::class,
                'model_id' => $this->consulate->id,
                'description' => 'Consulate creation processed successfully',
                'consulate_id' => $this->consulate->id,
            ]);

            Log::info('Consulate creation processed successfully', [
                'consulate_id' => $this->consulate->id,
                'consulate_name' => $this->consulate->name,
            ]);
        } catch (\Exception $e) {
            Log::error('Error processing consulate creation', [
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

    protected function createDirectories(): void
    {
        $directories = [
            'consulates/logos',
            'consulates/stamps',
            'consulates/documents',
        ];

        foreach ($directories as $directory) {
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
        }
    }
}
