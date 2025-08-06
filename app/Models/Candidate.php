<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'citizen_id',
        'first_name',
        'last_name',
        'date_of_birth',
        'nationality',
        'profession',
        'political_party',
        'biography',
        'photo_url',
        'manifesto_url',
        'contact_email',
        'contact_phone',
        'order_on_ballot',
        'is_active',
        'withdrawal_date',
        'withdrawal_reason'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'withdrawal_date' => 'datetime',
        'is_active' => 'boolean'
    ];

    protected $appends = [
        'full_name',
        'age',
        'status_display',
        'status_color'
    ];

    // Relations
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function citizen()
    {
        return $this->belongsTo(Citizen::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function votingResults()
    {
        return $this->hasMany(VotingResult::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->whereNull('withdrawal_date');
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false)
                    ->orWhereNotNull('withdrawal_date');
    }

    public function scopeByElection($query, $electionId)
    {
        return $query->where('election_id', $electionId);
    }

    public function scopeByParty($query, $party)
    {
        return $query->where('political_party', $party);
    }

    public function scopeOrderedByBallot($query)
    {
        return $query->orderBy('order_on_ballot', 'asc');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('political_party', 'like', "%{$search}%")
              ->orWhere('profession', 'like', "%{$search}%");
        });
    }

    // Accesseurs
    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public function getStatusDisplayAttribute()
    {
        if (!$this->is_active) {
            return 'Inactif';
        }
        
        if ($this->withdrawal_date) {
            return 'Retiré';
        }
        
        return 'Actif';
    }

    public function getStatusColorAttribute()
    {
        if (!$this->is_active) {
            return 'secondary';
        }
        
        if ($this->withdrawal_date) {
            return 'warning';
        }
        
        return 'success';
    }

    public function getTotalVotesAttribute()
    {
        return $this->votes()->count();
    }

    public function getVotePercentageAttribute()
    {
        $totalVotes = $this->election->votes()->count();
        
        if ($totalVotes === 0) {
            return 0;
        }
        
        return round(($this->total_votes / $totalVotes) * 100, 2);
    }

    public function getPhotoUrlAttribute($value)
    {
        if ($value && !Str::startsWith($value, ['http://', 'https://'])) {
            return asset('storage/' . $value);
        }
        
        return $value ?: asset('assets/img/avatars/candidate-default.png');
    }

    public function getManifestoUrlAttribute($value)
    {
        if ($value && !Str::startsWith($value, ['http://', 'https://'])) {
            return asset('storage/' . $value);
        }
        
        return $value;
    }

    public function getIsWithdrawnAttribute()
    {
        return !is_null($this->withdrawal_date);
    }

    public function getCanWithdrawAttribute()
    {
        return $this->is_active && 
               !$this->is_withdrawn && 
               $this->election->status !== 'completed';
    }

    // Méthodes métier
    public function activate()
    {
        $this->update([
            'is_active' => true,
            'withdrawal_date' => null,
            'withdrawal_reason' => null
        ]);
        
        return $this;
    }

    public function deactivate()
    {
        $this->update(['is_active' => false]);
        return $this;
    }

    public function withdraw($reason = null)
    {
        $this->update([
            'is_active' => false,
            'withdrawal_date' => now(),
            'withdrawal_reason' => $reason
        ]);
        
        // Notifier l'élection du retrait
        $this->election->sendNotificationToVoters(
            'candidate_withdrawal',
            [
                'candidate_name' => $this->full_name,
                'reason' => $reason
            ]
        );
        
        return $this;
    }

    public function reinstate()
    {
        if ($this->election->status === 'draft' || $this->election->status === 'active') {
            $this->update([
                'is_active' => true,
                'withdrawal_date' => null,
                'withdrawal_reason' => null
            ]);
            
            return $this;
        }
        
        throw new \Exception('Cannot reinstate candidate after voting has started.');
    }

    public function updateBallotOrder($newOrder)
    {
        // Vérifier que l'ordre n'est pas déjà pris
        $existingCandidate = static::where('election_id', $this->election_id)
                                  ->where('order_on_ballot', $newOrder)
                                  ->where('id', '!=', $this->id)
                                  ->first();
        
        if ($existingCandidate) {
            // Échanger les ordres
            $existingCandidate->update(['order_on_ballot' => $this->order_on_ballot]);
        }
        
        $this->update(['order_on_ballot' => $newOrder]);
        return $this;
    }

    public function getResultsForStation($stationId)
    {
        return $this->votingResults()
                   ->where('voting_station_id', $stationId)
                   ->first();
    }

    public function getTotalResultsForElection()
    {
        return $this->votingResults()
                   ->where('election_id', $this->election_id)
                   ->sum('votes_received');
    }

    public function getRankInElection()
    {
        $candidates = static::byElection($this->election_id)
                           ->active()
                           ->get()
                           ->sortByDesc('total_votes')
                           ->values();
        
        $rank = $candidates->search(function ($candidate) {
            return $candidate->id === $this->id;
        });
        
        return $rank !== false ? $rank + 1 : null;
    }

    public function isLeading()
    {
        return $this->getRankInElection() === 1;
    }

    public function getVotesInStation($stationId)
    {
        return $this->votes()
                   ->where('voting_station_id', $stationId)
                   ->count();
    }

    public function getStrongestStations($limit = 5)
    {
        return $this->votingResults()
                   ->with('votingStation')
                   ->orderByDesc('votes_received')
                   ->limit($limit)
                   ->get();
    }

    public function getWeakestStations($limit = 5)
    {
        return $this->votingResults()
                   ->with('votingStation')
                   ->orderBy('votes_received', 'asc')
                   ->limit($limit)
                   ->get();
    }

    // Méthodes utilitaires
    public function canBeModified()
    {
        return $this->election->status === 'draft';
    }

    public function hasCompleteProfile()
    {
        return !empty($this->first_name) &&
               !empty($this->last_name) &&
               !empty($this->date_of_birth) &&
               !empty($this->nationality) &&
               !empty($this->profession) &&
               !empty($this->biography);
    }

    public function getProfileCompletionPercentage()
    {
        $requiredFields = [
            'first_name', 'last_name', 'date_of_birth', 
            'nationality', 'profession', 'biography'
        ];
        
        $optionalFields = [
            'political_party', 'photo_url', 'manifesto_url',
            'contact_email', 'contact_phone'
        ];
        
        $completedRequired = 0;
        foreach ($requiredFields as $field) {
            if (!empty($this->$field)) {
                $completedRequired++;
            }
        }
        
        $completedOptional = 0;
        foreach ($optionalFields as $field) {
            if (!empty($this->$field)) {
                $completedOptional++;
            }
        }
        
        $requiredWeight = 70; // 70% pour les champs obligatoires
        $optionalWeight = 30; // 30% pour les champs optionnels
        
        $requiredPercentage = (count($requiredFields) > 0) ? 
            ($completedRequired / count($requiredFields)) * $requiredWeight : 0;
        
        $optionalPercentage = (count($optionalFields) > 0) ? 
            ($completedOptional / count($optionalFields)) * $optionalWeight : 0;
        
        return round($requiredPercentage + $optionalPercentage, 1);
    }

    public function generateQRCode()
    {
        return [
            'candidate_id' => $this->id,
            'name' => $this->full_name,
            'election' => $this->election->name,
            'ballot_order' => $this->order_on_ballot,
            'party' => $this->political_party
        ];
    }
}
