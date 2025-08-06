<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Passport extends Model
{
    use HasFactory;

    protected $fillable = [
        'passport_number',
        'application_number',
        'citizen_id',
        'user_id',
        'document_type',
        'request_type',
        'first_name',
        'last_name',
        'birth_date',
        'birth_place',
        'gender',
        'nationality',
        'current_address',
        'current_city',
        'current_country',
        'phone',
        'email',
        'father_name',
        'mother_name',
        'old_passport_number',
        'old_passport_issue_date',
        'old_passport_expiry_date',
        'issue_date',
        'expiry_date',
        'issuing_authority',
        'status',
        'submitted_at',
        'reviewed_at',
        'approved_at',
        'printed_at',
        'collected_at',
        'fees',
        'urgent_fees',
        'total_amount',
        'is_urgent',
        'payment_status',
        'payment_method',
        'payment_reference',
        'documents',
        'notes',
        'rejection_reason',
        'created_by_type',
        'created_by_id',
        'metadata'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'old_passport_issue_date' => 'date',
        'old_passport_expiry_date' => 'date',
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'printed_at' => 'datetime',
        'collected_at' => 'datetime',
        'fees' => 'decimal:2',
        'urgent_fees' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'is_urgent' => 'boolean',
        'documents' => 'array',
        'metadata' => 'array'
    ];

    // Relations
    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdBy()
    {
        return $this->morphTo('created_by');
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByDocumentType($query, $type)
    {
        return $query->where('document_type', $type);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['draft', 'submitted', 'under_review', 'documents_required']);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now())
                    ->whereNotNull('expiry_date');
    }

    public function scopeUrgent($query)
    {
        return $query->where('is_urgent', true);
    }

    // Accesseurs
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'draft' => 'Brouillon',
            'submitted' => 'Soumis',
            'under_review' => 'En examen',
            'documents_required' => 'Documents requis',
            'approved' => 'Approuvé',
            'printed' => 'Imprimé',
            'ready_for_collection' => 'Prêt pour collecte',
            'collected' => 'Collecté',
            'rejected' => 'Rejeté',
            'cancelled' => 'Annulé'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'draft' => 'secondary',
            'submitted' => 'info',
            'under_review' => 'warning',
            'documents_required' => 'warning',
            'approved' => 'success',
            'printed' => 'primary',
            'ready_for_collection' => 'success',
            'collected' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'dark'
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    public function getDocumentTypeLabelAttribute()
    {
        return $this->document_type === 'passport' ? 'Passeport' : 'Carte d\'identité';
    }

    public function getRequestTypeLabelAttribute()
    {
        $labels = [
            'new' => 'Nouveau',
            'renewal' => 'Renouvellement',
            'replacement' => 'Remplacement',
            'correction' => 'Correction'
        ];

        return $labels[$this->request_type] ?? $this->request_type;
    }

    public function getIsExpiredAttribute()
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function getDaysUntilExpiryAttribute()
    {
        if (!$this->expiry_date) {
            return null;
        }

        return now()->diffInDays($this->expiry_date, false);
    }

    // Méthodes métier
    public static function generateApplicationNumber()
    {
        $year = date('Y');
        $prefix = 'PASS';
        $lastNumber = self::where('application_number', 'like', "{$prefix}-{$year}-%")
                         ->orderBy('id', 'desc')
                         ->first();

        if ($lastNumber) {
            $lastNum = (int) substr($lastNumber->application_number, -4);
            $newNum = str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNum = '0001';
        }

        return "{$prefix}-{$year}-AMB-{$newNum}";
    }

    public static function generatePassportNumber()
    {
        $year = date('Y');
        $prefix = 'SN';
        $lastNumber = self::where('passport_number', 'like', "{$prefix}{$year}%")
                         ->orderBy('id', 'desc')
                         ->first();

        if ($lastNumber) {
            $lastNum = (int) substr($lastNumber->passport_number, -6);
            $newNum = str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $newNum = '000001';
        }

        return "{$prefix}{$year}{$newNum}";
    }

    public function calculateFees()
    {
        $baseFees = [
            'passport' => [
                'new' => 75.00,
                'renewal' => 75.00,
                'replacement' => 85.00,
                'correction' => 50.00
            ],
            'national_id' => [
                'new' => 25.00,
                'renewal' => 25.00,
                'replacement' => 35.00,
                'correction' => 20.00
            ]
        ];

        $this->fees = $baseFees[$this->document_type][$this->request_type] ?? 0;
        $this->urgent_fees = $this->is_urgent ? 30.00 : 0;
        $this->total_amount = $this->fees + $this->urgent_fees;

        return $this->total_amount;
    }

    public function submit()
    {
        $this->status = 'submitted';
        $this->submitted_at = now();
        $this->save();
    }

    public function approve($userId = null)
    {
        $this->status = 'approved';
        $this->approved_at = now();
        if ($userId) {
            $this->user_id = $userId;
        }
        $this->save();
    }

    public function reject($reason, $userId = null)
    {
        $this->status = 'rejected';
        $this->rejection_reason = $reason;
        $this->reviewed_at = now();
        if ($userId) {
            $this->user_id = $userId;
        }
        $this->save();
    }

    public function markAsPrinted()
    {
        $this->status = 'printed';
        $this->printed_at = now();
        $this->save();
    }

    public function markAsCollected()
    {
        $this->status = 'collected';
        $this->collected_at = now();
        $this->save();
    }
}
