<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ConsularCertificate extends Model
{
    protected $fillable = [
        'application_number',
        'certificate_number',
        'certificate_type',
        'citizen_id',
        'applicant_first_name',
        'applicant_last_name',
        'applicant_email',
        'applicant_phone',
        'applicant_birth_date',
        'applicant_birth_place',
        'applicant_nationality',
        'applicant_address',
        'specific_data',
        'purpose',
        'destination_country',
        'usage_description',
        'status',
        'base_fee',
        'urgency_fee',
        'translation_fee',
        'total_fee',
        'is_urgent',
        'needs_translation',
        'payment_status',
        'payment_method',
        'payment_reference',
        'payment_date',
        'required_documents',
        'uploaded_documents',
        'applicant_signature',
        'signature_date',
        'delivery_method',
        'delivery_address',
        'tracking_number',
        'delivery_date',
        'valid_from',
        'valid_until',
        'is_permanent',
        'department_id',
        'consular_post_id',
        'created_by',
        'updated_by',
        'metadata',
        'notes',
        'is_active',
        'submitted_at',
        'reviewed_at',
        'approved_at',
        'issued_at',
        'collected_at',
        'rejected_at',
        'reviewed_by',
        'approved_by',
        'issued_by',
        'review_notes',
        'rejection_reason'
    ];

    protected $casts = [
        'specific_data' => 'array',
        'required_documents' => 'array',
        'uploaded_documents' => 'array',
        'metadata' => 'array',
        'applicant_birth_date' => 'date',
        'payment_date' => 'datetime',
        'signature_date' => 'datetime',
        'delivery_date' => 'datetime',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'issued_at' => 'datetime',
        'collected_at' => 'datetime',
        'rejected_at' => 'datetime',
        'is_urgent' => 'boolean',
        'needs_translation' => 'boolean',
        'is_permanent' => 'boolean',
        'is_active' => 'boolean',
        'base_fee' => 'decimal:2',
        'urgency_fee' => 'decimal:2',
        'translation_fee' => 'decimal:2',
        'total_fee' => 'decimal:2'
    ];

    // Relations
    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function consularPost(): BelongsTo
    {
        return $this->belongsTo(ConsularPost::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    // Scopes
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByCertificateType(Builder $query, string $type): Builder
    {
        return $query->where('certificate_type', $type);
    }

    public function scopeByConsularPost(Builder $query, int $postId): Builder
    {
        return $query->where('consular_post_id', $postId);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereIn('status', ['draft', 'submitted', 'under_review']);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function scopeIssued(Builder $query): Builder
    {
        return $query->where('status', 'issued');
    }

    public function scopeCollected(Builder $query): Builder
    {
        return $query->where('status', 'collected');
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', 'rejected');
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->where('is_urgent', true);
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('valid_until', '<', now())
                    ->where('is_permanent', false);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Accesseurs
    public function getFullNameAttribute(): string
    {
        return $this->applicant_first_name . ' ' . $this->applicant_last_name;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Brouillon',
            'submitted' => 'Soumis',
            'under_review' => 'En examen',
            'approved' => 'Approuvé',
            'issued' => 'Émis',
            'collected' => 'Collecté',
            'rejected' => 'Rejeté',
            'cancelled' => 'Annulé',
            default => 'Inconnu'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'secondary',
            'submitted' => 'info',
            'under_review' => 'warning',
            'approved' => 'success',
            'issued' => 'primary',
            'collected' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'dark',
            default => 'secondary'
        };
    }

    public function getCertificateTypeLabelAttribute(): string
    {
        return match($this->certificate_type) {
            'life_certificate' => 'Certificat de vie',
            'residence_certificate' => 'Certificat de résidence',
            'celibacy_certificate' => 'Certificat de célibat',
            'nationality_certificate' => 'Certificat de nationalité',
            'custom_certificate' => 'Certificat de coutume',
            'non_registration_certificate' => 'Certificat de non-inscription',
            'signature_certificate' => 'Certificat de signature',
            'medical_certificate' => 'Certificat médical consulaire',
            default => 'Type inconnu'
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match($this->payment_status) {
            'pending' => 'En attente',
            'paid' => 'Payé',
            'refunded' => 'Remboursé',
            default => 'Inconnu'
        };
    }

    // Méthodes métier
    public function generateApplicationNumber(): string
    {
        $year = now()->year;
        $post = $this->consularPost ? strtoupper(substr($this->consularPost->code, 0, 3)) : 'AMB';
        
        $lastNumber = static::where('application_number', 'like', "CERT-{$year}-{$post}-%")
                           ->orderBy('application_number', 'desc')
                           ->first();
        
        $nextNumber = 1;
        if ($lastNumber) {
            $parts = explode('-', $lastNumber->application_number);
            $nextNumber = intval(end($parts)) + 1;
        }
        
        return sprintf('CERT-%d-%s-%04d', $year, $post, $nextNumber);
    }

    public function generateCertificateNumber(): string
    {
        $year = now()->year;
        $typeCode = strtoupper(substr($this->certificate_type, 0, 3));
        $post = $this->consularPost ? strtoupper(substr($this->consularPost->code, 0, 3)) : 'AMB';
        
        $lastNumber = static::whereNotNull('certificate_number')
                           ->where('certificate_number', 'like', "{$typeCode}-{$year}-{$post}-%")
                           ->orderBy('certificate_number', 'desc')
                           ->first();
        
        $nextNumber = 1;
        if ($lastNumber) {
            $parts = explode('-', $lastNumber->certificate_number);
            $nextNumber = intval(end($parts)) + 1;
        }
        
        return sprintf('%s-%d-%s-%04d', $typeCode, $year, $post, $nextNumber);
    }

    public function calculateFees(): void
    {
        // Frais de base selon le type de certificat
        $baseFees = [
            'life_certificate' => 15.00,
            'residence_certificate' => 20.00,
            'celibacy_certificate' => 25.00,
            'nationality_certificate' => 30.00,
            'custom_certificate' => 35.00,
            'non_registration_certificate' => 20.00,
            'signature_certificate' => 15.00,
            'medical_certificate' => 40.00
        ];
        
        $this->base_fee = $baseFees[$this->certificate_type] ?? 20.00;
        
        // Frais d'urgence
        $this->urgency_fee = $this->is_urgent ? 15.00 : 0.00;
        
        // Frais de traduction
        $this->translation_fee = $this->needs_translation ? 10.00 : 0.00;
        
        // Total
        $this->total_fee = $this->base_fee + $this->urgency_fee + $this->translation_fee;
    }

    public function getProcessingDays(): int
    {
        $processingDays = [
            'life_certificate' => 3,
            'residence_certificate' => 5,
            'celibacy_certificate' => 7,
            'nationality_certificate' => 10,
            'custom_certificate' => 15,
            'non_registration_certificate' => 5,
            'signature_certificate' => 2,
            'medical_certificate' => 7
        ];
        
        $days = $processingDays[$this->certificate_type] ?? 5;
        
        return $this->is_urgent ? max(1, intval($days / 2)) : $days;
    }

    // Actions workflow
    public function submit(): bool
    {
        if ($this->status !== 'draft') {
            return false;
        }
        
        $this->status = 'submitted';
        $this->submitted_at = now();
        
        if (!$this->application_number) {
            $this->application_number = $this->generateApplicationNumber();
        }
        
        $this->calculateFees();
        
        return $this->save();
    }

    public function review(User $user, ?string $notes = null): bool
    {
        if ($this->status !== 'submitted') {
            return false;
        }
        
        $this->status = 'under_review';
        $this->reviewed_at = now();
        $this->reviewed_by = $user->id;
        $this->review_notes = $notes;
        
        return $this->save();
    }

    public function approve(User $user, ?string $notes = null): bool
    {
        if ($this->status !== 'under_review') {
            return false;
        }
        
        $this->status = 'approved';
        $this->approved_at = now();
        $this->approved_by = $user->id;
        $this->review_notes = $notes;
        
        return $this->save();
    }

    public function reject(User $user, string $reason): bool
    {
        if (!in_array($this->status, ['submitted', 'under_review'])) {
            return false;
        }
        
        $this->status = 'rejected';
        $this->rejected_at = now();
        $this->reviewed_by = $user->id;
        $this->rejection_reason = $reason;
        
        return $this->save();
    }

    public function issue(User $user): bool
    {
        if ($this->status !== 'approved') {
            return false;
        }
        
        $this->status = 'issued';
        $this->issued_at = now();
        $this->issued_by = $user->id;
        
        if (!$this->certificate_number) {
            $this->certificate_number = $this->generateCertificateNumber();
        }
        
        // Définir la validité
        $this->valid_from = now()->toDateString();
        if (!$this->is_permanent) {
            $validityMonths = [
                'life_certificate' => 6,
                'residence_certificate' => 12,
                'celibacy_certificate' => 6,
                'nationality_certificate' => 0, // Permanent
                'custom_certificate' => 0, // Permanent
                'non_registration_certificate' => 12,
                'signature_certificate' => 12,
                'medical_certificate' => 3
            ];
            
            $months = $validityMonths[$this->certificate_type] ?? 12;
            if ($months > 0) {
                $this->valid_until = now()->addMonths($months)->toDateString();
            } else {
                $this->is_permanent = true;
            }
        }
        
        return $this->save();
    }

    public function markAsCollected(User $user): bool
    {
        if ($this->status !== 'issued') {
            return false;
        }
        
        $this->status = 'collected';
        $this->collected_at = now();
        
        return $this->save();
    }

    public function cancel(User $user, string $reason): bool
    {
        if (in_array($this->status, ['collected', 'cancelled'])) {
            return false;
        }
        
        $this->status = 'cancelled';
        $this->rejection_reason = $reason;
        
        return $this->save();
    }

    // Vérifications d'état
    public function canBeEdited(): bool
    {
        return in_array($this->status, ['draft', 'submitted']);
    }

    public function canBeSubmitted(): bool
    {
        return $this->status === 'draft' && 
               !empty($this->applicant_signature) &&
               !empty($this->purpose);
    }

    public function canBeApproved(): bool
    {
        return $this->status === 'under_review';
    }

    public function canBeRejected(): bool
    {
        return in_array($this->status, ['submitted', 'under_review']);
    }

    public function canBeIssued(): bool
    {
        return $this->status === 'approved' && $this->payment_status === 'paid';
    }

    public function canBeCollected(): bool
    {
        return $this->status === 'issued';
    }

    public function isExpired(): bool
    {
        return !$this->is_permanent && 
               $this->valid_until && 
               Carbon::parse($this->valid_until)->isPast();
    }
}
