<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'voter_id',
        'candidate_id',
        'voting_station_id',
        'vote_type',
        'vote_signature',
        'vote_hash',
        'cast_at',
        'verified_at',
        'verification_method',
        'metadata'
    ];

    protected $casts = [
        'cast_at' => 'datetime',
        'verified_at' => 'datetime',
        'metadata' => 'array'
    ];

    protected $hidden = [
        'vote_signature',
        'vote_hash'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($vote) {
            $vote->vote_hash = static::generateVoteHash($vote);
            $vote->cast_at = $vote->cast_at ?: now();
        });
    }

    // Relations
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function voter()
    {
        return $this->belongsTo(Voter::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function votingStation()
    {
        return $this->belongsTo(VotingStation::class);
    }

    // Scopes
    public function scopeByElection($query, $electionId)
    {
        return $query->where('election_id', $electionId);
    }

    public function scopeByCandidate($query, $candidateId)
    {
        return $query->where('candidate_id', $candidateId);
    }

    public function scopeByStation($query, $stationId)
    {
        return $query->where('voting_station_id', $stationId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('vote_type', $type);
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('verified_at');
    }

    public function scopeUnverified($query)
    {
        return $query->whereNull('verified_at');
    }

    public function scopeCastBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('cast_at', [$startDate, $endDate]);
    }

    public function scopeCastToday($query)
    {
        return $query->whereDate('cast_at', today());
    }

    // Accesseurs
    public function getIsVerifiedAttribute()
    {
        return !is_null($this->verified_at);
    }

    public function getVoteTypeDisplayAttribute()
    {
        return match($this->vote_type) {
            'regular' => 'Vote régulier',
            'blank' => 'Vote blanc',
            'null' => 'Vote nul',
            'proxy' => 'Vote par procuration',
            default => ucfirst($this->vote_type)
        };
    }

    public function getVoteTypeColorAttribute()
    {
        return match($this->vote_type) {
            'regular' => 'success',
            'blank' => 'warning',
            'null' => 'danger',
            'proxy' => 'info',
            default => 'secondary'
        };
    }

    public function getTimeSinceCastAttribute()
    {
        return $this->cast_at ? $this->cast_at->diffForHumans() : null;
    }

    public function getVerificationStatusAttribute()
    {
        if ($this->is_verified) {
            return 'Vérifié';
        }
        
        return 'En attente de vérification';
    }

    public function getVerificationStatusColorAttribute()
    {
        return $this->is_verified ? 'success' : 'warning';
    }

    // Méthodes métier
    public static function generateVoteHash($vote)
    {
        $data = [
            'election_id' => $vote->election_id,
            'voter_id' => $vote->voter_id,
            'candidate_id' => $vote->candidate_id,
            'voting_station_id' => $vote->voting_station_id,
            'timestamp' => $vote->cast_at ?: now()->toISOString()
        ];
        
        return hash('sha256', json_encode($data) . config('app.key'));
    }

    public function verify($method = 'manual')
    {
        $this->update([
            'verified_at' => now(),
            'verification_method' => $method
        ]);
        
        return $this;
    }

    public function unverify()
    {
        $this->update([
            'verified_at' => null,
            'verification_method' => null
        ]);
        
        return $this;
    }

    public function isValidHash()
    {
        $expectedHash = static::generateVoteHash($this);
        return hash_equals($this->vote_hash, $expectedHash);
    }

    public function addMetadata($key, $value)
    {
        $metadata = $this->metadata ?: [];
        $metadata[$key] = $value;
        
        $this->update(['metadata' => $metadata]);
        return $this;
    }

    public function getMetadata($key, $default = null)
    {
        return data_get($this->metadata, $key, $default);
    }

    public function hasMetadata($key)
    {
        return array_key_exists($key, $this->metadata ?: []);
    }

    public function generateReceipt()
    {
        return [
            'vote_id' => $this->id,
            'election' => $this->election->name,
            'voting_station' => $this->votingStation->name,
            'cast_at' => $this->cast_at->format('d/m/Y H:i:s'),
            'verification_code' => substr($this->vote_hash, 0, 8),
            'status' => $this->verification_status
        ];
    }

    // Méthodes de validation
    public function validateVoteIntegrity()
    {
        $errors = [];
        
        // Vérifier le hash
        if (!$this->isValidHash()) {
            $errors[] = 'Hash de vote invalide';
        }
        
        // Vérifier que l'électeur est autorisé à voter
        if (!$this->voter->canVote()) {
            $errors[] = 'Électeur non autorisé à voter';
        }
        
        // Vérifier que le candidat est actif
        if ($this->candidate && !$this->candidate->is_active) {
            $errors[] = 'Candidat inactif';
        }
        
        // Vérifier que le bureau de vote est opérationnel
        if (!$this->votingStation->isOperational()) {
            $errors[] = 'Bureau de vote non opérationnel';
        }
        
        // Vérifier que le vote est dans la période autorisée
        $election = $this->election;
        if ($election->status !== 'voting') {
            $errors[] = 'Vote hors période autorisée';
        }
        
        return $errors;
    }

    public function isValid()
    {
        return empty($this->validateVoteIntegrity());
    }

    // Méthodes statistiques
    public static function getVotesByHour($electionId, $date = null)
    {
        $date = $date ?: today();
        
        return static::byElection($electionId)
                    ->whereDate('cast_at', $date)
                    ->selectRaw('HOUR(cast_at) as hour, COUNT(*) as votes')
                    ->groupBy('hour')
                    ->orderBy('hour')
                    ->get()
                    ->pluck('votes', 'hour')
                    ->toArray();
    }

    public static function getVotesByStation($electionId)
    {
        return static::byElection($electionId)
                    ->with('votingStation')
                    ->selectRaw('voting_station_id, COUNT(*) as votes')
                    ->groupBy('voting_station_id')
                    ->orderByDesc('votes')
                    ->get();
    }

    public static function getVotesByCandidate($electionId)
    {
        return static::byElection($electionId)
                    ->with('candidate')
                    ->selectRaw('candidate_id, COUNT(*) as votes')
                    ->groupBy('candidate_id')
                    ->orderByDesc('votes')
                    ->get();
    }

    public static function getVotesByType($electionId)
    {
        return static::byElection($electionId)
                    ->selectRaw('vote_type, COUNT(*) as votes')
                    ->groupBy('vote_type')
                    ->orderByDesc('votes')
                    ->get()
                    ->pluck('votes', 'vote_type')
                    ->toArray();
    }

    public static function getTurnoutRate($electionId, $stationId = null)
    {
        $votesQuery = static::byElection($electionId);
        $votersQuery = Voter::approved();
        
        if ($stationId) {
            $votesQuery->byStation($stationId);
            $votersQuery->where('voting_station_id', $stationId);
        }
        
        $totalVotes = $votesQuery->count();
        $totalVoters = $votersQuery->count();
        
        if ($totalVoters === 0) {
            return 0;
        }
        
        return round(($totalVotes / $totalVoters) * 100, 2);
    }

    // Méthodes utilitaires
    public function canBeModified()
    {
        return !$this->is_verified && 
               $this->election->status === 'voting';
    }

    public function getAuditTrail()
    {
        return [
            'vote_id' => $this->id,
            'cast_at' => $this->cast_at,
            'verified_at' => $this->verified_at,
            'verification_method' => $this->verification_method,
            'hash_valid' => $this->isValidHash(),
            'integrity_check' => $this->isValid(),
            'metadata' => $this->metadata
        ];
    }

    public function anonymize()
    {
        // Supprimer les données personnelles tout en gardant les statistiques
        $this->update([
            'voter_id' => null,
            'vote_signature' => null,
            'metadata' => array_except($this->metadata ?: [], [
                'voter_ip', 'user_agent', 'device_info'
            ])
        ]);
        
        return $this;
    }
}
