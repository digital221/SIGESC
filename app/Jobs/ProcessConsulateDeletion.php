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

class ProcessConsulateDeletion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Consulate $consulate)
    {
    }

    public function handle(): void
    {
        try {
            // Delete logo if exists
            if ($this->consulate->logo_path) {
                $this->deleteFile($this->consulate->logo_path);
            }

            // Delete stamp if exists
            if ($this->consulate->stamp_path) {
                $this->deleteFile($this->consulate->stamp_path);
            }

            // Delete consulate directory
            $this->deleteConsulateDirectory();

            // Log to activity_logs table
            ActivityLog::create([
                'action' => 'delete',
                'model_type' => Consulate::class,
                'model_id' => $this->consulate->id,
                'description' => 'Consulate deletion processed successfully',
                'consulate_id' => $this->consulate->id,
            ]);

            Log::info('Consulate deletion processed successfully', [
                'consulate_id' => $this->consulate->id,
                'consulate_name' => $this->consulate->name,
            ]);
        } catch (\Exception $e) {
            Log::error('Error processing consulate deletion', [
                'consulate_id' => $this->consulate->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    protected function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            Log::info('Deleted file', ['path' => $path]);
        }
    }

    protected function deleteConsulateDirectory(): void
    {
        $directory = 'consulates/' . $this->consulate->id;

        if (Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->deleteDirectory($directory);
            Log::info('Deleted consulate directory', ['directory' => $directory]);
        }
    }
}
