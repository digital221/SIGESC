<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class VotingResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'voting_station_id',
        'candidate_id',
        'votes_count',
        'total_registered_voters',
        'total_votes_cast',
        'valid_votes',
        'invalid_votes',
        'blank_votes',
        'participation_rate',
        'status',
        'validated_at',
        'validated_by',
        'rejected_at',
        'rejected_by',
        'rejection_reason',
        'published_at',
        'notes',
        'pv_number',
        'opening_time',
        'closing_time',
        'incidents_count',
        'observers_count'
    ];

    protected $casts = [
        'validated_at' => 'datetime',
        'rejected_at' => 'datetime',
        'published_at' => 'datetime',
        'opening_time' => 'datetime',
        'closing_time' => 'datetime',
        'participation_rate' => 'decimal:2',
        'votes_count' => 'integer',
        'total_registered_voters' => 'integer',
        'total_votes_cast' => 'integer',
        'valid_votes' => 'integer',
        'invalid_votes' => 'integer',
        'blank_votes' => 'integer',
        'incidents_count' => 'integer',
        'observers_count' => 'integer'
    ];

    protected $appends = [
        'status_display',
        'status_color',
        'participation_rate_display',
        'winner_candidate',
        'is_validated',
        'is_published',
        'voting_duration'
    ];

    // Relations
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function votingStation()
    {
        return $this->belongsTo(VotingStation::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function validatedBy()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    // Relations pour obtenir tous les résultats d'un bureau
    public function stationResults()
    {
        return $this->hasMany(VotingResult::class, 'voting_station_id', 'voting_station_id')
                    ->where('election_id', $this->election_id);
    }

    // Scopes
    public function scopeByElection($query, $electionId)
    {
        return $query->where('election_id', $electionId);
    }

    public function scopeByStation($query, $stationId)
    {
        return $query->where('voting_station_id', $stationId);
    }

    public function scopeByCandidate($query, $candidateId)
    {
        return $query->where('candidate_id', $candidateId);
    }

    public function scopeValidated($query)
    {
        return $query->where('status', 'validated');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSubmitted($query)
    {
        return $query->whereIn('status', ['pending', 'validated', 'published']);
    }

    public function scopeHighParticipation($query, $threshold = 50)
    {
        return $query->where('participation_rate', '>=', $threshold);
    }

    public function scopeLowParticipation($query, $threshold = 30)
    {
        return $query->where('participation_rate', '<', $threshold);
    }

    public function scopeWithIncidents($query)
    {
        return $query->where('incidents_count', '>', 0);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accesseurs
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'draft' => 'Brouillon',
            'submitted' => 'Soumis',
            'pending' => 'En attente de validation',
            'validated' => 'Validé',
            'rejected' => 'Rejeté',
            'published' => 'Publié',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'draft' => 'secondary',
            'submitted' => 'info',
            'pending' => 'warning',
            'validated' => 'success',
            'rejected' => 'danger',
            'published' => 'primary',
            default => 'secondary'
        };
    }

    public function getParticipationRateDisplayAttribute()
    {
        return number_format($this->participation_rate, 2) . '%';
    }

    public function getWinnerCandidateAttribute()
    {
        if (!$this->candidate_id) {
            // Trouver le candidat avec le plus de voix dans ce bureau
            $winnerResult = $this->stationResults()
                               ->orderBy('votes_count', 'desc')
                               ->first();
            
            return $winnerResult ? $winnerResult->candidate : null;
        }
        
        return $this->candidate;
    }

    public function getIsValidatedAttribute()
    {
        return $this->status === 'validated';
    }

    public function getIsPublishedAttribute()
    {
        return $this->status === 'published';
    }

    public function getVotingDurationAttribute()
    {
        if (!$this->opening_time || !$this->closing_time) {
            return null;
        }
        
        return $this->opening_time->diffInHours($this->closing_time);
    }

    public function getValidVotesPercentageAttribute()
    {
        if ($this->total_votes_cast == 0) {
            return 0;
        }
        
        return round(($this->valid_votes / $this->total_votes_cast) * 100, 2);
    }

    public function getInvalidVotesPercentageAttribute()
    {
        if ($this->total_votes_cast == 0) {
            return 0;
        }
        
        return round(($this->invalid_votes / $this->total_votes_cast) * 100, 2);
    }

    public function getBlankVotesPercentageAttribute()
    {
        if ($this->total_votes_cast == 0) {
            return 0;
        }
        
        return round(($this->blank_votes / $this->total_votes_cast) * 100, 2);
    }

    public function getCandidateVotePercentageAttribute()
    {
        if ($this->valid_votes == 0) {
            return 0;
        }
        
        return round(($this->votes_count / $this->valid_votes) * 100, 2);
    }

    // Méthodes métier
    public function submit()
    {
        if ($this->status !== 'draft') {
            throw new \Exception('Seuls les résultats en brouillon peuvent être soumis.');
        }
        
        // Valider les données avant soumission
        $this->validateData();
        
        $this->update([
            'status' => 'pending',
            'pv_number' => $this->generatePvNumber()
        ]);
        
        // Notifier les superviseurs
        $this->sendSubmissionNotification();
        
        return $this;
    }

    public function validate($userId, $notes = null)
    {
        if ($this->status !== 'pending') {
            throw new \Exception('Seuls les résultats en attente peuvent être validés.');
        }
        
        $this->update([
            'status' => 'validated',
            'validated_at' => now(),
            'validated_by' => $userId,
            'notes' => $notes ? $this->notes . "\n\nValidation: {$notes}" : $this->notes
        ]);
        
        // Notifier la validation
        $this->sendValidationNotification();
        
        return $this;
    }

    public function reject($userId, $reason)
    {
        if (!in_array($this->status, ['pending', 'validated'])) {
            throw new \Exception('Seuls les résultats en attente ou validés peuvent être rejetés.');
        }
        
        $this->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => $userId,
            'rejection_reason' => $reason
        ]);
        
        // Notifier le rejet
        $this->sendRejectionNotification($reason);
        
        return $this;
    }

    public function publish()
    {
        if ($this->status !== 'validated') {
            throw new \Exception('Seuls les résultats validés peuvent être publiés.');
        }
        
        $this->update([
            'status' => 'published',
            'published_at' => now()
        ]);
        
        // Notifier la publication
        $this->sendPublicationNotification();
        
        return $this;
    }

    public function calculateResults()
    {
        // Calculer automatiquement les totaux et pourcentages
        $this->total_votes_cast = $this->valid_votes + $this->invalid_votes + $this->blank_votes;
        
        if ($this->total_registered_voters > 0) {
            $this->participation_rate = ($this->total_votes_cast / $this->total_registered_voters) * 100;
        }
        
        $this->save();
        
        return $this;
    }

    public function generateReport()
    {
        return [
            'election' => $this->election->name,
            'voting_station' => $this->votingStation->name,
            'pv_number' => $this->pv_number,
            'opening_time' => $this->opening_time?->format('H:i'),
            'closing_time' => $this->closing_time?->format('H:i'),
            'registered_voters' => $this->total_registered_voters,
            'votes_cast' => $this->total_votes_cast,
            'participation_rate' => $this->participation_rate_display,
            'valid_votes' => $this->valid_votes,
            'invalid_votes' => $this->invalid_votes,
            'blank_votes' => $this->blank_votes,
            'incidents_count' => $this->incidents_count,
            'observers_count' => $this->observers_count,
            'status' => $this->status_display,
            'validated_at' => $this->validated_at?->format('d/m/Y H:i'),
            'published_at' => $this->published_at?->format('d/m/Y H:i')
        ];
    }

    // Méthodes de validation
    private function validateData()
    {
        $errors = [];
        
        // Vérifier la cohérence des totaux
        $calculatedTotal = $this->valid_votes + $this->invalid_votes + $this->blank_votes;
        if ($calculatedTotal !== $this->total_votes_cast) {
            $errors[] = 'Le total des votes ne correspond pas à la somme des votes valides, invalides et blancs.';
        }
        
        // Vérifier que le nombre de votes ne dépasse pas les inscrits
        if ($this->total_votes_cast > $this->total_registered_voters) {
            $errors[] = 'Le nombre de votes exprimés ne peut pas dépasser le nombre d\'électeurs inscrits.';
        }
        
        // Vérifier les heures d'ouverture/fermeture
        if ($this->opening_time && $this->closing_time && $this->opening_time >= $this->closing_time) {
            $errors[] = 'L\'heure de fermeture doit être postérieure à l\'heure d\'ouverture.';
        }
        
        if (!empty($errors)) {
            throw new \Exception('Erreurs de validation: ' . implode(' ', $errors));
        }
    }

    private function generatePvNumber()
    {
        $prefix = 'PV';
        $year = now()->year;
        $stationCode = str_pad($this->voting_station_id, 3, '0', STR_PAD_LEFT);
        $sequence = str_pad($this->id, 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$year}-{$stationCode}-{$sequence}";
    }

    // Méthodes de notification
    public function sendSubmissionNotification()
    {
        // TODO: Implémenter l'envoi de notification de soumission
        // Notification::send($this->election->supervisors, new ResultSubmissionNotification($this));
    }

    public function sendValidationNotification()
    {
        // TODO: Implémenter l'envoi de notification de validation
        // Notification::send($this->votingStation->agents, new ResultValidationNotification($this));
    }

    public function sendRejectionNotification($reason)
    {
        // TODO: Implémenter l'envoi de notification de rejet
        // Notification::send($this->votingStation->agents, new ResultRejectionNotification($this, $reason));
    }

    public function sendPublicationNotification()
    {
        // TODO: Implémenter l'envoi de notification de publication
        // Notification::send($this->election->observers, new ResultPublicationNotification($this));
    }

    // Méthodes utilitaires
    public function canBeValidated()
    {
        return $this->status === 'pending';
    }

    public function canBeRejected()
    {
        return in_array($this->status, ['pending', 'validated']);
    }

    public function canBePublished()
    {
        return $this->status === 'validated';
    }

    public function canBeEdited()
    {
        return in_array($this->status, ['draft', 'rejected']);
    }

    public function hasIncidents()
    {
        return $this->incidents_count > 0;
    }

    public function hasLowParticipation($threshold = 30)
    {
        return $this->participation_rate < $threshold;
    }

    public function hasHighInvalidVotes($threshold = 10)
    {
        return $this->invalid_votes_percentage > $threshold;
    }

    public function getAnomalies()
    {
        $anomalies = [];
        
        if ($this->hasLowParticipation()) {
            $anomalies[] = 'Faible taux de participation';
        }
        
        if ($this->hasHighInvalidVotes()) {
            $anomalies[] = 'Taux élevé de votes invalides';
        }
        
        if ($this->hasIncidents()) {
            $anomalies[] = "Incidents signalés ({$this->incidents_count})";
        }
        
        if ($this->total_votes_cast === $this->total_registered_voters) {
            $anomalies[] = 'Participation de 100% (inhabituelle)';
        }
        
        return $anomalies;
    }

    // Méthodes statistiques
    public static function getElectionStats($electionId)
    {
        $results = static::byElection($electionId)->get();
        
        if ($results->isEmpty()) {
            return null;
        }
        
        return [
            'total_stations' => $results->count(),
            'validated_stations' => $results->where('status', 'validated')->count(),
            'published_stations' => $results->where('status', 'published')->count(),
            'total_registered' => $results->sum('total_registered_voters'),
            'total_votes_cast' => $results->sum('total_votes_cast'),
            'total_valid_votes' => $results->sum('valid_votes'),
            'total_invalid_votes' => $results->sum('invalid_votes'),
            'total_blank_votes' => $results->sum('blank_votes'),
            'average_participation' => round($results->avg('participation_rate'), 2),
            'stations_with_incidents' => $results->where('incidents_count', '>', 0)->count(),
            'low_participation_stations' => $results->where('participation_rate', '<', 30)->count()
        ];
    }

    public static function getCandidateStats($electionId, $candidateId)
    {
        $results = static::byElection($electionId)
                        ->byCandidate($candidateId)
                        ->get();
        
        if ($results->isEmpty()) {
            return null;
        }
        
        return [
            'total_votes' => $results->sum('votes_count'),
            'stations_count' => $results->count(),
            'average_percentage' => round($results->avg('candidate_vote_percentage'), 2),
            'best_station' => $results->sortByDesc('votes_count')->first(),
            'worst_station' => $results->sortBy('votes_count')->first()
        ];
    }

    public static function getParticipationTrends($electionId, $groupBy = 'hour')
    {
        // TODO: Implémenter l'analyse des tendances de participation
        // Nécessite des données de votes horodatés
        return [];
    }
}
