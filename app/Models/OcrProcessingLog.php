<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OcrProcessingLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'original_filename',
        'file_size',
        'file_path',
        'success',
        'confidence',
        'pages_processed',
        'extraction_method',
        'extracted_data',
        'raw_text',
        'error_message',
        'processing_time',
        'reprocessed_at'
    ];

    protected $casts = [
        'success' => 'boolean',
        'confidence' => 'decimal:2',
        'pages_processed' => 'integer',
        'file_size' => 'integer',
        'extracted_data' => 'array',
        'processing_time' => 'decimal:2',
        'reprocessed_at' => 'datetime'
    ];

    /**
     * Get the user who processed this OCR
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for successful processing
     */
    public function scopeSuccessful($query)
    {
        return $query->where('success', true);
    }

    /**
     * Scope for failed processing
     */
    public function scopeFailed($query)
    {
        return $query->where('success', false);
    }

    /**
     * Scope for high confidence results
     */
    public function scopeHighConfidence($query, $threshold = 80)
    {
        return $query->where('confidence', '>=', $threshold);
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute(): string
    {
        if (!$this->file_size) {
            return 'N/A';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 2) . ' ' . $units[$unit];
    }

    /**
     * Get confidence level as text
     */
    public function getConfidenceLevelAttribute(): string
    {
        if (!$this->confidence) {
            return 'N/A';
        }

        if ($this->confidence >= 90) {
            return 'Très élevée';
        } elseif ($this->confidence >= 80) {
            return 'Élevée';
        } elseif ($this->confidence >= 70) {
            return 'Moyenne';
        } elseif ($this->confidence >= 60) {
            return 'Faible';
        } else {
            return 'Très faible';
        }
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        if ($this->success) {
            if ($this->confidence >= 80) {
                return 'bg-success';
            } elseif ($this->confidence >= 60) {
                return 'bg-warning';
            } else {
                return 'bg-info';
            }
        } else {
            return 'bg-danger';
        }
    }

    /**
     * Get processing duration in human readable format
     */
    public function getProcessingDurationAttribute(): string
    {
        if (!$this->processing_time) {
            return 'N/A';
        }

        if ($this->processing_time < 60) {
            return round($this->processing_time, 1) . 's';
        } else {
            $minutes = floor($this->processing_time / 60);
            $seconds = $this->processing_time % 60;
            return $minutes . 'm ' . round($seconds, 1) . 's';
        }
    }
}
