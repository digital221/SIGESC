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

class ProcessConsulateStatusChange implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected Consulate $consulate,
        protected bool $oldStatus
    ) {
    }

    public function handle(): void
    {
        try {
            // Update related records if needed
            $this->updateRelatedRecords();

            // Log to activity_logs table
            ActivityLog::create([
                'action' => 'status_change',
                'model_type' => Consulate::class,
                'model_id' => $this->consulate->id,
                'description' => 'Consulate status change processed successfully',
                'consulate_id' => $this->consulate->id,
                'old_values' => ['is_active' => $this->oldStatus],
                'new_values' => ['is_active' => $this->consulate->is_active],
            ]);

            // Log the status change
            Log::info('Consulate status change processed successfully', [
                'consulate_id' => $this->consulate->id,
                'consulate_name' => $this->consulate->name,
                'old_status' => $this->oldStatus,
                'new_status' => $this->consulate->is_active,
            ]);
        } catch (\Exception $e) {
            Log::error('Error processing consulate status change', [
                'consulate_id' => $this->consulate->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    protected function updateRelatedRecords(): void
    {
        if (!$this->consulate->is_active) {
            // Deactivate related records if consulate is deactivated
            $this->consulate->citizens()->update(['is_active' => false]);
            $this->consulate->consularCards()->update(['is_active' => false]);
        } else {
            // Reactivate related records if consulate is reactivated
            $this->consulate->citizens()->update(['is_active' => true]);
            $this->consulate->consularCards()->update(['is_active' => true]);
        }
    }
}
