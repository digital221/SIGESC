<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class ConsularCard extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'citizen_id',
        'template_id',
        'card_number',
        'serial_number',
        'version',
        'card_type',
        'issue_date',
        'expiry_date',
        'valid_until',
        'status',
        'qr_code_path',
        'barcode_path',
        'mrz_data',
        'signature_path',
        'consul_signature_path',
        'rejection_reason',
        'approved_by',
        'printed_by',
        'delivered_by',
        'approved_at',
        'printed_at',
        'delivered_at',
        'is_renewal',
        'renewed_from',
        'is_active',
        'submitted_by',
        'validated_by',
        'rejected_by',
        'submitted_at',
        'validated_at',
        'rejected_at',
        'notes'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'approved_at' => 'datetime',
        'printed_at' => 'datetime',
        'delivered_at' => 'datetime',
        'is_renewal' => 'boolean',
        'is_active' => 'boolean',
        'submitted_at' => 'datetime',
        'validated_at' => 'datetime',
        'rejected_at' => 'datetime'
    ];

    /**
     * Get the citizen that owns the consular card.
     */
    public function citizen()
    {
        return $this->belongsTo(Citizen::class);
    }

    /**
     * Get the template used for this card.
     */
    public function template()
    {
        return $this->belongsTo(CardTemplate::class, 'template_id');
    }

    /**
     * Get the user who approved the card.
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user who printed the card.
     */
    public function printedBy()
    {
        return $this->belongsTo(User::class, 'printed_by');
    }
    
    /**
     * Vérifie si la carte peut être imprimée en fonction de son statut
     * 
     * @return bool
     */
    public function canBePrinted()
    {
        // Les statuts qui permettent l'impression de la carte
        $printableStatuses = ['approved', 'validated', 'ready_to_print'];
        
        return in_array($this->status, $printableStatuses);
    }

    /**
     * Get the user who delivered the card.
     */
    public function deliveredBy()
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }

    /**
     * Get the original card if this is a renewal.
     */
    public function renewedFrom()
    {
        return $this->belongsTo(ConsularCard::class, 'renewed_from');
    }

    /**
     * Get the renewals of this card.
     */
    public function renewals()
    {
        return $this->hasMany(ConsularCard::class, 'renewed_from');
    }

    /**
     * Get the signature URL
     */
    public function getSignatureUrlAttribute()
    {
        return $this->signature_path ? asset('storage/' . $this->signature_path) : null;
    }

    /**
     * Get the Consul's signature URL
     */
    public function getConsulSignatureUrlAttribute()
    {
        if ($this->consul_signature_path && Storage::disk('public')->exists($this->consul_signature_path)) {
            return Storage::disk('public')->url($this->consul_signature_path);
        }
        return null;
    }
    
    /**
     * Détermine si une carte est considérée comme active
     * Une carte est active si is_active=true, n'est pas expirée et n'a pas un statut qui indique qu'elle est inactive
     *
     * @return bool
     */
    public function isActiveCard()
    {
        return $this->is_active && 
               (!$this->expiry_date || !Carbon::parse($this->expiry_date)->isPast()) &&
               !in_array($this->status, ['rejected']);
    }
    
    /**
     * Accesseur qui retourne le libellé du statut de la carte
     * Prend en compte is_active, l'expiration et le statut du workflow
     *
     * @return string
     */
    public function getStatusLabelAttribute()
    {
        if (!$this->is_active) {
            return 'Inactive';
        }
        
        if ($this->expiry_date && Carbon::parse($this->expiry_date)->isPast()) {
            return 'Expirée';
        }
        
        $statusLabels = [
            'draft' => 'Brouillon',
            'submitted' => 'Soumise',
            'supervisor_validated' => 'Validée',
            'approved' => 'Approuvée',
            'printed' => 'Imprimée',
            'delivered' => 'Livrée',
            'rejected' => 'Rejetée',
            'pending' => 'En attente',
        ];
        
        return $statusLabels[$this->status] ?? 'Inconnu';
    }
    
    /**
     * Accesseur qui retourne la classe de couleur pour le badge de statut
     * Prend en compte is_active, l'expiration et le statut du workflow
     *
     * @return string
     */
    public function getStatusColorAttribute()
    {
        if (!$this->is_active) {
            return 'secondary';
        }
        
        if ($this->expiry_date && Carbon::parse($this->expiry_date)->isPast()) {
            return 'danger';
        }
        
        $statusColors = [
            'draft' => 'info',
            'submitted' => 'warning',
            'supervisor_validated' => 'info',
            'approved' => 'success',
            'printed' => 'info',
            'delivered' => 'primary',
            'rejected' => 'danger',
            'pending' => 'warning',
        ];
        
        return $statusColors[$this->status] ?? 'secondary';
    }

    // Relations
    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function validatedBy()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function validationHistory()
    {
        return $this->hasMany(ConsularCardValidationHistory::class);
    }

    public function consulate()
    {
        return $this->belongsTo(\App\Models\Consulate::class);
    }

    // Méthodes de validation workflow
    public function submit(User $user, ?string $comment = null)
    {
        if ($this->status !== 'draft') {
            throw new \Exception('Seul un brouillon peut être soumis');
        }

        $previousStatus = $this->status;
        
        $this->update([
            'status' => 'submitted',
            'submitted_by' => $user->id,
            'submitted_at' => now()
        ]);

        $this->validationHistory()->create([
            'user_id' => $user->id,
            'action' => 'submitted',
            'comment' => $comment
        ]);

        // Envoyer les notifications
        app(\App\Services\ConsularCardNotificationService::class)
            ->notifyCardSubmitted($this, $user, $comment);

        return $this;
    }

    public function validate(User $user, ?string $comment = null)
    {
        if ($this->status !== 'submitted') {
            throw new \Exception('Seule une carte soumise peut être validée');
        }

        if (!$user->hasRole('supervisor')) {
            throw new \Exception('Seul un superviseur peut valider');
        }

        $previousStatus = $this->status;
        
        $this->update([
            'status' => 'supervisor_validated',
            'validated_by' => $user->id,
            'validated_at' => now()
        ]);

        $this->validationHistory()->create([
            'user_id' => $user->id,
            'action' => 'validated',
            'comment' => $comment
        ]);

        // Envoyer les notifications
        app(\App\Services\ConsularCardNotificationService::class)
            ->notifyCardValidated($this, $user, $comment);

        return $this;
    }

    public function approve(User $user, ?string $comment = null)
    {
        if (!in_array($this->status, ['pending', 'supervisor_validated'])) {
            throw new \Exception('Seule une carte en attente ou validée peut être approuvée');
        }

        if (!$user->hasRole('admin') && !$user->can('approve_cards')) {
            throw new \Exception('Seul un administrateur ou un utilisateur autorisé peut approuver');
        }

        $previousStatus = $this->status;
        
        $this->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now()
        ]);

        $this->validationHistory()->create([
            'user_id' => $user->id,
            'action' => 'approved',
            'comment' => $comment
        ]);

        // Envoyer les notifications
        app(\App\Services\ConsularCardNotificationService::class)
            ->notifyCardApproved($this, $user, $comment);

        return $this;
    }

    public function reject(User $user, string $reason)
    {
        if (!in_array($this->status, ['submitted', 'supervisor_validated'])) {
            throw new \Exception('Seule une carte soumise ou validée peut être rejetée');
        }

        $previousStatus = $this->status;
        
        $this->update([
            'status' => 'rejected',
            'rejected_by' => $user->id,
            'rejected_at' => now(),
            'rejection_reason' => $reason
        ]);

        $this->validationHistory()->create([
            'user_id' => $user->id,
            'action' => 'rejected',
            'comment' => $reason
        ]);

        // Envoyer les notifications
        app(\App\Services\ConsularCardNotificationService::class)
            ->notifyCardRejected($this, $user, $reason);

        return $this;
    }

    // Scopes pour le workflow
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeValidated($query)
    {
        return $query->where('status', 'supervisor_validated');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'admin_approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
    
    /**
     * Calcule la date d'expiration basée sur les paramètres système
     * 
     * @param string|null $cardType Type de carte
     * @param \Carbon\Carbon|null $issueDate Date d'émission (par défaut: aujourd'hui)
     * @return \Carbon\Carbon
     */
    public static function calculateExpiryDate($cardType = 'standard', $issueDate = null)
    {
        return \App\Services\CardValidityService::calculateExpiryDate($cardType, $issueDate);
    }
    
    /**
     * Met à jour automatiquement la date d'expiration basée sur les paramètres système
     * 
     * @return void
     */
    public function updateExpiryDateFromSettings()
    {
        $this->expiry_date = \App\Services\CardValidityService::calculateExpiryDate($this->card_type, $this->issue_date);
        $this->save();
    }
    
    /**
     * Boot method pour définir automatiquement la date d'expiration lors de la création
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($card) {
            // Si aucune date d'expiration n'est définie et que le calcul automatique est activé
            if (!$card->expiry_date && $card->issue_date && \App\Services\CardValidityService::isAutoCalculationEnabled()) {
                $card->expiry_date = \App\Services\CardValidityService::calculateExpiryDate($card->card_type, $card->issue_date);
            }
        });
        
        static::updating(function ($card) {
            // Si la date d'émission change et qu'on demande un recalcul, mettre à jour l'expiration
            if ($card->isDirty('issue_date') && request()->has('recalculate_expiry') && request('recalculate_expiry')) {
                $card->expiry_date = \App\Services\CardValidityService::calculateExpiryDate($card->card_type, $card->issue_date);
            }
        });
    }
}
