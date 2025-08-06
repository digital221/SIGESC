<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CivilStatusRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'record_number',
        'type',
        'status',
        'citizen_id',
        'consular_card_number',
        'applicant_first_name',
        'applicant_last_name',
        'applicant_email',
        'applicant_phone',
        'applicant_address',
        'record_details',
        'event_date',
        'event_place',
        'event_country',
        'attached_documents',
        'required_documents',
        'consular_post_id',
        'department_id',
        'created_by',
        'validated_by',
        'validated_at',
        'validation_notes',
        'fees_amount',
        'payment_status',
        'payment_date',
        'payment_reference',
        'delivery_method',
        'delivery_address',
        'delivered_at',
        'delivered_to',
        'primary_language',
        'secondary_language',
    ];

    protected $casts = [
        'record_details' => 'array',
        'attached_documents' => 'array',
        'required_documents' => 'array',
        'event_date' => 'date',
        'validated_at' => 'datetime',
        'payment_date' => 'datetime',
        'delivered_at' => 'datetime',
        'fees_amount' => 'decimal:2',
    ];

    /**
     * Boot method to generate record number
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($record) {
            if (empty($record->record_number)) {
                $record->record_number = $record->generateRecordNumber();
            }
        });
    }

    /**
     * Generate unique record number
     */
    public function generateRecordNumber(): string
    {
        $prefix = match($this->type) {
            'birth' => 'NAIS',
            'marriage' => 'MAR',
            'death' => 'DEC',
            'transcription' => 'TRANS',
            default => 'EC'
        };

        $year = now()->year;
        $postCode = $this->consularPost?->code ?? 'XXX';
        $sequence = str_pad($this->getNextSequence(), 4, '0', STR_PAD_LEFT);

        return "{$prefix}-{$year}-{$postCode}-{$sequence}";
    }

    /**
     * Get next sequence number for this type and post
     */
    private function getNextSequence(): int
    {
        $lastRecord = static::where('type', $this->type)
            ->where('consular_post_id', $this->consular_post_id)
            ->whereYear('created_at', now()->year)
            ->orderBy('id', 'desc')
            ->first();

        if (!$lastRecord) {
            return 1;
        }

        $lastNumber = explode('-', $lastRecord->record_number)[3] ?? '0000';
        return intval($lastNumber) + 1;
    }

    /**
     * Relations
     */
    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function consularPost(): BelongsTo
    {
        return $this->belongsTo(ConsularPost::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    /**
     * Scopes
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['submitted', 'validated']);
    }

    public function scopeForPost($query, int $postId)
    {
        return $query->where('consular_post_id', $postId);
    }

    /**
     * Accessors
     */
    public function getFullApplicantNameAttribute(): string
    {
        return "{$this->applicant_first_name} {$this->applicant_last_name}";
    }

    public function getTypeDisplayAttribute(): string
    {
        return match($this->type) {
            'birth' => 'Déclaration de naissance',
            'marriage' => 'Acte de mariage',
            'death' => 'Acte de décès',
            'transcription' => 'Transcription d\'acte',
            default => ucfirst($this->type)
        };
    }

    public function getStatusDisplayAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Brouillon',
            'submitted' => 'Soumis',
            'validated' => 'Validé',
            'registered' => 'Enregistré',
            'delivered' => 'Livré',
            'cancelled' => 'Annulé',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'secondary',
            'submitted' => 'warning',
            'validated' => 'info',
            'registered' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Business methods
     */
    public function canBeValidated(): bool
    {
        return $this->status === 'submitted';
    }

    public function canBeDelivered(): bool
    {
        return $this->status === 'registered' && $this->payment_status === 'paid';
    }

    public function validate(User $user, ?string $notes = null): self
    {
        if (!$this->canBeValidated()) {
            throw new \Exception('Cet enregistrement ne peut pas être validé');
        }

        $this->update([
            'status' => 'validated',
            'validated_by' => $user->id,
            'validated_at' => now(),
            'validation_notes' => $notes,
        ]);

        return $this;
    }

    public function register(): self
    {
        if ($this->status !== 'validated') {
            throw new \Exception('Seul un enregistrement validé peut être enregistré');
        }

        $this->update(['status' => 'registered']);
        return $this;
    }

    public function deliver(string $deliveredTo): self
    {
        if (!$this->canBeDelivered()) {
            throw new \Exception('Cet enregistrement ne peut pas être livré');
        }

        $this->update([
            'status' => 'delivered',
            'delivered_at' => now(),
            'delivered_to' => $deliveredTo,
        ]);

        return $this;
    }
}
