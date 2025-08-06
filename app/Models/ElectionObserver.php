<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ElectionObserver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'election_id',
        'observer_number',
        'type',
        'organization',
        'accreditation_status',
        'accredited_at',
        'accredited_by',
        'revoked_at',
        'revoked_by',
        'revocation_reason',
        'access_level',
        'assigned_stations',
        'contact_person',
        'contact_phone',
        'contact_email',
        'identification_document',
        'badge_number',
        'valid_from',
        'valid_until',
        'special_permissions',
        'restrictions',
        'notes',
        'reports_submitted',
        'last_activity_at'
    ];

    protected $casts = [
        'accredited_at' => 'datetime',
        'revoked_at' => 'datetime',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'last_activity_at' => 'datetime',
        'assigned_stations' => 'array',
        'special_permissions' => 'array',
        'restrictions' => 'array',
        'reports_submitted' => 'integer'
    ];

    protected $appends = [
        'type_display',
        'accreditation_status_display',
        'status_color',
        'is_active',
        'is_expired',
        'access_level_display',
        'days_until_expiry',
        'can_access_stations'
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function accreditedBy()
    {
        return $this->belongsTo(User::class, 'accredited_by');
    }

    public function revokedBy()
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    public function votingStations()
    {
        return $this->belongsToMany(VotingStation::class, 'observer_station_assignments')
                    ->withTimestamps()
                    ->withPivot(['assigned_at', 'assigned_by', 'access_type']);
    }

    public function reports()
    {
        return $this->hasMany(ObserverReport::class, 'observer_id');
    }

    // Scopes
    public function scopeByElection($query, $electionId)
    {
        return $query->where('election_id', $electionId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByOrganization($query, $organization)
    {
        return $query->where('organization', 'like', "%{$organization}%");
    }

    public function scopeAccredited($query)
    {
        return $query->where('accreditation_status', 'accredited');
    }

    public function scopePending($query)
    {
        return $query->where('accreditation_status', 'pending');
    }

    public function scopeRevoked($query)
    {
        return $query->where('accreditation_status', 'revoked');
    }

    public function scopeExpired($query)
    {
        return $query->where('accreditation_status', 'expired');
    }

    public function scopeActive($query)
    {
        return $query->where('accreditation_status', 'accredited')
                    ->where('valid_from', '<=', now())
                    ->where('valid_until', '>=', now());
    }

    public function scopeByAccessLevel($query, $level)
    {
        return $query->where('access_level', $level);
    }

    public function scopeNational($query)
    {
        return $query->where('type', 'national');
    }

    public function scopeInternational($query)
    {
        return $query->where('type', 'international');
    }

    public function scopeMedia($query)
    {
        return $query->where('type', 'media');
    }

    public function scopeCivilSociety($query)
    {
        return $query->where('type', 'civil_society');
    }

    public function scopeExpiringWithin($query, $days = 7)
    {
        return $query->where('valid_until', '<=', now()->addDays($days))
                    ->where('valid_until', '>=', now());
    }

    public function scopeRecentlyActive($query, $hours = 24)
    {
        return $query->where('last_activity_at', '>=', now()->subHours($hours));
    }

    public function scopeWithReports($query)
    {
        return $query->where('reports_submitted', '>', 0);
    }

    public function scopeAssignedToStation($query, $stationId)
    {
        return $query->whereJsonContains('assigned_stations', $stationId);
    }

    // Accesseurs
    public function getTypeDisplayAttribute()
    {
        return match($this->type) {
            'national' => 'Observateur National',
            'international' => 'Observateur International',
            'media' => 'Médias',
            'civil_society' => 'Société Civile',
            'political_party' => 'Parti Politique',
            'academic' => 'Académique',
            'government' => 'Gouvernemental',
            default => ucfirst($this->type)
        };
    }

    public function getAccreditationStatusDisplayAttribute()
    {
        return match($this->accreditation_status) {
            'pending' => 'En attente',
            'accredited' => 'Accrédité',
            'revoked' => 'Révoqué',
            'expired' => 'Expiré',
            'suspended' => 'Suspendu',
            default => ucfirst($this->accreditation_status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->accreditation_status) {
            'pending' => 'warning',
            'accredited' => 'success',
            'revoked' => 'danger',
            'expired' => 'secondary',
            'suspended' => 'info',
            default => 'secondary'
        };
    }

    public function getIsActiveAttribute()
    {
        return $this->accreditation_status === 'accredited' &&
               $this->valid_from <= now() &&
               $this->valid_until >= now();
    }

    public function getIsExpiredAttribute()
    {
        return $this->valid_until < now();
    }

    public function getAccessLevelDisplayAttribute()
    {
        return match($this->access_level) {
            'full' => 'Accès Complet',
            'limited' => 'Accès Limité',
            'stations_only' => 'Bureaux Uniquement',
            'results_only' => 'Résultats Uniquement',
            'observer_only' => 'Observation Uniquement',
            default => ucfirst($this->access_level)
        };
    }

    public function getDaysUntilExpiryAttribute()
    {
        if (!$this->valid_until) {
            return null;
        }
        
        return max(0, now()->diffInDays($this->valid_until, false));
    }

    public function getCanAccessStationsAttribute()
    {
        return $this->is_active && 
               in_array($this->access_level, ['full', 'limited', 'stations_only']) &&
               !empty($this->assigned_stations);
    }

    public function getAssignedStationsCountAttribute()
    {
        return is_array($this->assigned_stations) ? count($this->assigned_stations) : 0;
    }

    public function getHasSpecialPermissionsAttribute()
    {
        return !empty($this->special_permissions);
    }

    public function getHasRestrictionsAttribute()
    {
        return !empty($this->restrictions);
    }

    public function getIsExpiringAttribute()
    {
        return $this->days_until_expiry <= 7 && $this->days_until_expiry > 0;
    }

    public function getActivityStatusAttribute()
    {
        if (!$this->last_activity_at) {
            return 'Jamais actif';
        }
        
        $hoursAgo = $this->last_activity_at->diffInHours(now());
        
        if ($hoursAgo < 1) {
            return 'Actif maintenant';
        } elseif ($hoursAgo < 24) {
            return "Actif il y a {$hoursAgo}h";
        } else {
            return $this->last_activity_at->diffForHumans();
        }
    }

    // Méthodes métier
    public function accredit($userId, $validFrom = null, $validUntil = null, $accessLevel = 'limited')
    {
        if ($this->accreditation_status !== 'pending') {
            throw new \Exception('Seules les demandes en attente peuvent être accréditées.');
        }
        
        $validFrom = $validFrom ?: now();
        $validUntil = $validUntil ?: $this->election->voting_end_date->addDays(7);
        
        $this->update([
            'accreditation_status' => 'accredited',
            'accredited_at' => now(),
            'accredited_by' => $userId,
            'valid_from' => $validFrom,
            'valid_until' => $validUntil,
            'access_level' => $accessLevel,
            'badge_number' => $this->generateBadgeNumber()
        ]);
        
        // Envoyer notification d'accréditation
        $this->sendAccreditationNotification();
        
        return $this;
    }

    public function revoke($userId, $reason)
    {
        if ($this->accreditation_status !== 'accredited') {
            throw new \Exception('Seuls les observateurs accrédités peuvent être révoqués.');
        }
        
        $this->update([
            'accreditation_status' => 'revoked',
            'revoked_at' => now(),
            'revoked_by' => $userId,
            'revocation_reason' => $reason
        ]);
        
        // Envoyer notification de révocation
        $this->sendRevocationNotification($reason);
        
        return $this;
    }

    public function suspend($reason, $duration = null)
    {
        if ($this->accreditation_status !== 'accredited') {
            throw new \Exception('Seuls les observateurs accrédités peuvent être suspendus.');
        }
        
        $this->update([
            'accreditation_status' => 'suspended',
            'notes' => $this->notes . "\n\nSuspension: {$reason}"
        ]);
        
        return $this;
    }

    public function reinstate($reason = null)
    {
        if ($this->accreditation_status !== 'suspended') {
            throw new \Exception('Seuls les observateurs suspendus peuvent être réintégrés.');
        }
        
        $this->update([
            'accreditation_status' => 'accredited',
            'notes' => $reason ? $this->notes . "\n\nRéintégration: {$reason}" : $this->notes
        ]);
        
        return $this;
    }

    public function assignStations($stationIds, $accessType = 'observer')
    {
        if (!$this->is_active) {
            throw new \Exception('Seuls les observateurs actifs peuvent être affectés à des bureaux.');
        }
        
        $currentStations = $this->assigned_stations ?: [];
        $newStations = array_unique(array_merge($currentStations, $stationIds));
        
        $this->update(['assigned_stations' => $newStations]);
        
        // Synchroniser avec la table pivot
        foreach ($stationIds as $stationId) {
            $this->votingStations()->syncWithoutDetaching([
                $stationId => [
                    'assigned_at' => now(),
                    'assigned_by' => auth()->id(),
                    'access_type' => $accessType
                ]
            ]);
        }
        
        return $this;
    }

    public function removeStations($stationIds)
    {
        $currentStations = $this->assigned_stations ?: [];
        $updatedStations = array_diff($currentStations, $stationIds);
        
        $this->update(['assigned_stations' => $updatedStations]);
        
        // Retirer de la table pivot
        $this->votingStations()->detach($stationIds);
        
        return $this;
    }

    public function grantSpecialPermission($permission, $description = null)
    {
        $currentPermissions = $this->special_permissions ?: [];
        
        $currentPermissions[] = [
            'permission' => $permission,
            'description' => $description,
            'granted_at' => now()->toISOString(),
            'granted_by' => auth()->id()
        ];
        
        $this->update(['special_permissions' => $currentPermissions]);
        
        return $this;
    }

    public function addRestriction($restriction, $reason = null)
    {
        $currentRestrictions = $this->restrictions ?: [];
        
        $currentRestrictions[] = [
            'restriction' => $restriction,
            'reason' => $reason,
            'added_at' => now()->toISOString(),
            'added_by' => auth()->id()
        ];
        
        $this->update(['restrictions' => $currentRestrictions]);
        
        return $this;
    }

    public function submitReport($title, $content, $stationId = null, $attachments = [])
    {
        if (!$this->is_active) {
            throw new \Exception('Seuls les observateurs actifs peuvent soumettre des rapports.');
        }
        
        // Créer le rapport (nécessite le modèle ObserverReport)
        $report = $this->reports()->create([
            'election_id' => $this->election_id,
            'voting_station_id' => $stationId,
            'title' => $title,
            'content' => $content,
            'attachments' => $attachments,
            'submitted_at' => now()
        ]);
        
        // Incrémenter le compteur de rapports
        $this->increment('reports_submitted');
        $this->update(['last_activity_at' => now()]);
        
        return $report;
    }

    public function updateActivity()
    {
        $this->update(['last_activity_at' => now()]);
        return $this;
    }

    public function renewAccreditation($newValidUntil)
    {
        if (!$this->is_active) {
            throw new \Exception('Seuls les observateurs actifs peuvent être renouvelés.');
        }
        
        $this->update(['valid_until' => $newValidUntil]);
        
        // Envoyer notification de renouvellement
        $this->sendRenewalNotification();
        
        return $this;
    }

    // Génération automatique des numéros
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($observer) {
            if (!$observer->observer_number) {
                $observer->observer_number = $observer->generateObserverNumber();
            }
        });
    }

    private function generateObserverNumber()
    {
        $prefix = 'OBS';
        $year = now()->year;
        $typeCode = strtoupper(substr($this->type, 0, 3));
        $sequence = str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$year}-{$typeCode}-{$sequence}";
    }

    private function generateBadgeNumber()
    {
        $prefix = 'BADGE';
        $electionCode = strtoupper(substr($this->election->code, 0, 3));
        $sequence = str_pad($this->id, 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$electionCode}-{$sequence}";
    }

    // Méthodes de notification
    public function sendAccreditationNotification()
    {
        // TODO: Implémenter l'envoi de notification d'accréditation
        // Notification::send($this->user, new ObserverAccreditationNotification($this));
    }

    public function sendRevocationNotification($reason)
    {
        // TODO: Implémenter l'envoi de notification de révocation
        // Notification::send($this->user, new ObserverRevocationNotification($this, $reason));
    }

    public function sendRenewalNotification()
    {
        // TODO: Implémenter l'envoi de notification de renouvellement
        // Notification::send($this->user, new ObserverRenewalNotification($this));
    }

    public function sendExpiryWarningNotification()
    {
        // TODO: Implémenter l'envoi de notification d'expiration imminente
        // Notification::send($this->user, new ObserverExpiryWarningNotification($this));
    }

    public function sendStationAssignmentNotification($stationIds)
    {
        // TODO: Implémenter l'envoi de notification d'affectation aux bureaux
        // Notification::send($this->user, new StationAssignmentNotification($this, $stationIds));
    }

    // Méthodes utilitaires
    public function canBeAccredited()
    {
        return $this->accreditation_status === 'pending';
    }

    public function canBeRevoked()
    {
        return $this->accreditation_status === 'accredited';
    }

    public function canBeSuspended()
    {
        return $this->accreditation_status === 'accredited';
    }

    public function canBeReinstated()
    {
        return $this->accreditation_status === 'suspended';
    }

    public function canAccessStation($stationId)
    {
        return $this->is_active && 
               $this->can_access_stations &&
               in_array($stationId, $this->assigned_stations ?: []);
    }

    public function hasPermission($permission)
    {
        if (!$this->has_special_permissions) {
            return false;
        }
        
        return collect($this->special_permissions)
                ->pluck('permission')
                ->contains($permission);
    }

    public function hasRestriction($restriction)
    {
        if (!$this->has_restrictions) {
            return false;
        }
        
        return collect($this->restrictions)
                ->pluck('restriction')
                ->contains($restriction);
    }

    public function generateCertificate()
    {
        return [
            'observer_name' => $this->user->name,
            'observer_number' => $this->observer_number,
            'badge_number' => $this->badge_number,
            'type' => $this->type_display,
            'organization' => $this->organization,
            'election' => $this->election->name,
            'valid_from' => $this->valid_from->format('d/m/Y'),
            'valid_until' => $this->valid_until->format('d/m/Y'),
            'access_level' => $this->access_level_display,
            'assigned_stations' => $this->assigned_stations_count,
            'issued_at' => now()->format('d/m/Y H:i:s'),
            'qr_code_data' => $this->generateQRCodeData()
        ];
    }

    private function generateQRCodeData()
    {
        return json_encode([
            'observer_id' => $this->id,
            'observer_number' => $this->observer_number,
            'election_id' => $this->election_id,
            'valid_until' => $this->valid_until->timestamp,
            'hash' => hash('sha256', $this->id . $this->observer_number . $this->election_id)
        ]);
    }

    // Méthodes statistiques
    public static function getElectionStats($electionId)
    {
        $observers = static::byElection($electionId)->get();
        
        if ($observers->isEmpty()) {
            return null;
        }
        
        return [
            'total' => $observers->count(),
            'accredited' => $observers->where('accreditation_status', 'accredited')->count(),
            'pending' => $observers->where('accreditation_status', 'pending')->count(),
            'active' => $observers->filter->is_active->count(),
            'expiring_soon' => $observers->filter->is_expiring->count(),
            'by_type' => $observers->groupBy('type')->map->count(),
            'with_reports' => $observers->where('reports_submitted', '>', 0)->count(),
            'total_reports' => $observers->sum('reports_submitted'),
            'recently_active' => $observers->recentlyActive()->count()
        ];
    }

    public static function getTypeStats($type)
    {
        $observers = static::byType($type)->get();
        
        return [
            'total' => $observers->count(),
            'active' => $observers->filter->is_active->count(),
            'average_reports' => $observers->avg('reports_submitted'),
            'organizations' => $observers->pluck('organization')->unique()->count()
        ];
    }

    public static function getActivityStats($electionId, $period = 'daily')
    {
        $observers = static::byElection($electionId)->active()->get();
        
        return [
            'total_active' => $observers->count(),
            'recently_active' => $observers->recentlyActive()->count(),
            'inactive' => $observers->where('last_activity_at', '<', now()->subDays(1))->count(),
            'most_active' => $observers->sortByDesc('reports_submitted')->take(5)
        ];
    }
}
