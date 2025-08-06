<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class SocialCase extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_number',
        'citizen_id',
        'consular_post_id',
        'department_id',
        'assigned_to',
        'case_type',
        'priority',
        'status',
        'title',
        'description',
        'circumstances',
        'contact_info',
        'family_situation',
        'amount_requested',
        'currency',
        'assistance_details',
        'documents_required',
        'documents_provided',
        'evaluation_notes',
        'amount_approved',
        'approval_conditions',
        'rejection_reason',
        'decision_date',
        'decided_by',
        'action_taken',
        'follow_up_actions',
        'resolution_date',
        'resolution_notes',
        'satisfaction_rating',
        'feedback',
        'metadata',
        'is_confidential',
        'requires_follow_up',
        'follow_up_date',
        'internal_notes'
    ];

    protected $casts = [
        'contact_info' => 'array',
        'family_situation' => 'array',
        'documents_required' => 'array',
        'documents_provided' => 'array',
        'follow_up_actions' => 'array',
        'metadata' => 'array',
        'amount_requested' => 'decimal:2',
        'amount_approved' => 'decimal:2',
        'decision_date' => 'datetime',
        'resolution_date' => 'datetime',
        'follow_up_date' => 'datetime',
        'is_confidential' => 'boolean',
        'requires_follow_up' => 'boolean',
        'satisfaction_rating' => 'integer'
    ];

    // Relations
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

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    // Scopes
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('case_type', $type);
    }

    public function scopeByPriority(Builder $query, string $priority): Builder
    {
        return $query->where('priority', $priority);
    }

    public function scopeAssignedTo(Builder $query, int $userId): Builder
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereIn('status', ['submitted', 'under_review']);
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->where('priority', 'urgent');
    }

    public function scopeRequiresFollowUp(Builder $query): Builder
    {
        return $query->where('requires_follow_up', true)
                    ->where('follow_up_date', '<=', now());
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', 'in_progress')
                    ->where('created_at', '<', now()->subDays(30));
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('case_number', 'like', "%{$search}%")
              ->orWhere('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhereHas('citizen', function ($citizenQuery) use ($search) {
                  $citizenQuery->where('first_name', 'like', "%{$search}%")
                              ->orWhere('last_name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
              });
        });
    }

    // Accesseurs
    public function getStatusDisplayAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Brouillon',
            'submitted' => 'Soumis',
            'under_review' => 'En examen',
            'approved' => 'Approuvé',
            'in_progress' => 'En cours',
            'completed' => 'Terminé',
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
            'in_progress' => 'primary',
            'completed' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'dark',
            default => 'secondary'
        };
    }

    public function getCaseTypeDisplayAttribute(): string
    {
        return match($this->case_type) {
            'assistance' => 'Assistance générale',
            'repatriation' => 'Rapatriement',
            'emergency_aid' => 'Aide d\'urgence',
            'social_support' => 'Soutien social',
            'medical_assistance' => 'Assistance médicale',
            'legal_aid' => 'Aide juridique',
            'family_reunification' => 'Regroupement familial',
            'other' => 'Autre',
            default => 'Non défini'
        };
    }

    public function getPriorityDisplayAttribute(): string
    {
        return match($this->priority) {
            'low' => 'Faible',
            'medium' => 'Moyenne',
            'high' => 'Élevée',
            'urgent' => 'Urgente',
            default => 'Non définie'
        };
    }

    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'low' => 'success',
            'medium' => 'info',
            'high' => 'warning',
            'urgent' => 'danger',
            default => 'secondary'
        };
    }

    public function getDaysOpenAttribute(): int
    {
        return $this->created_at->diffInDays(now());
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'in_progress' && $this->days_open > 30;
    }

    // Méthodes métier
    public static function generateCaseNumber($postCode = 'AMB'): string
    {
        $year = date('Y');
        
        $lastCase = static::where('case_number', 'like', "SC-{$year}-{$postCode}-%")
                          ->orderBy('case_number', 'desc')
                          ->first();
        
        if ($lastCase) {
            $lastNumber = (int) substr($lastCase->case_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return "SC-{$year}-{$postCode}-{$newNumber}";
    }

    public function submit(): bool
    {
        if ($this->status !== 'draft') {
            return false;
        }

        return $this->update([
            'status' => 'submitted'
        ]);
    }

    public function startReview(User $reviewer): bool
    {
        if ($this->status !== 'submitted') {
            return false;
        }

        return $this->update([
            'status' => 'under_review',
            'assigned_to' => $reviewer->id
        ]);
    }

    public function approve(User $approver, array $data = []): bool
    {
        if ($this->status !== 'under_review') {
            return false;
        }

        return $this->update([
            'status' => 'approved',
            'decided_by' => $approver->id,
            'decision_date' => now(),
            'amount_approved' => $data['amount_approved'] ?? null,
            'approval_conditions' => $data['approval_conditions'] ?? null,
            'evaluation_notes' => $data['evaluation_notes'] ?? null
        ]);
    }

    public function reject(User $rejector, string $reason): bool
    {
        if (!in_array($this->status, ['under_review', 'submitted'])) {
            return false;
        }

        return $this->update([
            'status' => 'rejected',
            'decided_by' => $rejector->id,
            'decision_date' => now(),
            'rejection_reason' => $reason
        ]);
    }

    public function startProgress(): bool
    {
        if ($this->status !== 'approved') {
            return false;
        }

        return $this->update([
            'status' => 'in_progress'
        ]);
    }

    public function complete(array $data = []): bool
    {
        if ($this->status !== 'in_progress') {
            return false;
        }

        return $this->update([
            'status' => 'completed',
            'resolution_date' => now(),
            'action_taken' => $data['action_taken'] ?? null,
            'resolution_notes' => $data['resolution_notes'] ?? null,
            'satisfaction_rating' => $data['satisfaction_rating'] ?? null,
            'feedback' => $data['feedback'] ?? null
        ]);
    }

    public function cancel(string $reason = null): bool
    {
        if (in_array($this->status, ['completed', 'cancelled'])) {
            return false;
        }

        return $this->update([
            'status' => 'cancelled',
            'internal_notes' => $reason
        ]);
    }

    public function scheduleFollowUp(Carbon $date, array $actions = []): bool
    {
        return $this->update([
            'requires_follow_up' => true,
            'follow_up_date' => $date,
            'follow_up_actions' => $actions
        ]);
    }

    // Boot method pour génération automatique du numéro
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($socialCase) {
            if (empty($socialCase->case_number)) {
                $socialCase->case_number = $socialCase->generateCaseNumber();
            }
        });
    }
}
