<?php

namespace App\Models\Elections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Vote extends Model
{
    use HasFactory;

    protected $table = 'votes';

    protected $fillable = [
        'electeur_id',
        'candidat_id',
        'bureau_id',
        'scrutin_id',
        'agent_id',
        'date_vote',
        'heure_vote',
        'hash_vote',
        'ip_address',
        'user_agent',
        'metadata',
        'is_valid'
    ];

    protected $casts = [
        'date_vote' => 'date',
        'heure_vote' => 'time',
        'metadata' => 'array',
        'is_valid' => 'boolean'
    ];

    // Relations
    public function electeur()
    {
        return $this->belongsTo(Electeur::class, 'electeur_id');
    }

    public function candidat()
    {
        return $this->belongsTo(Candidat::class, 'candidat_id');
    }

    public function bureau()
    {
        return $this->belongsTo(BureauVote::class, 'bureau_id');
    }

    public function scrutin()
    {
        return $this->belongsTo(ElectionScrutin::class, 'scrutin_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    // Scopes
    public function scopeValid($query)
    {
        return $query->where('is_valid', true);
    }

    public function scopeByScrutin($query, $scrutinId)
    {
        return $query->where('scrutin_id', $scrutinId);
    }

    public function scopeByBureau($query, $bureauId)
    {
        return $query->where('bureau_id', $bureauId);
    }

    public function scopeByCandidat($query, $candidatId)
    {
        return $query->where('candidat_id', $candidatId);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('date_vote', today());
    }

    public function scopeByPeriod($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date_vote', [$dateDebut, $dateFin]);
    }

    // Accesseurs
    public function getDateHeureVoteAttribute()
    {
        return $this->date_vote->format('d/m/Y') . ' à ' . $this->heure_vote->format('H:i');
    }

    public function getIsSecureAttribute()
    {
        return !empty($this->hash_vote);
    }

    // Méthodes statiques
    public static function enregistrerVote($electeurId, $candidatId, $bureauId, $scrutinId, $agentId, $metadata = [])
    {
        // Vérifier que l'électeur n'a pas déjà voté
        $voteExistant = self::where('electeur_id', $electeurId)
                           ->where('scrutin_id', $scrutinId)
                           ->exists();

        if ($voteExistant) {
            throw new \Exception('Cet électeur a déjà voté pour ce scrutin.');
        }

        // Générer un hash sécurisé pour le vote
        $hashVote = self::genererHashVote($electeurId, $candidatId, $bureauId, $scrutinId);

        // Créer le vote
        $vote = self::create([
            'electeur_id' => $electeurId,
            'candidat_id' => $candidatId,
            'bureau_id' => $bureauId,
            'scrutin_id' => $scrutinId,
            'agent_id' => $agentId,
            'date_vote' => now()->toDateString(),
            'heure_vote' => now()->toTimeString(),
            'hash_vote' => $hashVote,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => $metadata,
            'is_valid' => true
        ]);

        // Mettre à jour les compteurs
        $vote->candidat->increment('total_votes');
        $vote->bureau->increment('total_votes_cast');
        $vote->scrutin->increment('total_votes_cast');

        // Log d'activité (sans révéler le choix du candidat)
        activity()
            ->performedOn($vote)
            ->causedBy(User::find($agentId))
            ->withProperties([
                'action' => 'vote_recorded',
                'bureau_id' => $bureauId,
                'electeur_numero' => $vote->electeur->numero_electeur
            ])
            ->log('Vote enregistré');

        return $vote;
    }

    public static function genererHashVote($electeurId, $candidatId, $bureauId, $scrutinId)
    {
        $data = $electeurId . $candidatId . $bureauId . $scrutinId . now()->timestamp . config('app.key');
        return hash('sha256', $data);
    }

    public static function verifierIntegriteVote($voteId)
    {
        $vote = self::findOrFail($voteId);
        
        $hashAttendu = self::genererHashVote(
            $vote->electeur_id,
            $vote->candidat_id,
            $vote->bureau_id,
            $vote->scrutin_id
        );

        return $vote->hash_vote === $hashAttendu;
    }

    // Méthodes d'analyse
    public static function getStatistiquesVotes($scrutinId = null)
    {
        $query = self::valid();
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return [
            'total_votes' => $query->count(),
            'votes_aujourd_hui' => $query->clone()->today()->count(),
            'votes_par_heure' => $query->clone()
                                     ->selectRaw('HOUR(heure_vote) as heure, COUNT(*) as count')
                                     ->whereDate('date_vote', today())
                                     ->groupBy('heure')
                                     ->orderBy('heure')
                                     ->pluck('count', 'heure'),
            'votes_par_bureau' => $query->clone()
                                       ->join('bureaux_vote', 'votes.bureau_id', '=', 'bureaux_vote.id')
                                       ->selectRaw('bureaux_vote.nom, COUNT(*) as count')
                                       ->groupBy('bureaux_vote.id', 'bureaux_vote.nom')
                                       ->pluck('count', 'nom'),
            'votes_par_candidat' => $query->clone()
                                         ->join('candidats', 'votes.candidat_id', '=', 'candidats.id')
                                         ->selectRaw('CONCAT(candidats.prenom, " ", candidats.nom) as nom, COUNT(*) as count')
                                         ->groupBy('candidats.id', 'candidats.prenom', 'candidats.nom')
                                         ->pluck('count', 'nom')
        ];
    }

    public static function getEvolutionVotes($scrutinId, $periode = '24h')
    {
        $query = self::where('scrutin_id', $scrutinId)->valid();

        switch ($periode) {
            case '24h':
                return $query->selectRaw('HOUR(heure_vote) as periode, COUNT(*) as count')
                           ->whereDate('date_vote', today())
                           ->groupBy('periode')
                           ->orderBy('periode')
                           ->get();
            
            case '7d':
                return $query->selectRaw('DATE(date_vote) as periode, COUNT(*) as count')
                           ->where('date_vote', '>=', now()->subDays(7))
                           ->groupBy('periode')
                           ->orderBy('periode')
                           ->get();
            
            case '30d':
                return $query->selectRaw('DATE(date_vote) as periode, COUNT(*) as count')
                           ->where('date_vote', '>=', now()->subDays(30))
                           ->groupBy('periode')
                           ->orderBy('periode')
                           ->get();
            
            default:
                return collect();
        }
    }

    public static function detecterAnomalies($scrutinId)
    {
        $anomalies = [];

        // Votes multiples du même électeur
        $votesMultiples = self::where('scrutin_id', $scrutinId)
                             ->selectRaw('electeur_id, COUNT(*) as count')
                             ->groupBy('electeur_id')
                             ->having('count', '>', 1)
                             ->get();

        if ($votesMultiples->count() > 0) {
            $anomalies[] = [
                'type' => 'votes_multiples',
                'count' => $votesMultiples->count(),
                'description' => 'Électeurs ayant voté plusieurs fois'
            ];
        }

        // Votes en dehors des heures d'ouverture
        $votesHorsHeures = self::where('scrutin_id', $scrutinId)
                              ->where(function($query) {
                                  $query->whereTime('heure_vote', '<', '08:00')
                                        ->orWhereTime('heure_vote', '>', '18:00');
                              })
                              ->count();

        if ($votesHorsHeures > 0) {
            $anomalies[] = [
                'type' => 'votes_hors_heures',
                'count' => $votesHorsHeures,
                'description' => 'Votes enregistrés en dehors des heures d\'ouverture'
            ];
        }

        // Pics de votes suspects (plus de 50 votes en 5 minutes)
        $picsVotes = self::where('scrutin_id', $scrutinId)
                        ->selectRaw('DATE(date_vote) as date, HOUR(heure_vote) as heure, FLOOR(MINUTE(heure_vote)/5) as tranche, COUNT(*) as count')
                        ->groupBy('date', 'heure', 'tranche')
                        ->having('count', '>', 50)
                        ->get();

        if ($picsVotes->count() > 0) {
            $anomalies[] = [
                'type' => 'pics_votes',
                'count' => $picsVotes->count(),
                'description' => 'Pics de votes suspects détectés'
            ];
        }

        return $anomalies;
    }

    // Méthodes d'export
    public function getDataForExport()
    {
        return [
            'id' => $this->id,
            'date_heure_vote' => $this->date_heure_vote,
            'electeur_numero' => $this->electeur->numero_electeur,
            'candidat_nom' => $this->candidat->nom_complet,
            'candidat_numero' => $this->candidat->numero_bulletin,
            'bureau_nom' => $this->bureau->nom,
            'agent_nom' => $this->agent->name,
            'hash_vote' => substr($this->hash_vote, 0, 8) . '...',
            'is_valid' => $this->is_valid ? 'Oui' : 'Non'
        ];
    }

    // Méthodes de sécurité
    public function invalider($motif, $user)
    {
        $this->update([
            'is_valid' => false,
            'metadata' => array_merge($this->metadata ?? [], [
                'invalidated_by' => $user->id,
                'invalidated_at' => now(),
                'invalidation_reason' => $motif
            ])
        ]);

        // Décrémenter les compteurs
        $this->candidat->decrement('total_votes');
        $this->bureau->decrement('total_votes_cast');
        $this->scrutin->decrement('total_votes_cast');

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($user)
            ->withProperties([
                'action' => 'vote_invalidated',
                'motif' => $motif
            ])
            ->log('Vote invalidé');

        return $this;
    }

    public function restaurer($user)
    {
        $this->update([
            'is_valid' => true,
            'metadata' => array_merge($this->metadata ?? [], [
                'restored_by' => $user->id,
                'restored_at' => now()
            ])
        ]);

        // Incrémenter les compteurs
        $this->candidat->increment('total_votes');
        $this->bureau->increment('total_votes_cast');
        $this->scrutin->increment('total_votes_cast');

        return $this;
    }
}
