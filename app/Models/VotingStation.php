<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VotingStation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'address',
        'city',
        'country',
        'latitude',
        'longitude',
        'capacity',
        'consular_post_id',
        'equipment',
        'instructions',
        'status',
        'is_accessible'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'equipment' => 'array',
        'is_accessible' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($station) {
            if (empty($station->code)) {
                $station->code = static::generateStationCode();
            }
        });
    }

    // Relations
    public function consularPost()
    {
        return $this->belongsTo(ConsularPost::class);
    }

    public function voters()
    {
        return $this->hasMany(Voter::class);
    }

    public function electoralAgents()
    {
        return $this->hasMany(ElectoralAgent::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function votingResults()
    {
        return $this->hasMany(VotingResult::class);
    }

    public function incidents()
    {
        return $this->hasMany(ElectionIncident::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }

    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    public function scopeAccessible($query)
    {
        return $query->where('is_accessible', true);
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

    public function scopeWithCapacity($query, $minCapacity = null)
    {
        if ($minCapacity) {
            return $query->where('capacity', '>=', $minCapacity);
        }
        return $query;
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('address', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%");
        });
    }

    // Accesseurs
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'active' => 'Actif',
            'inactive' => 'Inactif',
            'maintenance' => 'Maintenance',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'active' => 'success',
            'inactive' => 'secondary',
            'maintenance' => 'warning',
            default => 'secondary'
        };
    }

    public function getFullAddressAttribute()
    {
        return "{$this->address}, {$this->city}, {$this->country}";
    }

    public function getRegisteredVotersCountAttribute()
    {
        return $this->voters()->approved()->count();
    }

    public function getTotalVotesCountAttribute()
    {
        return $this->votes()->count();
    }

    public function getCapacityUsageAttribute()
    {
        if ($this->capacity === 0) return 0;
        return round(($this->registered_voters_count / $this->capacity) * 100, 2);
    }

    public function getHasCoordinatesAttribute()
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }

    public function getGoogleMapsUrlAttribute()
    {
        if (!$this->has_coordinates) {
            return null;
        }
        
        return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
    }

    public function getEquipmentListAttribute()
    {
        return $this->equipment ? implode(', ', $this->equipment) : 'Aucun équipement renseigné';
    }

    // Méthodes métier
    public static function generateStationCode()
    {
        do {
            $code = 'BV-' . strtoupper(Str::random(6));
        } while (static::where('code', $code)->exists());
        
        return $code;
    }

    public function activate()
    {
        $this->update(['status' => 'active']);
        return $this;
    }

    public function deactivate()
    {
        $this->update(['status' => 'inactive']);
        return $this;
    }

    public function setMaintenance()
    {
        $this->update(['status' => 'maintenance']);
        return $this;
    }

    public function assignAgent($userId, $role)
    {
        return ElectoralAgent::create([
            'user_id' => $userId,
            'voting_station_id' => $this->id,
            'role' => $role,
            'status' => 'assigned'
        ]);
    }

    public function getDistanceFrom($latitude, $longitude)
    {
        if (!$this->has_coordinates) {
            return null;
        }
        
        // Formule haversine pour calculer la distance
        $earthRadius = 6371; // Rayon de la Terre en km
        
        $latDiff = deg2rad($this->latitude - $latitude);
        $lonDiff = deg2rad($this->longitude - $longitude);
        
        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos(deg2rad($latitude)) * cos(deg2rad($this->latitude)) *
             sin($lonDiff / 2) * sin($lonDiff / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return round($earthRadius * $c, 2);
    }

    public function getVotersInRadius($radiusKm = 10)
    {
        if (!$this->has_coordinates) {
            return collect();
        }
        
        return Voter::nearLocation($this->latitude, $this->longitude, $radiusKm)
                   ->approved()
                   ->whereNull('voting_station_id')
                   ->get();
    }

    public function assignNearbyVoters($radiusKm = 10, $maxVoters = null)
    {
        $availableVoters = $this->getVotersInRadius($radiusKm);
        
        if ($maxVoters) {
            $availableVoters = $availableVoters->take($maxVoters);
        }
        
        $assignedCount = 0;
        foreach ($availableVoters as $voter) {
            if ($this->registered_voters_count >= $this->capacity) {
                break;
            }
            
            $voter->assignToStation($this->id, 'automatic');
            $assignedCount++;
        }
        
        return $assignedCount;
    }

    public function getResultsForElection($electionId)
    {
        return $this->votingResults()
                   ->where('election_id', $electionId)
                   ->first();
    }

    public function hasResultsForElection($electionId)
    {
        return $this->votingResults()
                   ->where('election_id', $electionId)
                   ->where('status', 'validated')
                   ->exists();
    }

    public function getParticipationRateForElection($electionId)
    {
        $results = $this->getResultsForElection($electionId);
        
        if (!$results || $results->registered_voters === 0) {
            return 0;
        }
        
        return round(($results->total_votes / $results->registered_voters) * 100, 2);
    }

    // Méthodes utilitaires
    public function canAcceptMoreVoters()
    {
        return $this->status === 'active' && 
               $this->registered_voters_count < $this->capacity;
    }

    public function isOperational()
    {
        return $this->status === 'active' && 
               $this->electoralAgents()->where('status', 'assigned')->exists();
    }

    public function hasRequiredEquipment()
    {
        $requiredEquipment = ['urne', 'isoloir', 'table'];
        $stationEquipment = $this->equipment ?? [];
        
        foreach ($requiredEquipment as $equipment) {
            if (!in_array($equipment, $stationEquipment)) {
                return false;
            }
        }
        
        return true;
    }

    public function getQRCodeData()
    {
        return [
            'station_id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'address' => $this->full_address,
            'google_maps_url' => $this->google_maps_url
        ];
    }
}
