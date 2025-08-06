<?php

namespace App\Models\Elections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use App\Models\User;

class ElectionScrutin extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'elections';

    protected $fillable = [
        'title',
        'description',
        'type',
        'election_date',
        'start_time',
        'end_time',
        'status',
        'zones_concerned',
        'total_registered_voters',
        'total_votes_cast',
        'participation_rate',
        'results_validated',
        'validated_by',
        'validated_at',
        'settings',
        'metadata',
        'created_by',
        'is_active'
    ];

    protected $casts = [
        'election_date' => 'date',
        'start_time' => 'time',
        'end_time' => 'time',
        'zones_concerned' => 'array',
        'total_registered_voters' => 'integer',
        'total_votes_cast' => 'integer',
        'participation_rate' => 'decimal:2',
        'results_validated' => 'boolean',
        'validated_at' => 'datetime',
        'settings' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean'
    ];

    // Constantes pour les types d'élections
    const TYPE_PRESIDENTIAL = 'presidential';
    const TYPE_LEGISLATIVE = 'legislative';
    const TYPE_LOCAL = 'local';
    const TYPE_REFERENDUM = 'referendum';
    const TYPE_CONSULAR = 'consular';

    // Constantes pour les statuts
    const STATUS_DRAFT = 'draft';
    const STATUS_ACTIVE = 'active';
    const STATUS_VOTING = 'voting';
    const STATUS_COMPLETED = 'completed';
    const STATUS_VALIDATED = 'validated';
    const STATUS_CANCELLED = 'cancelled';

    // Relations
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function bureaux()
    {
        return $this->hasMany(BureauVote::class, 'scrutin_id');
    }

    public function electeurs()
    {
        return $this->hasManyThrough(Electeur::class, BureauVote::class, 'scrutin_id', 'bureau_id');
    }

    public function candidats()
    {
        return $this->hasMany(Candidat::class, 'scrutin_id')->orderBy('numero_bulletin');
    }

    public function incidents()
    {
        return $this->hasMany(IncidentElectoral::class, 'scrutin_id');
    }

    public function observateurs()
    {
        return $this->hasMany(ObservateurElectoral::class, 'scrutin_id');
    }

    public function agents()
    {
        return $this->hasMany(AgentElectoral::class, 'scrutin_id');
    }

    public function resultats()
    {
        return $this->hasMany(ResultatScrutin::class, 'scrutin_id');
    }

    public function notifications()
    {
        return $this->hasMany(NotificationElectorale::class, 'scrutin_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('election_date', '>', now());
    }

    public function scopeInProgress($query)
    {
        return $query->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_VOTING]);
    }

    public function scopeCompleted($query)
    {
        return $query->whereIn('status', [self::STATUS_COMPLETED, self::STATUS_VALIDATED]);
    }

    public function scopeByZone($query, $zone)
    {
        return $query->whereJsonContains('zones_concerned', $zone);
    }

    // Accesseurs
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            self::STATUS_DRAFT => 'Brouillon',
            self::STATUS_ACTIVE => 'Actif',
            self::STATUS_VOTING => 'Vote en cours',
            self::STATUS_COMPLETED => 'Terminé',
            self::STATUS_VALIDATED => 'Validé',
            self::STATUS_CANCELLED => 'Annulé',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_DRAFT => 'secondary',
            self::STATUS_ACTIVE => 'primary',
            self::STATUS_VOTING => 'warning',
            self::STATUS_COMPLETED => 'info',
            self::STATUS_VALIDATED => 'success',
            self::STATUS_CANCELLED => 'danger',
            default => 'secondary'
        };
    }

    public function getTypeDisplayAttribute()
    {
        return match($this->type) {
            self::TYPE_PRESIDENTIAL => 'Présidentielle',
            self::TYPE_LEGISLATIVE => 'Législatives',
            self::TYPE_LOCAL => 'Locales',
            self::TYPE_REFERENDUM => 'Référendum',
            self::TYPE_CONSULAR => 'Consulaires',
            default => ucfirst($this->type)
        };
    }

    public function getDaysUntilElectionAttribute()
    {
        return now()->diffInDays($this->election_date, false);
    }

    public function getIsUpcomingAttribute()
    {
        return $this->election_date > now();
    }

    public function getIsVotingDayAttribute()
    {
        return $this->election_date->isToday() && $this->status === self::STATUS_VOTING;
    }

    public function getTotalBureaux()
    {
        return $this->bureaux()->count();
    }

    public function getBureauxActifs()
    {
        return $this->bureaux()->where('is_active', true)->count();
    }

    public function getTotalCandidats()
    {
        return $this->candidats()->where('is_active', true)->count();
    }

    public function getParticipationRateCalculatedAttribute()
    {
        if ($this->total_registered_voters == 0) return 0;
        return round(($this->total_votes_cast / $this->total_registered_voters) * 100, 2);
    }

    // Méthodes métier
    public function activate($user)
    {
        if (!$this->canBeActivated()) {
            throw new \Exception('Ce scrutin ne peut pas être activé dans son état actuel.');
        }

        $this->update([
            'status' => self::STATUS_ACTIVE,
            'metadata' => array_merge($this->metadata ?? [], [
                'activated_by' => $user->id,
                'activated_at' => now()
            ])
        ]);

        // Notifications UltraMsg
        $this->sendActivationNotifications();

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($user)
            ->withProperties(['action' => 'scrutin_activated'])
            ->log('Scrutin activé');

        return $this;
    }

    public function startVoting($user)
    {
        if (!$this->canStartVoting()) {
            throw new \Exception('Le vote ne peut pas être démarré pour ce scrutin.');
        }

        $this->update([
            'status' => self::STATUS_VOTING,
            'metadata' => array_merge($this->metadata ?? [], [
                'voting_started_by' => $user->id,
                'voting_started_at' => now()
            ])
        ]);

        // Notifications UltraMsg
        $this->sendVotingStartNotifications();

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($user)
            ->withProperties(['action' => 'voting_started'])
            ->log('Vote démarré');

        return $this;
    }

    public function completeElection($user)
    {
        if (!$this->canBeCompleted()) {
            throw new \Exception('Ce scrutin ne peut pas être terminé dans son état actuel.');
        }

        // Calculer les résultats finaux
        $this->calculateFinalResults();

        $this->update([
            'status' => self::STATUS_COMPLETED,
            'metadata' => array_merge($this->metadata ?? [], [
                'completed_by' => $user->id,
                'completed_at' => now()
            ])
        ]);

        // Notifications UltraMsg
        $this->sendCompletionNotifications();

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($user)
            ->withProperties(['action' => 'scrutin_completed'])
            ->log('Scrutin terminé');

        return $this;
    }

    public function validateResults($user)
    {
        if ($this->status !== self::STATUS_COMPLETED) {
            throw new \Exception('Seuls les scrutins terminés peuvent être validés.');
        }

        $this->update([
            'status' => self::STATUS_VALIDATED,
            'results_validated' => true,
            'validated_by' => $user->id,
            'validated_at' => now()
        ]);

        // Notifications UltraMsg
        $this->sendValidationNotifications();

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($user)
            ->withProperties(['action' => 'results_validated'])
            ->log('Résultats validés');

        return $this;
    }

    public function cancel($reason, $user)
    {
        $this->update([
            'status' => self::STATUS_CANCELLED,
            'metadata' => array_merge($this->metadata ?? [], [
                'cancellation_reason' => $reason,
                'cancelled_by' => $user->id,
                'cancelled_at' => now()
            ])
        ]);

        // Notifications UltraMsg
        $this->sendCancellationNotifications($reason);

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($user)
            ->withProperties(['action' => 'scrutin_cancelled', 'reason' => $reason])
            ->log('Scrutin annulé');

        return $this;
    }

    // Méthodes de vérification
    public function canBeActivated()
    {
        return $this->status === self::STATUS_DRAFT && 
               $this->candidats()->where('is_active', true)->count() > 0 && 
               $this->bureaux()->where('is_active', true)->count() > 0 &&
               $this->election_date > now();
    }

    public function canStartVoting()
    {
        return $this->status === self::STATUS_ACTIVE && 
               $this->election_date->isToday();
    }

    public function canBeCompleted()
    {
        return $this->status === self::STATUS_VOTING && 
               $this->election_date <= now();
    }

    public function hasResults()
    {
        return $this->resultats()->exists();
    }

    // Méthodes de calcul
    private function calculateFinalResults()
    {
        $totalVotes = 0;
        $totalRegistered = 0;

        foreach ($this->bureaux as $bureau) {
            $totalVotes += $bureau->total_votes_cast ?? 0;
            $totalRegistered += $bureau->electeurs()->count();
        }

        $this->update([
            'total_registered_voters' => $totalRegistered,
            'total_votes_cast' => $totalVotes,
            'participation_rate' => $totalRegistered > 0 ? round(($totalVotes / $totalRegistered) * 100, 2) : 0
        ]);
    }

    // Méthodes de notification UltraMsg
    private function sendActivationNotifications()
    {
        // Notification aux agents électoraux
        foreach ($this->agents as $agent) {
            app('ultramsg')->sendMessage(
                $agent->phone,
                "🗳️ SCRUTIN ACTIVÉ\n\n" .
                "Le scrutin '{$this->title}' a été activé.\n" .
                "Date: {$this->election_date->format('d/m/Y')}\n" .
                "Votre rôle: {$agent->role}\n\n" .
                "Préparez-vous pour le jour J!"
            );
        }

        // Notification aux observateurs
        foreach ($this->observateurs as $observateur) {
            if ($observateur->status === 'accredited') {
                app('ultramsg')->sendMessage(
                    $observateur->phone,
                    "👁️ SCRUTIN ACTIVÉ\n\n" .
                    "Le scrutin '{$this->title}' a été activé.\n" .
                    "Vous êtes accrédité comme observateur.\n" .
                    "Date: {$this->election_date->format('d/m/Y')}"
                );
            }
        }
    }

    private function sendVotingStartNotifications()
    {
        // Notification générale
        $message = "🗳️ VOTE OUVERT\n\n" .
                  "Le vote pour '{$this->title}' est maintenant ouvert!\n" .
                  "Heure: {$this->start_time->format('H:i')}\n" .
                  "Fin prévue: {$this->end_time->format('H:i')}";

        // Envoyer aux agents et observateurs
        foreach ($this->agents->merge($this->observateurs) as $person) {
            if (isset($person->phone)) {
                app('ultramsg')->sendMessage($person->phone, $message);
            }
        }
    }

    private function sendCompletionNotifications()
    {
        $message = "✅ SCRUTIN TERMINÉ\n\n" .
                  "Le scrutin '{$this->title}' est terminé.\n" .
                  "Taux de participation: {$this->participation_rate}%\n" .
                  "En attente de validation des résultats.";

        // Notification aux responsables
        foreach ($this->agents->where('role', 'supervisor') as $supervisor) {
            app('ultramsg')->sendMessage($supervisor->phone, $message);
        }
    }

    private function sendValidationNotifications()
    {
        $message = "🏆 RÉSULTATS VALIDÉS\n\n" .
                  "Les résultats du scrutin '{$this->title}' ont été officiellement validés.\n" .
                  "Taux de participation final: {$this->participation_rate}%";

        // Notification à tous les participants
        foreach ($this->agents->merge($this->observateurs) as $person) {
            if (isset($person->phone)) {
                app('ultramsg')->sendMessage($person->phone, $message);
            }
        }
    }

    private function sendCancellationNotifications($reason)
    {
        $message = "❌ SCRUTIN ANNULÉ\n\n" .
                  "Le scrutin '{$this->title}' a été annulé.\n" .
                  "Raison: {$reason}";

        // Notification à tous les participants
        foreach ($this->agents->merge($this->observateurs) as $person) {
            if (isset($person->phone)) {
                app('ultramsg')->sendMessage($person->phone, $message);
            }
        }
    }

    // Méthodes d'export
    public function getResultsForExport()
    {
        return [
            'scrutin' => [
                'title' => $this->title,
                'type' => $this->type_display,
                'date' => $this->election_date->format('d/m/Y'),
                'status' => $this->status_display,
                'participation_rate' => $this->participation_rate
            ],
            'candidats' => $this->candidats->map(function($candidat) {
                return [
                    'nom' => $candidat->nom_complet,
                    'parti' => $candidat->parti,
                    'numero' => $candidat->numero_bulletin,
                    'votes' => $candidat->total_votes,
                    'pourcentage' => $candidat->pourcentage_votes
                ];
            }),
            'bureaux' => $this->bureaux->map(function($bureau) {
                return [
                    'nom' => $bureau->nom,
                    'pays' => $bureau->pays,
                    'inscrits' => $bureau->electeurs()->count(),
                    'votants' => $bureau->total_votes_cast,
                    'participation' => $bureau->taux_participation
                ];
            })
        ];
    }
}
