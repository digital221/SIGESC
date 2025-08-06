<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Voter extends Model
{
    use HasFactory;

    protected $fillable = [
        'voter_number',
        'citizen_id',
        'nin',
        'consular_card_number',
        'first_name',
        'last_name',
        'birth_date',
        'birth_place',
        'nationality',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'latitude',
        'longitude',
        'id_document_path',
        'photo_path',
        'voting_station_id',
        'assignment_method',
        'status',
        'rejection_reason',
        'approved_at',
        'approved_by',
        'metadata'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'approved_at' => 'datetime',
        'metadata' => 'array'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($voter) {
            if (empty($voter->voter_number)) {
                $voter->voter_number = static::generateVoterNumber();
            }
        });
    }

    // Relations
    public function citizen()
    {
        return $this->belongsTo(Citizen::class);
    }

    public function votingStation()
    {
        return $this->belongsTo(VotingStation::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function notifications()
    {
        return $this->hasMany(ElectionNotification::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }

    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    public function scopeByStation($query, $stationId)
    {
        return $query->where('voting_station_id', $stationId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('voter_number', 'like', "%{$search}%")
              ->orWhere('nin', 'like', "%{$search}%")
              ->orWhere('consular_card_number', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    public function scopeNearLocation($query, $latitude, $longitude, $radiusKm = 50)
    {
        return $query->whereRaw(
            "(
                6371 * acos(
                    cos(radians(?)) * 
                    cos(radians(latitude)) * 
                    cos(radians(longitude) - radians(?)) + 
                    sin(radians(?)) * 
                    sin(radians(latitude))
                )
            ) <= ?",
            [$latitude, $longitude, $latitude, $radiusKm]
        );
    }

    // Accesseurs
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'suspended' => 'Suspendu',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'suspended' => 'secondary',
            default => 'secondary'
        };
    }

    public function getAgeAttribute()
    {
        return $this->birth_date ? $this->birth_date->age : null;
    }

    public function getHasVotedAttribute()
    {
        return $this->votes()->exists();
    }

    public function getAssignmentMethodDisplayAttribute()
    {
        return match($this->assignment_method) {
            'automatic' => 'Automatique',
            'manual' => 'Manuelle',
            default => ucfirst($this->assignment_method)
        };
    }

    // Méthodes métier
    public static function generateVoterNumber()
    {
        $year = date('Y');
        $prefix = "EL-{$year}-";
        
        do {
            $number = $prefix . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
        } while (static::where('voter_number', $number)->exists());
        
        return $number;
    }

    public function approve($approvedBy = null)
    {
        $this->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $approvedBy,
            'rejection_reason' => null
        ]);
        
        // Assigner automatiquement un bureau de vote si pas déjà fait
        if (!$this->voting_station_id) {
            $this->assignToNearestStation();
        }
        
        // Envoyer notification d'approbation
        $this->sendApprovalNotification();
        
        return $this;
    }

    public function reject($reason, $rejectedBy = null)
    {
        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'approved_at' => null,
            'approved_by' => null
        ]);
        
        // Envoyer notification de rejet
        $this->sendRejectionNotification($reason);
        
        return $this;
    }

    public function suspend($reason = null)
    {
        $this->update([
            'status' => 'suspended',
            'metadata' => array_merge($this->metadata ?? [], [
                'suspension_reason' => $reason,
                'suspended_at' => now()
            ])
        ]);
        
        return $this;
    }

    public function assignToStation($stationId, $method = 'manual')
    {
        $this->update([
            'voting_station_id' => $stationId,
            'assignment_method' => $method
        ]);
        
        // Envoyer notification de changement de bureau
        if ($method === 'manual') {
            $this->sendStationChangeNotification();
        }
        
        return $this;
    }

    public function assignToNearestStation()
    {
        if (!$this->latitude || !$this->longitude) {
            return false;
        }
        
        $nearestStation = VotingStation::active()
            ->whereRaw(
                "(
                    6371 * acos(
                        cos(radians(?)) * 
                        cos(radians(latitude)) * 
                        cos(radians(longitude) - radians(?)) + 
                        sin(radians(?)) * 
                        sin(radians(latitude))
                    )
                ) <= 100", // Dans un rayon de 100km
                [$this->latitude, $this->longitude, $this->latitude]
            )
            ->orderByRaw(
                "(
                    6371 * acos(
                        cos(radians(?)) * 
                        cos(radians(latitude)) * 
                        cos(radians(longitude) - radians(?)) + 
                        sin(radians(?)) * 
                        sin(radians(latitude))
                    )
                )",
                [$this->latitude, $this->longitude, $this->latitude]
            )
            ->first();
        
        if ($nearestStation) {
            $this->assignToStation($nearestStation->id, 'automatic');
            return true;
        }
        
        return false;
    }

    public function getDistanceToStation()
    {
        if (!$this->votingStation || !$this->latitude || !$this->longitude) {
            return null;
        }
        
        $station = $this->votingStation;
        if (!$station->latitude || !$station->longitude) {
            return null;
        }
        
        // Formule haversine pour calculer la distance
        $earthRadius = 6371; // Rayon de la Terre en km
        
        $latDiff = deg2rad($station->latitude - $this->latitude);
        $lonDiff = deg2rad($station->longitude - $this->longitude);
        
        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos(deg2rad($this->latitude)) * cos(deg2rad($station->latitude)) *
             sin($lonDiff / 2) * sin($lonDiff / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return round($earthRadius * $c, 2);
    }

    // Méthodes de notification
    private function sendApprovalNotification()
    {
        // Implémentation des notifications d'approbation
        // Sera développée avec le service de notifications
    }

    private function sendRejectionNotification($reason)
    {
        // Implémentation des notifications de rejet
    }

    private function sendStationChangeNotification()
    {
        // Implémentation des notifications de changement de bureau
    }

    // Méthodes utilitaires
    public function canVote()
    {
        return $this->status === 'approved' && 
               $this->voting_station_id && 
               !$this->has_voted;
    }

    public function isEligible()
    {
        return $this->age >= 18 && 
               $this->nationality === 'Sénégalaise';
    }

    public function hasRequiredDocuments()
    {
        return !empty($this->id_document_path) && 
               !empty($this->photo_path);
    }
}
