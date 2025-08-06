<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class VisaApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_number', 'visa_type', 'visa_category', 'duration_days',
        'intended_arrival_date', 'intended_departure_date',
        'applicant_first_name', 'applicant_last_name', 'applicant_maiden_name',
        'applicant_birth_date', 'applicant_birth_place', 'applicant_nationality',
        'applicant_gender', 'applicant_passport_number', 'applicant_passport_issue_date',
        'applicant_passport_expiry_date', 'applicant_passport_issuing_authority',
        'applicant_address', 'applicant_city', 'applicant_postal_code',
        'applicant_country', 'applicant_phone', 'applicant_email',
        'applicant_profession', 'applicant_employer', 'applicant_employer_address',
        'applicant_employer_phone', 'destination_country', 'destination_address',
        'travel_purpose', 'travel_details', 'estimated_expenses', 'financial_support',
        'sponsor_name', 'sponsor_address', 'sponsor_phone', 'sponsor_email',
        'sponsor_relationship', 'required_documents', 'submitted_documents',
        'document_paths', 'status', 'status_notes', 'interview_date', 'interview_notes',
        'decision', 'decision_reason', 'visa_issue_date', 'visa_expiry_date',
        'visa_number', 'visa_entries', 'application_fee', 'processing_fee',
        'total_amount', 'payment_status', 'payment_method', 'payment_reference',
        'payment_date', 'delivery_method', 'delivery_address', 'delivered_at',
        'delivered_to', 'delivery_notes', 'consular_card_number', 'citizen_id',
        'department_id', 'consular_post_id', 'created_by', 'reviewed_by',
        'approved_by', 'reviewed_at', 'approved_at', 'primary_language',
        'secondary_language', 'metadata'
    ];

    protected $casts = [
        'intended_arrival_date' => 'date',
        'intended_departure_date' => 'date',
        'applicant_birth_date' => 'date',
        'applicant_passport_issue_date' => 'date',
        'applicant_passport_expiry_date' => 'date',
        'interview_date' => 'datetime',
        'visa_issue_date' => 'date',
        'visa_expiry_date' => 'date',
        'payment_date' => 'datetime',
        'delivered_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'required_documents' => 'array',
        'submitted_documents' => 'array',
        'document_paths' => 'array',
        'travel_details' => 'array',
        'metadata' => 'array',
        'application_fee' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'estimated_expenses' => 'decimal:2',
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Accesseurs
    public function getFullApplicantNameAttribute(): string
    {
        return trim($this->applicant_first_name . ' ' . $this->applicant_last_name);
    }

    public function getStatusDisplayAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Brouillon',
            'submitted' => 'Soumis',
            'under_review' => 'En examen',
            'additional_docs_required' => 'Documents requis',
            'interview_scheduled' => 'Entretien programmé',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'issued' => 'Visa émis',
            'collected' => 'Récupéré',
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
            'additional_docs_required' => 'danger',
            'interview_scheduled' => 'primary',
            'approved' => 'success',
            'rejected' => 'danger',
            'issued' => 'success',
            'collected' => 'dark',
            'cancelled' => 'secondary',
            default => 'secondary'
        };
    }

    public function getVisaTypeDisplayAttribute(): string
    {
        return match($this->visa_type) {
            'tourist' => 'Tourisme',
            'business' => 'Affaires',
            'family' => 'Visite familiale',
            'student' => 'Études',
            'work' => 'Travail',
            'transit' => 'Transit',
            'medical' => 'Médical',
            'diplomatic' => 'Diplomatique',
            'official' => 'Officiel',
            'other' => 'Autre',
            default => 'Non spécifié'
        };
    }

    public function getVisaCategoryDisplayAttribute(): string
    {
        return match($this->visa_category) {
            'short_stay' => 'Court séjour',
            'long_stay' => 'Long séjour',
            'multiple_entry' => 'Entrées multiples',
            default => 'Non spécifié'
        };
    }

    // Scopes
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByVisaType(Builder $query, string $type): Builder
    {
        return $query->where('visa_type', $type);
    }

    public function scopeByConsularPost(Builder $query, int $postId): Builder
    {
        return $query->where('consular_post_id', $postId);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereIn('status', ['submitted', 'under_review', 'additional_docs_required', 'interview_scheduled']);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->whereIn('status', ['approved', 'issued', 'collected']);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', 'rejected');
    }

    // Méthodes métier
    public function generateApplicationNumber(): string
    {
        $post = $this->consularPost;
        $year = date('Y');
        $postCode = $post ? strtoupper(substr($post->code, 0, 3)) : 'GEN';
        
        $lastNumber = static::where('consular_post_id', $this->consular_post_id)
            ->whereYear('created_at', $year)
            ->max('id') ?? 0;
        
        return "VIS-{$year}-{$postCode}-" . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }

    public function canBeReviewed(): bool
    {
        return $this->status === 'submitted';
    }

    public function canBeApproved(): bool
    {
        return $this->status === 'under_review';
    }

    public function canBeRejected(): bool
    {
        return in_array($this->status, ['submitted', 'under_review']);
    }

    public function canScheduleInterview(): bool
    {
        return in_array($this->status, ['submitted', 'under_review']);
    }

    public function canBeIssued(): bool
    {
        return $this->status === 'approved';
    }

    public function canBeCollected(): bool
    {
        return $this->status === 'issued';
    }

    // Actions métier
    public function review(User $user, ?string $notes = null): self
    {
        if (!$this->canBeReviewed()) {
            throw new \Exception('Cette demande ne peut pas être examinée dans son état actuel');
        }

        $this->update([
            'status' => 'under_review',
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
            'status_notes' => $notes
        ]);

        return $this;
    }

    public function approve(User $user, ?string $reason = null): self
    {
        if (!$this->canBeApproved()) {
            throw new \Exception('Cette demande ne peut pas être approuvée dans son état actuel');
        }

        $this->update([
            'status' => 'approved',
            'decision' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
            'decision_reason' => $reason
        ]);

        return $this;
    }

    public function reject(User $user, string $reason): self
    {
        if (!$this->canBeRejected()) {
            throw new \Exception('Cette demande ne peut pas être rejetée dans son état actuel');
        }

        $this->update([
            'status' => 'rejected',
            'decision' => 'rejected',
            'approved_by' => $user->id,
            'approved_at' => now(),
            'decision_reason' => $reason
        ]);

        return $this;
    }

    public function scheduleInterview(Carbon $date, ?string $notes = null): self
    {
        if (!$this->canScheduleInterview()) {
            throw new \Exception('Un entretien ne peut pas être programmé pour cette demande');
        }

        $this->update([
            'status' => 'interview_scheduled',
            'interview_date' => $date,
            'interview_notes' => $notes
        ]);

        return $this;
    }

    public function issue(string $visaNumber, Carbon $expiryDate, int $entries = 1): self
    {
        if (!$this->canBeIssued()) {
            throw new \Exception('Le visa ne peut pas être émis pour cette demande');
        }

        $this->update([
            'status' => 'issued',
            'visa_number' => $visaNumber,
            'visa_issue_date' => now(),
            'visa_expiry_date' => $expiryDate,
            'visa_entries' => $entries
        ]);

        return $this;
    }

    public function collect(string $collectedBy, ?string $notes = null): self
    {
        if (!$this->canBeCollected()) {
            throw new \Exception('Le visa ne peut pas être récupéré pour cette demande');
        }

        $this->update([
            'status' => 'collected',
            'delivered_at' => now(),
            'delivered_to' => $collectedBy,
            'delivery_notes' => $notes
        ]);

        return $this;
    }

    // Boot method pour générer automatiquement le numéro
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->application_number)) {
                $model->application_number = $model->generateApplicationNumber();
            }
            if (empty($model->created_by)) {
                $model->created_by = Auth::id();
            }
        });
    }
}
