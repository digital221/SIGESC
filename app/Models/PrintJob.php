<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrintJob extends Model
{
    /** @use HasFactory<\Database\Factories\PrintJobFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'consulate_id',
        'printer_id',
        'user_id',
        'name',
        'description',
        'total_cards',
        'printed_cards',
        'failed_cards',
        'status',
        'settings',
        'started_at',
        'completed_at',
        'error_message',
    ];

    protected $casts = [
        'settings' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the user that created the print job.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the printer for this job.
     */
    public function printer()
    {
        return $this->belongsTo(Printer::class);
    }

    /**
     * Get the print job items.
     */
    public function items()
    {
        return $this->hasMany(PrintJobItem::class);
    }

    /**
     * Get the progress percentage.
     */
    public function getProgressPercentageAttribute()
    {
        if ($this->total_cards == 0) {
            return 0;
        }

        return round(($this->printed_cards / $this->total_cards) * 100, 2);
    }

    /**
     * Check if the job is completed.
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Check if the job is processing.
     */
    public function isProcessing()
    {
        return $this->status === 'processing';
    }

    /**
     * Check if the job has failed.
     */
    public function hasFailed()
    {
        return $this->status === 'failed';
    }
}
