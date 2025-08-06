<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Legalization extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_number',
        'legalization_type',
        'document_category',
        'applicant_first_name',
        'applicant_last_name',
        'applicant_birth_date',
        'applicant_birth_place',
        'applicant_nationality',
        'applicant_gender',
        'applicant_id_number',
        'applicant_passport_number',
        'applicant_address',
        'applicant_city',
        'applicant_country',
        'applicant_postal_code',
        'applicant_phone',
        'applicant_email',
        'document_title',
        'document_description',
        'document_issuing_authority',
        'document_issue_date',
        'document_language',
        'translation_required',
        'translation_target_language',
        'number_of_copies',
        'intended_use',
        'destination_country',
        'additional_notes',
        'status',
        'submitted_at',
        'document_received_at',
        'review_started_at',
        'legalized_at',
        'completed_at',
        'review_notes',
        'rejection_reason',
        'legalization_reference',
        'required_documents',
        'submitted_documents',
        'base_fee',
        'translation_fee',
        'urgency_fee',
        'total_amount',
        'payment_status',
        'payment_method',
        'payment_reference',
        'payment_date',
        'delivery_method',
        'delivery_address',
        'tracking_number',
        'delivery_date',
        'is_urgent',
        'priority_level',
        'requested_completion_date',
        'citizen_id',
        'department_id',
        'consular_post_id',
        'created_by',
        'assigned_to',
        'reviewed_by',
        'legalized_by',
        'primary_language',
        'metadata'
    ];

    protected $casts = [
        'applicant_birth_date' => 'date',
        'document_issue_date' => 'date',
        'translation_required' => 'boolean',
        'number_of_copies' => 'integer',
        'submitted_at' => 'datetime',
        'document_received_at' => 'datetime',
        'review_started_at' => 'datetime',
        'legalized_at' => 'datetime',
        'completed_at' => 'datetime',
        'required_documents' => 'array',
        'submitted_documents' => 'array',
        'base_fee' => 'decimal:2',
        'translation_fee' => 'decimal:2',
        'urgency_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'delivery_date' => 'datetime',
        'is_urgent' => 'boolean',
        'requested_completion_date' => 'date',
        'metadata' => 'array'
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

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function legalizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'legalized_by');
    }

    // Accessors
    public function getStatusDisplayAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Brouillon',
            'submitted' => 'Soumis',
            'document_received' => 'Document reçu',
            'under_review' => 'En examen',
            'translation_in_progress' => 'Traduction en cours',
            'ready_for_legalization' => 'Prêt pour légalisation',
            'legalized' => 'Légalisé',
            'ready_for_collection' => 'Prêt pour collecte',
            'completed' => 'Terminé',
            'rejected' => 'Rejeté',
            'cancelled' => 'Annulé',
            default => $this->status
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'secondary',
            'submitted' => 'info',
            'document_received' => 'primary',
            'under_review' => 'warning',
            'translation_in_progress' => 'info',
            'ready_for_legalization' => 'warning',
            'legalized' => 'success',
            'ready_for_collection' => 'success',
            'completed' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'dark',
            default => 'secondary'
        };
    }

    public function getLegalizationTypeDisplayAttribute(): string
    {
        return match($this->legalization_type) {
            'apostille' => 'Apostille',
            'consular_legalization' => 'Légalisation consulaire',
            'authentication' => 'Authentification',
            'certification' => 'Certification',
            'translation_certification' => 'Certification de traduction',
            default => $this->legalization_type
        };
    }

    public function getDocumentCategoryDisplayAttribute(): string
    {
        return match($this->document_category) {
            'civil_status' => 'État civil',
            'educational' => 'Éducatif',
            'commercial' => 'Commercial',
            'judicial' => 'Judiciaire',
            'administrative' => 'Administratif',
            'medical' => 'Médical',
            'other' => 'Autre',
            default => $this->document_category
        };
    }

    public function getPriorityLevelDisplayAttribute(): string
    {
        return match($this->priority_level) {
            'normal' => 'Normal',
            'high' => 'Élevé',
            'urgent' => 'Urgent',
            default => $this->priority_level
        };
    }

    public function getFullNameAttribute(): string
    {
        return $this->applicant_first_name . ' ' . $this->applicant_last_name;
    }

    // Scopes
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByLegalizationType(Builder $query, string $type): Builder
    {
        return $query->where('legalization_type', $type);
    }

    public function scopeByDocumentCategory(Builder $query, string $category): Builder
    {
        return $query->where('document_category', $category);
    }

    public function scopeByConsularPost(Builder $query, int $consularPostId): Builder
    {
        return $query->where('consular_post_id', $consularPostId);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereIn('status', ['submitted', 'document_received', 'under_review', 'translation_in_progress', 'ready_for_legalization']);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->whereIn('status', ['completed', 'legalized', 'ready_for_collection']);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', 'rejected');
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->where('is_urgent', true);
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function($q) use ($search) {
            $q->where('application_number', 'like', "%{$search}%")
              ->orWhere('applicant_first_name', 'like', "%{$search}%")
              ->orWhere('applicant_last_name', 'like', "%{$search}%")
              ->orWhere('applicant_email', 'like', "%{$search}%")
              ->orWhere('document_title', 'like', "%{$search}%");
        });
    }

    // Business Logic Methods
    public function submit(): bool
    {
        if ($this->status !== 'draft') {
            return false;
        }

        $this->update([
            'status' => 'submitted',
            'submitted_at' => now()
        ]);

        return true;
    }

    public function receiveDocument(): bool
    {
        if ($this->status !== 'submitted') {
            return false;
        }

        $this->update([
            'status' => 'document_received',
            'document_received_at' => now()
        ]);

        return true;
    }

    public function startReview(User $reviewer): bool
    {
        if (!in_array($this->status, ['document_received'])) {
            return false;
        }

        $this->update([
            'status' => 'under_review',
            'review_started_at' => now(),
            'reviewed_by' => $reviewer->id
        ]);

        return true;
    }

    public function startTranslation(): bool
    {
        if ($this->status !== 'under_review' || !$this->translation_required) {
            return false;
        }

        $this->update([
            'status' => 'translation_in_progress'
        ]);

        return true;
    }

    public function readyForLegalization(): bool
    {
        if (!in_array($this->status, ['under_review', 'translation_in_progress'])) {
            return false;
        }

        $this->update([
            'status' => 'ready_for_legalization'
        ]);

        return true;
    }

    public function legalize(User $legalizer, string $reference = null): bool
    {
        if ($this->status !== 'ready_for_legalization') {
            return false;
        }

        $this->update([
            'status' => 'legalized',
            'legalized_at' => now(),
            'legalized_by' => $legalizer->id,
            'legalization_reference' => $reference
        ]);

        return true;
    }

    public function readyForCollection(): bool
    {
        if ($this->status !== 'legalized') {
            return false;
        }

        $this->update([
            'status' => 'ready_for_collection'
        ]);

        return true;
    }

    public function complete(): bool
    {
        if (!in_array($this->status, ['ready_for_collection', 'legalized'])) {
            return false;
        }

        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);

        return true;
    }

    public function reject(string $reason): bool
    {
        if (in_array($this->status, ['completed', 'rejected', 'cancelled'])) {
            return false;
        }

        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason
        ]);

        return true;
    }

    public function cancel(): bool
    {
        if (in_array($this->status, ['completed', 'legalized', 'ready_for_collection'])) {
            return false;
        }

        $this->update([
            'status' => 'cancelled'
        ]);

        return true;
    }

    // Boot method for auto-generating application number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($legalization) {
            if (empty($legalization->application_number)) {
                $legalization->application_number = static::generateApplicationNumber($legalization->consular_post_id);
            }
        });
    }

    private static function generateApplicationNumber(int $consularPostId): string
    {
        $consularPost = ConsularPost::find($consularPostId);
        $prefix = $consularPost ? strtoupper(substr($consularPost->code, 0, 3)) : 'LEG';
        $year = date('Y');
        
        $lastNumber = static::where('consular_post_id', $consularPostId)
            ->whereYear('created_at', $year)
            ->max('application_number');
        
        if ($lastNumber) {
            $lastSequence = (int) substr($lastNumber, -4);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }
        
        return sprintf('LEG-%s-%s-%04d', $year, $prefix, $newSequence);
    }
}
