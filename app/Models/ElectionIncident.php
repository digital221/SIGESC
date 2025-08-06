<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ElectionIncident extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'voting_station_id',
        'reported_by',
        'assigned_to',
        'incident_number',
        'type',
        'severity',
        'status',
        'title',
        'description',
        'location_details',
        'occurred_at',
        'reported_at',
        'assigned_at',
        'resolved_at',
        'resolution_notes',
        'evidence_files',
        'witnesses',
        'impact_assessment',
        'corrective_actions',
        'follow_up_required',
        'escalated_to',
        'escalated_at',
        'priority'
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'reported_at' => 'datetime',
        'assigned_at' => 'datetime',
        'resolved_at' => 'datetime',
        'escalated_at' => 'datetime',
        'evidence_files' => 'array',
        'witnesses' => 'array',
        'corrective_actions' => 'array',
        'follow_up_required' => 'boolean'
    ];

    protected $appends = [
        'type_display',
        'severity_display',
        'status_display',
        'severity_color',
        'status_color',
        'priority_display',
        'priority_color',
        'time_to_resolve',
        'is_overdue',
        'resolution_time'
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

    public function reportedBy()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function escalatedTo()
    {
        return $this->belongsTo(User::class, 'escalated_to');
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

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeBySeverity($query, $severity)
    {
        return $query->where('severity', $severity);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeReported($query)
    {
        return $query->where('status', 'reported');
    }

    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeInvestigating($query)
    {
        return $query->where('status', 'investigating');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeUnresolved($query)
    {
        return $query->whereNotIn('status', ['resolved', 'closed']);
    }

    public function scopeCritical($query)
    {
        return $query->where('severity', 'critical');
    }

    public function scopeHigh($query)
    {
        return $query->where('severity', 'high');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', 'resolved')
                    ->where('created_at', '<', now()->subHours(24));
    }

    public function scopeRecent($query, $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }

    public function scopeEscalated($query)
    {
        return $query->whereNotNull('escalated_to');
    }

    public function scopeRequiringFollowUp($query)
    {
        return $query->where('follow_up_required', true)
                    ->where('status', 'resolved');
    }

    // Accesseurs
    public function getTypeDisplayAttribute()
    {
        return match($this->type) {
            'technical' => 'Technique',
            'procedural' => 'Procédural',
            'security' => 'Sécurité',
            'equipment' => 'Équipement',
            'voter_complaint' => 'Plainte électeur',
            'agent_misconduct' => 'Inconduite agent',
            'irregularity' => 'Irrégularité',
            'violence' => 'Violence',
            'fraud_attempt' => 'Tentative de fraude',
            'other' => 'Autre',
            default => ucfirst($this->type)
        };
    }

    public function getSeverityDisplayAttribute()
    {
        return match($this->severity) {
            'low' => 'Faible',
            'medium' => 'Moyenne',
            'high' => 'Élevée',
            'critical' => 'Critique',
            default => ucfirst($this->severity)
        };
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'reported' => 'Signalé',
            'assigned' => 'Affecté',
            'investigating' => 'En cours d\'investigation',
            'resolved' => 'Résolu',
            'closed' => 'Fermé',
            'escalated' => 'Escalé',
            default => ucfirst($this->status)
        };
    }

    public function getSeverityColorAttribute()
    {
        return match($this->severity) {
            'low' => 'success',
            'medium' => 'warning',
            'high' => 'danger',
            'critical' => 'dark',
            default => 'secondary'
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'reported' => 'info',
            'assigned' => 'warning',
            'investigating' => 'primary',
            'resolved' => 'success',
            'closed' => 'secondary',
            'escalated' => 'danger',
            default => 'secondary'
        };
    }

    public function getPriorityDisplayAttribute()
    {
        return match($this->priority) {
            'low' => 'Basse',
            'normal' => 'Normale',
            'high' => 'Haute',
            'urgent' => 'Urgente',
            default => ucfirst($this->priority)
        };
    }

    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'low' => 'success',
            'normal' => 'info',
            'high' => 'warning',
            'urgent' => 'danger',
            default => 'secondary'
        };
    }

    public function getTimeToResolveAttribute()
    {
        if (!$this->resolved_at) {
            return $this->reported_at->diffForHumans(now(), true);
        }
        
        return $this->reported_at->diffForHumans($this->resolved_at, true);
    }

    public function getIsOverdueAttribute()
    {
        if ($this->status === 'resolved') {
            return false;
        }
        
        $maxHours = match($this->severity) {
            'critical' => 2,
            'high' => 6,
            'medium' => 24,
            'low' => 72,
            default => 24
        };
        
        return $this->reported_at->addHours($maxHours)->isPast();
    }

    public function getResolutionTimeAttribute()
    {
        if (!$this->resolved_at) {
            return null;
        }
        
        return $this->reported_at->diffInHours($this->resolved_at);
    }

    public function getHasEvidenceAttribute()
    {
        return !empty($this->evidence_files);
    }

    public function getHasWitnessesAttribute()
    {
        return !empty($this->witnesses);
    }

    public function getImpactLevelAttribute()
    {
        return match($this->impact_assessment) {
            'none' => 'Aucun',
            'minimal' => 'Minimal',
            'moderate' => 'Modéré',
            'significant' => 'Significatif',
            'severe' => 'Sévère',
            default => 'Non évalué'
        };
    }

    // Méthodes métier
    public function assign($userId, $notes = null)
    {
        if ($this->status !== 'reported') {
            throw new \Exception('Seuls les incidents signalés peuvent être affectés.');
        }
        
        $this->update([
            'assigned_to' => $userId,
            'status' => 'assigned',
            'assigned_at' => now(),
            'resolution_notes' => $notes ? "Affectation: {$notes}" : null
        ]);
        
        // Notifier l'assignation
        $this->sendAssignmentNotification();
        
        return $this;
    }

    public function startInvestigation($notes = null)
    {
        if ($this->status !== 'assigned') {
            throw new \Exception('Seuls les incidents affectés peuvent démarrer l\'investigation.');
        }
        
        $this->update([
            'status' => 'investigating',
            'resolution_notes' => $notes ? $this->resolution_notes . "\n\nDébut investigation: {$notes}" : $this->resolution_notes
        ]);
        
        return $this;
    }

    public function escalate($userId, $reason)
    {
        $this->update([
            'escalated_to' => $userId,
            'escalated_at' => now(),
            'status' => 'escalated',
            'priority' => 'urgent',
            'resolution_notes' => $this->resolution_notes . "\n\nEscalade: {$reason}"
        ]);
        
        // Notifier l'escalade
        $this->sendEscalationNotification($reason);
        
        return $this;
    }

    public function resolve($resolution, $correctiveActions = [], $followUpRequired = false)
    {
        if (!in_array($this->status, ['assigned', 'investigating', 'escalated'])) {
            throw new \Exception('Seuls les incidents en cours peuvent être résolus.');
        }
        
        $this->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'resolution_notes' => $this->resolution_notes . "\n\nRésolution: {$resolution}",
            'corrective_actions' => $correctiveActions,
            'follow_up_required' => $followUpRequired
        ]);
        
        // Notifier la résolution
        $this->sendResolutionNotification();
        
        return $this;
    }

    public function close($closureNotes = null)
    {
        if ($this->status !== 'resolved') {
            throw new \Exception('Seuls les incidents résolus peuvent être fermés.');
        }
        
        $this->update([
            'status' => 'closed',
            'resolution_notes' => $closureNotes ? $this->resolution_notes . "\n\nFermeture: {$closureNotes}" : $this->resolution_notes
        ]);
        
        return $this;
    }

    public function reopen($reason)
    {
        if ($this->status !== 'closed') {
            throw new \Exception('Seuls les incidents fermés peuvent être réouverts.');
        }
        
        $this->update([
            'status' => 'investigating',
            'resolved_at' => null,
            'resolution_notes' => $this->resolution_notes . "\n\nRéouverture: {$reason}"
        ]);
        
        // Notifier la réouverture
        $this->sendReopenNotification($reason);
        
        return $this;
    }

    public function addEvidence($files, $description = null)
    {
        $currentEvidence = $this->evidence_files ?: [];
        
        foreach ($files as $file) {
            $currentEvidence[] = [
                'file_path' => $file,
                'description' => $description,
                'uploaded_at' => now()->toISOString(),
                'uploaded_by' => auth()->id()
            ];
        }
        
        $this->update(['evidence_files' => $currentEvidence]);
        
        return $this;
    }

    public function addWitness($name, $contact, $statement = null)
    {
        $currentWitnesses = $this->witnesses ?: [];
        
        $currentWitnesses[] = [
            'name' => $name,
            'contact' => $contact,
            'statement' => $statement,
            'added_at' => now()->toISOString(),
            'added_by' => auth()->id()
        ];
        
        $this->update(['witnesses' => $currentWitnesses]);
        
        return $this;
    }

    public function updatePriority($priority, $reason = null)
    {
        $oldPriority = $this->priority;
        
        $this->update([
            'priority' => $priority,
            'resolution_notes' => $reason ? 
                $this->resolution_notes . "\n\nChangement priorité ({$oldPriority} -> {$priority}): {$reason}" : 
                $this->resolution_notes
        ]);
        
        // Notifier le changement de priorité
        if ($priority === 'urgent') {
            $this->sendUrgentPriorityNotification();
        }
        
        return $this;
    }

    public function assessImpact($level, $description = null)
    {
        $this->update([
            'impact_assessment' => $level,
            'resolution_notes' => $description ? 
                $this->resolution_notes . "\n\nÉvaluation impact ({$level}): {$description}" : 
                $this->resolution_notes
        ]);
        
        return $this;
    }

    // Génération automatique du numéro d'incident
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($incident) {
            if (!$incident->incident_number) {
                $incident->incident_number = $incident->generateIncidentNumber();
            }
            
            if (!$incident->reported_at) {
                $incident->reported_at = now();
            }
            
            if (!$incident->priority) {
                $incident->priority = $incident->calculatePriority();
            }
        });
    }

    private function generateIncidentNumber()
    {
        $prefix = 'INC';
        $year = now()->year;
        $stationCode = $this->voting_station_id ? str_pad($this->voting_station_id, 3, '0', STR_PAD_LEFT) : '000';
        $sequence = str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$year}-{$stationCode}-{$sequence}";
    }

    private function calculatePriority()
    {
        // Calculer la priorité basée sur le type et la sévérité
        if ($this->severity === 'critical') {
            return 'urgent';
        }
        
        if ($this->severity === 'high' && in_array($this->type, ['security', 'fraud_attempt', 'violence'])) {
            return 'urgent';
        }
        
        if ($this->severity === 'high') {
            return 'high';
        }
        
        if ($this->severity === 'medium') {
            return 'normal';
        }
        
        return 'low';
    }

    // Méthodes de notification
    public function sendAssignmentNotification()
    {
        // TODO: Implémenter l'envoi de notification d'assignation
        // Notification::send($this->assignedTo, new IncidentAssignmentNotification($this));
    }

    public function sendEscalationNotification($reason)
    {
        // TODO: Implémenter l'envoi de notification d'escalade
        // Notification::send($this->escalatedTo, new IncidentEscalationNotification($this, $reason));
    }

    public function sendResolutionNotification()
    {
        // TODO: Implémenter l'envoi de notification de résolution
        // Notification::send($this->reportedBy, new IncidentResolutionNotification($this));
    }

    public function sendReopenNotification($reason)
    {
        // TODO: Implémenter l'envoi de notification de réouverture
        // Notification::send($this->assignedTo, new IncidentReopenNotification($this, $reason));
    }

    public function sendUrgentPriorityNotification()
    {
        // TODO: Implémenter l'envoi de notification de priorité urgente
        // Notification::send($this->election->supervisors, new UrgentIncidentNotification($this));
    }

    public function sendOverdueNotification()
    {
        // TODO: Implémenter l'envoi de notification de retard
        // Notification::send($this->assignedTo, new OverdueIncidentNotification($this));
    }

    // Méthodes utilitaires
    public function canBeAssigned()
    {
        return $this->status === 'reported';
    }

    public function canBeEscalated()
    {
        return in_array($this->status, ['assigned', 'investigating']) && !$this->escalated_to;
    }

    public function canBeResolved()
    {
        return in_array($this->status, ['assigned', 'investigating', 'escalated']);
    }

    public function canBeClosed()
    {
        return $this->status === 'resolved' && !$this->follow_up_required;
    }

    public function canBeReopened()
    {
        return $this->status === 'closed';
    }

    public function requiresUrgentAttention()
    {
        return $this->priority === 'urgent' || $this->is_overdue;
    }

    public function getTimeline()
    {
        $timeline = [
            [
                'event' => 'Signalé',
                'timestamp' => $this->reported_at,
                'user' => $this->reportedBy->name ?? 'Système',
                'icon' => 'mdi-alert-circle',
                'color' => 'info'
            ]
        ];
        
        if ($this->assigned_at) {
            $timeline[] = [
                'event' => 'Affecté',
                'timestamp' => $this->assigned_at,
                'user' => $this->assignedTo->name ?? 'Inconnu',
                'icon' => 'mdi-account-check',
                'color' => 'warning'
            ];
        }
        
        if ($this->escalated_at) {
            $timeline[] = [
                'event' => 'Escalé',
                'timestamp' => $this->escalated_at,
                'user' => $this->escalatedTo->name ?? 'Inconnu',
                'icon' => 'mdi-arrow-up-bold',
                'color' => 'danger'
            ];
        }
        
        if ($this->resolved_at) {
            $timeline[] = [
                'event' => 'Résolu',
                'timestamp' => $this->resolved_at,
                'user' => $this->assignedTo->name ?? 'Inconnu',
                'icon' => 'mdi-check-circle',
                'color' => 'success'
            ];
        }
        
        return collect($timeline)->sortBy('timestamp');
    }

    // Méthodes statistiques
    public static function getElectionStats($electionId)
    {
        $incidents = static::byElection($electionId)->get();
        
        if ($incidents->isEmpty()) {
            return null;
        }
        
        return [
            'total' => $incidents->count(),
            'resolved' => $incidents->where('status', 'resolved')->count(),
            'unresolved' => $incidents->whereNotIn('status', ['resolved', 'closed'])->count(),
            'critical' => $incidents->where('severity', 'critical')->count(),
            'overdue' => $incidents->filter->is_overdue->count(),
            'by_type' => $incidents->groupBy('type')->map->count(),
            'by_severity' => $incidents->groupBy('severity')->map->count(),
            'average_resolution_time' => $incidents->where('status', 'resolved')->avg('resolution_time')
        ];
    }

    public static function getStationStats($stationId)
    {
        $incidents = static::byStation($stationId)->get();
        
        return [
            'total' => $incidents->count(),
            'recent' => $incidents->recent()->count(),
            'critical' => $incidents->where('severity', 'critical')->count(),
            'most_common_type' => $incidents->groupBy('type')->sortByDesc->count()->keys()->first()
        ];
    }

    public static function getDailyStats($date = null)
    {
        $date = $date ?: today();
        $incidents = static::whereDate('created_at', $date)->get();
        
        return [
            'total_reported' => $incidents->count(),
            'resolved_today' => $incidents->where('status', 'resolved')->count(),
            'critical_today' => $incidents->where('severity', 'critical')->count(),
            'overdue_today' => $incidents->filter->is_overdue->count()
        ];
    }
}
