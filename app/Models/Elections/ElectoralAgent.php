<?php

namespace App\Models\Elections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class ElectoralAgent extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'electoral_agents';

    protected $fillable = [
        'user_id',
        'scrutin_id',
        'bureau_id',
        'role_agent',
        'niveau_acces',
        'numero_agent',
        'date_nomination',
        'date_debut_service',
        'date_fin_service',
        'status',
        'formations_suivies',
        'certifications',
        'performance_score',
        'nombre_votes_traites',
        'nombre_incidents_geres',
        'evaluations',
        'metadata',
        'is_active'
    ];

    protected $casts = [
        'date_nomination' => 'date',
        'date_debut_service' => 'datetime',
        'date_fin_service' => 'datetime',
        'formations_suivies' => 'array',
        'certifications' => 'array',
        'performance_score' => 'decimal:2',
        'nombre_votes_traites' => 'integer',
        'nombre_incidents_geres' => 'integer',
        'evaluations' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean'
    ];

    // Constantes pour les rôles
    const ROLE_PRESIDENT = 'president';
    const ROLE_ASSESSEUR = 'assesseur';
    const ROLE_SECRETAIRE = 'secretaire';
    const ROLE_SCRUTATEUR = 'scrutateur';
    const ROLE_SUPERVISEUR = 'superviseur';
    const ROLE_COORDINATEUR = 'coordinateur';

    // Constantes pour les niveaux d'accès
    const NIVEAU_BUREAU = 'bureau';
    const NIVEAU_REGIONAL = 'regional';
    const NIVEAU_NATIONAL = 'national';

    // Constantes pour les statuts
    const STATUS_ACTIF = 'actif';
    const STATUS_INACTIF = 'inactif';
    const STATUS_SUSPENDU = 'suspendu';
    const STATUS_FORME = 'forme';
    const STATUS_CERTIFIE = 'certifie';

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scrutin()
    {
        return $this->belongsTo(ElectionScrutin::class, 'scrutin_id');
    }

    public function bureau()
    {
        return $this->belongsTo(BureauVote::class, 'bureau_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'agent_id', 'user_id');
    }

    public function incidents()
    {
        return $this->hasMany(IncidentElectoral::class, 'assigne_a', 'user_id');
    }

    public function formations()
    {
        return $this->hasMany(TrainingSession::class, 'agent_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', self::STATUS_ACTIF);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role_agent', $role);
    }

    public function scopeByNiveau($query, $niveau)
    {
        return $query->where('niveau_acces', $niveau);
    }

    public function scopeByScrutin($query, $scrutinId)
    {
        return $query->where('scrutin_id', $scrutinId);
    }

    public function scopeByBureau($query, $bureauId)
    {
        return $query->where('bureau_id', $bureauId);
    }

    public function scopeCertifies($query)
    {
        return $query->where('status', self::STATUS_CERTIFIE);
    }

    public function scopeEnService($query)
    {
        return $query->where('date_debut_service', '<=', now())
                    ->where('date_fin_service', '>=', now());
    }

    // Accesseurs
    public function getRoleDisplayAttribute()
    {
        return match($this->role_agent) {
            self::ROLE_PRESIDENT => 'Président de Bureau',
            self::ROLE_ASSESSEUR => 'Assesseur',
            self::ROLE_SECRETAIRE => 'Secrétaire',
            self::ROLE_SCRUTATEUR => 'Scrutateur',
            self::ROLE_SUPERVISEUR => 'Superviseur',
            self::ROLE_COORDINATEUR => 'Coordinateur',
            default => ucfirst($this->role_agent)
        };
    }

    public function getNiveauDisplayAttribute()
    {
        return match($this->niveau_acces) {
            self::NIVEAU_BUREAU => 'Bureau de Vote',
            self::NIVEAU_REGIONAL => 'Régional',
            self::NIVEAU_NATIONAL => 'National',
            default => ucfirst($this->niveau_acces)
        };
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            self::STATUS_ACTIF => 'Actif',
            self::STATUS_INACTIF => 'Inactif',
            self::STATUS_SUSPENDU => 'Suspendu',
            self::STATUS_FORME => 'Formé',
            self::STATUS_CERTIFIE => 'Certifié',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_ACTIF => 'success',
            self::STATUS_INACTIF => 'secondary',
            self::STATUS_SUSPENDU => 'danger',
            self::STATUS_FORME => 'info',
            self::STATUS_CERTIFIE => 'primary',
            default => 'secondary'
        };
    }

    public function getEstEnServiceAttribute()
    {
        return $this->date_debut_service <= now() && $this->date_fin_service >= now();
    }

    public function getEstCertifieAttribute()
    {
        return $this->status === self::STATUS_CERTIFIE;
    }

    public function getTauxPerformanceAttribute()
    {
        if ($this->nombre_votes_traites === 0) {
            return 0;
        }

        // Calcul basé sur la vitesse de traitement et la précision
        $vitesseMoyenne = $this->nombre_votes_traites / max(1, $this->getHeuresService());
        $precisionScore = $this->performance_score ?? 0;
        
        return min(100, ($vitesseMoyenne * 10) + $precisionScore);
    }

    public function getHeuresService()
    {
        if (!$this->date_debut_service) {
            return 0;
        }

        $fin = $this->date_fin_service ?? now();
        return $this->date_debut_service->diffInHours($fin);
    }

    // Méthodes métier
    public function nommer($role, $bureau, $dateDebut, $dateFin, $nominateur)
    {
        // Générer un numéro d'agent unique
        $numeroAgent = $this->genererNumeroAgent();

        $this->update([
            'role_agent' => $role,
            'bureau_id' => $bureau->id,
            'numero_agent' => $numeroAgent,
            'date_nomination' => now(),
            'date_debut_service' => $dateDebut,
            'date_fin_service' => $dateFin,
            'status' => self::STATUS_ACTIF,
            'metadata' => array_merge($this->metadata ?? [], [
                'nomme_par' => $nominateur->id,
                'nomme_le' => now()
            ])
        ]);

        // Notification UltraMsg
        if ($this->user->phone) {
            app('ultramsg')->sendMessage(
                $this->user->phone,
                "🎖️ NOMINATION AGENT ÉLECTORAL\n\n" .
                "Félicitations {$this->user->name}!\n" .
                "Vous avez été nommé(e) agent électoral.\n\n" .
                "📋 N° Agent: {$numeroAgent}\n" .
                "👤 Rôle: {$this->role_display}\n" .
                "📍 Bureau: {$bureau->nom}\n" .
                "🗳️ Scrutin: {$this->scrutin->title}\n\n" .
                "📅 Service: du {$dateDebut->format('d/m/Y')} au {$dateFin->format('d/m/Y')}\n\n" .
                "Votre formation débutera prochainement."
            );
        }

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($nominateur)
            ->withProperties([
                'action' => 'agent_nominated',
                'role' => $role,
                'bureau' => $bureau->nom,
                'numero_agent' => $numeroAgent
            ])
            ->log('Agent électoral nommé');

        return $this;
    }

    public function former($formation, $formateur, $dateFormation = null)
    {
        $formations = $this->formations_suivies ?? [];
        $formations[] = [
            'nom' => $formation,
            'formateur' => $formateur->name,
            'date' => $dateFormation ?? now(),
            'statut' => 'complete'
        ];

        $this->update([
            'formations_suivies' => $formations,
            'status' => self::STATUS_FORME
        ]);

        // Notification UltraMsg
        if ($this->user->phone) {
            app('ultramsg')->sendMessage(
                $this->user->phone,
                "📚 FORMATION COMPLÉTÉE\n\n" .
                "Bonjour {$this->user->name},\n\n" .
                "Vous avez complété la formation:\n" .
                "📖 {$formation}\n" .
                "👨‍🏫 Formateur: {$formateur->name}\n\n" .
                "Votre statut a été mis à jour."
            );
        }

        return $this;
    }

    public function certifier($certification, $certificateur)
    {
        $certifications = $this->certifications ?? [];
        $certifications[] = [
            'nom' => $certification,
            'certificateur' => $certificateur->name,
            'date' => now(),
            'valide_jusqu' => now()->addYear()
        ];

        $this->update([
            'certifications' => $certifications,
            'status' => self::STATUS_CERTIFIE
        ]);

        // Notification UltraMsg
        if ($this->user->phone) {
            app('ultramsg')->sendMessage(
                $this->user->phone,
                "🏆 CERTIFICATION OBTENUE\n\n" .
                "Félicitations {$this->user->name}!\n\n" .
                "Vous avez obtenu la certification:\n" .
                "🎖️ {$certification}\n" .
                "✅ Certifié par: {$certificateur->name}\n" .
                "📅 Valide jusqu'au: " . now()->addYear()->format('d/m/Y') . "\n\n" .
                "Vous êtes maintenant pleinement qualifié(e)."
            );
        }

        return $this;
    }

    public function evaluer($score, $commentaires, $evaluateur)
    {
        $evaluations = $this->evaluations ?? [];
        $evaluations[] = [
            'score' => $score,
            'commentaires' => $commentaires,
            'evaluateur' => $evaluateur->name,
            'date' => now()
        ];

        // Calculer le nouveau score de performance
        $scoresTotal = collect($evaluations)->avg('score');

        $this->update([
            'evaluations' => $evaluations,
            'performance_score' => $scoresTotal
        ]);

        return $this;
    }

    public function enregistrerVote($electeurId, $candidatId)
    {
        // Incrémenter le compteur de votes traités
        $this->increment('nombre_votes_traites');

        // Enregistrer le vote
        $vote = Vote::enregistrerVote(
            $electeurId,
            $candidatId,
            $this->bureau_id,
            $this->scrutin_id,
            $this->user_id
        );

        // Mettre à jour les statistiques de performance
        $this->calculerPerformance();

        return $vote;
    }

    public function gererIncident($incidentId)
    {
        $incident = IncidentElectoral::findOrFail($incidentId);
        
        $incident->update([
            'assigne_a' => $this->user_id,
            'status' => IncidentElectoral::STATUS_EN_COURS
        ]);

        $this->increment('nombre_incidents_geres');

        return $incident;
    }

    public function suspendre($motif, $suspendeur)
    {
        $this->update([
            'status' => self::STATUS_SUSPENDU,
            'metadata' => array_merge($this->metadata ?? [], [
                'suspension_motif' => $motif,
                'suspendu_par' => $suspendeur->id,
                'suspendu_le' => now()
            ])
        ]);

        // Notification UltraMsg
        if ($this->user->phone) {
            app('ultramsg')->sendMessage(
                $this->user->phone,
                "⚠️ SUSPENSION TEMPORAIRE\n\n" .
                "Bonjour {$this->user->name},\n\n" .
                "Votre fonction d'agent électoral a été temporairement suspendue.\n\n" .
                "Motif: {$motif}\n\n" .
                "Contactez votre superviseur pour plus d'informations."
            );
        }

        return $this;
    }

    // Méthodes utilitaires
    private function genererNumeroAgent()
    {
        $rolePrefix = strtoupper(substr($this->role_agent, 0, 2));
        $annee = now()->year;
        $sequence = str_pad(
            self::where('role_agent', $this->role_agent)
                ->whereYear('created_at', $annee)
                ->count() + 1,
            4,
            '0',
            STR_PAD_LEFT
        );

        return "AG-{$rolePrefix}-{$annee}-{$sequence}";
    }

    private function calculerPerformance()
    {
        // Calcul basé sur plusieurs critères
        $vitesse = min(100, ($this->nombre_votes_traites / max(1, $this->getHeuresService())) * 20);
        $precision = $this->performance_score ?? 0;
        $incidents = max(0, 100 - ($this->nombre_incidents_geres * 5));

        $scoreGlobal = ($vitesse + $precision + $incidents) / 3;

        $this->update(['performance_score' => $scoreGlobal]);

        return $scoreGlobal;
    }

    // Méthodes d'export
    public function getDataForExport()
    {
        return [
            'numero_agent' => $this->numero_agent,
            'nom_complet' => $this->user->name,
            'role' => $this->role_display,
            'niveau_acces' => $this->niveau_display,
            'bureau_assigne' => $this->bureau->nom ?? 'Non assigné',
            'status' => $this->status_display,
            'date_nomination' => $this->date_nomination?->format('d/m/Y'),
            'date_debut_service' => $this->date_debut_service?->format('d/m/Y H:i'),
            'date_fin_service' => $this->date_fin_service?->format('d/m/Y H:i'),
            'votes_traites' => $this->nombre_votes_traites,
            'incidents_geres' => $this->nombre_incidents_geres,
            'performance_score' => $this->performance_score,
            'taux_performance' => $this->taux_performance,
            'formations_suivies' => count($this->formations_suivies ?? []),
            'certifications' => count($this->certifications ?? []),
            'est_certifie' => $this->est_certifie ? 'Oui' : 'Non',
            'heures_service' => $this->getHeuresService()
        ];
    }

    // Méthodes statiques
    public static function getStatistiques($scrutinId = null)
    {
        $query = self::with(['user', 'bureau']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return [
            'total_agents' => $query->count(),
            'agents_actifs' => $query->clone()->where('status', self::STATUS_ACTIF)->count(),
            'agents_certifies' => $query->clone()->where('status', self::STATUS_CERTIFIE)->count(),
            'agents_en_service' => $query->clone()->enService()->count(),
            'par_role' => $query->clone()->selectRaw('role_agent, COUNT(*) as count')
                               ->groupBy('role_agent')
                               ->pluck('count', 'role_agent'),
            'par_niveau' => $query->clone()->selectRaw('niveau_acces, COUNT(*) as count')
                                 ->groupBy('niveau_acces')
                                 ->pluck('count', 'niveau_acces'),
            'performance_moyenne' => $query->clone()->avg('performance_score'),
            'votes_traites_total' => $query->clone()->sum('nombre_votes_traites'),
            'incidents_geres_total' => $query->clone()->sum('nombre_incidents_geres')
        ];
    }

    public static function getTopPerformers($limit = 10, $scrutinId = null)
    {
        $query = self::with(['user', 'bureau'])
                    ->where('status', self::STATUS_ACTIF)
                    ->orderBy('performance_score', 'desc');
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->limit($limit)->get();
    }

    public static function getAgentsDisponibles($scrutinId, $role = null)
    {
        $query = self::with(['user'])
                    ->where('scrutin_id', $scrutinId)
                    ->where('status', self::STATUS_CERTIFIE)
                    ->whereNull('bureau_id'); // Non encore assignés

        if ($role) {
            $query->where('role_agent', $role);
        }

        return $query->get();
    }
}
