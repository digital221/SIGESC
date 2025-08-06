<?php

namespace App\Models\Elections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class IncidentElectoral extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'election_incidents';

    protected $fillable = [
        'scrutin_id',
        'bureau_id',
        'type_incident',
        'gravite',
        'titre',
        'description',
        'heure_incident',
        'signale_par',
        'temoin_1',
        'temoin_2',
        'pieces_jointes',
        'status',
        'assigne_a',
        'actions_prises',
        'resolution',
        'resolu_par',
        'date_resolution',
        'impact_sur_vote',
        'recommandations',
        'metadata'
    ];

    protected $casts = [
        'heure_incident' => 'datetime',
        'pieces_jointes' => 'array',
        'date_resolution' => 'datetime',
        'impact_sur_vote' => 'boolean',
        'metadata' => 'array'
    ];

    // Constantes pour les types d'incidents
    const TYPE_FRAUDE = 'fraude';
    const TYPE_VIOLENCE = 'violence';
    const TYPE_TECHNIQUE = 'technique';
    const TYPE_MATERIEL = 'materiel';
    const TYPE_PROCEDURE = 'procedure';
    const TYPE_AUTRE = 'autre';

    // Constantes pour la gravité
    const GRAVITE_FAIBLE = 'faible';
    const GRAVITE_MOYENNE = 'moyenne';
    const GRAVITE_ELEVEE = 'elevee';
    const GRAVITE_CRITIQUE = 'critique';

    // Constantes pour les statuts
    const STATUS_OUVERT = 'ouvert';
    const STATUS_EN_COURS = 'en_cours';
    const STATUS_RESOLU = 'resolu';
    const STATUS_FERME = 'ferme';
    const STATUS_ESCALADE = 'escalade';

    // Relations
    public function scrutin()
    {
        return $this->belongsTo(ElectionScrutin::class, 'scrutin_id');
    }

    public function bureau()
    {
        return $this->belongsTo(BureauVote::class, 'bureau_id');
    }

    public function signaleur()
    {
        return $this->belongsTo(User::class, 'signale_par');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigne_a');
    }

    public function resolveur()
    {
        return $this->belongsTo(User::class, 'resolu_par');
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeOuverts($query)
    {
        return $query->whereIn('status', [self::STATUS_OUVERT, self::STATUS_EN_COURS]);
    }

    public function scopeByGravite($query, $gravite)
    {
        return $query->where('gravite', $gravite);
    }

    public function scopeCritiques($query)
    {
        return $query->where('gravite', self::GRAVITE_CRITIQUE);
    }

    public function scopeByBureau($query, $bureauId)
    {
        return $query->where('bureau_id', $bureauId);
    }

    public function scopeRecents($query, $heures = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($heures));
    }

    // Accesseurs
    public function getTypeDisplayAttribute()
    {
        return match($this->type_incident) {
            self::TYPE_FRAUDE => 'Fraude',
            self::TYPE_VIOLENCE => 'Violence',
            self::TYPE_TECHNIQUE => 'Problème technique',
            self::TYPE_MATERIEL => 'Problème matériel',
            self::TYPE_PROCEDURE => 'Non-respect procédure',
            self::TYPE_AUTRE => 'Autre',
            default => ucfirst($this->type_incident)
        };
    }

    public function getGraviteDisplayAttribute()
    {
        return match($this->gravite) {
            self::GRAVITE_FAIBLE => 'Faible',
            self::GRAVITE_MOYENNE => 'Moyenne',
            self::GRAVITE_ELEVEE => 'Élevée',
            self::GRAVITE_CRITIQUE => 'Critique',
            default => ucfirst($this->gravite)
        };
    }

    public function getGraviteColorAttribute()
    {
        return match($this->gravite) {
            self::GRAVITE_FAIBLE => 'info',
            self::GRAVITE_MOYENNE => 'warning',
            self::GRAVITE_ELEVEE => 'danger',
            self::GRAVITE_CRITIQUE => 'dark',
            default => 'secondary'
        };
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            self::STATUS_OUVERT => 'Ouvert',
            self::STATUS_EN_COURS => 'En cours',
            self::STATUS_RESOLU => 'Résolu',
            self::STATUS_FERME => 'Fermé',
            self::STATUS_ESCALADE => 'Escaladé',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_OUVERT => 'danger',
            self::STATUS_EN_COURS => 'warning',
            self::STATUS_RESOLU => 'success',
            self::STATUS_FERME => 'secondary',
            self::STATUS_ESCALADE => 'dark',
            default => 'secondary'
        };
    }

    public function getTempsEcouleAttribute()
    {
        if ($this->date_resolution) {
            return $this->created_at->diffForHumans($this->date_resolution);
        }
        return $this->created_at->diffForHumans();
    }

    public function getEstCritiqueAttribute()
    {
        return $this->gravite === self::GRAVITE_CRITIQUE;
    }

    public function getEstOuvertAttribute()
    {
        return in_array($this->status, [self::STATUS_OUVERT, self::STATUS_EN_COURS]);
    }

    // Méthodes métier
    public function assigner($utilisateur, $assignePar)
    {
        $this->update([
            'assigne_a' => $utilisateur->id,
            'status' => self::STATUS_EN_COURS,
            'metadata' => array_merge($this->metadata ?? [], [
                'assigned_by' => $assignePar->id,
                'assigned_at' => now()
            ])
        ]);

        // Notification UltraMsg à l'assigné
        app('ultramsg')->sendMessage(
            $utilisateur->phone,
            "🚨 INCIDENT ASSIGNÉ\n\n" .
            "Un incident vous a été assigné:\n\n" .
            "📍 Bureau: {$this->bureau->nom}\n" .
            "🔴 Type: {$this->type_display}\n" .
            "⚠️ Gravité: {$this->gravite_display}\n" .
            "📝 Description: {$this->description}\n\n" .
            "Intervention requise!"
        );

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($assignePar)
            ->withProperties([
                'action' => 'incident_assigned',
                'assigned_to' => $utilisateur->name
            ])
            ->log('Incident assigné');

        return $this;
    }

    public function resoudre($resolution, $actionsPrises, $resolveur)
    {
        $this->update([
            'status' => self::STATUS_RESOLU,
            'resolution' => $resolution,
            'actions_prises' => $actionsPrises,
            'resolu_par' => $resolveur->id,
            'date_resolution' => now()
        ]);

        // Notification UltraMsg au signaleur
        if ($this->signaleur) {
            app('ultramsg')->sendMessage(
                $this->signaleur->phone,
                "✅ INCIDENT RÉSOLU\n\n" .
                "L'incident que vous avez signalé a été résolu:\n\n" .
                "📍 Bureau: {$this->bureau->nom}\n" .
                "🔴 Type: {$this->type_display}\n" .
                "✅ Résolution: {$resolution}\n\n" .
                "Merci pour votre vigilance!"
            );
        }

        // Notification aux superviseurs
        foreach ($this->bureau->agents()->where('role', 'supervisor')->get() as $superviseur) {
            app('ultramsg')->sendMessage(
                $superviseur->telephone,
                "✅ INCIDENT RÉSOLU\n\n" .
                "Bureau: {$this->bureau->nom}\n" .
                "Type: {$this->type_display}\n" .
                "Résolu par: {$resolveur->name}\n" .
                "Actions: {$actionsPrises}"
            );
        }

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($resolveur)
            ->withProperties([
                'action' => 'incident_resolved',
                'resolution' => $resolution
            ])
            ->log('Incident résolu');

        return $this;
    }

    public function escalader($motif, $escaladePar)
    {
        $this->update([
            'status' => self::STATUS_ESCALADE,
            'metadata' => array_merge($this->metadata ?? [], [
                'escalation_reason' => $motif,
                'escalated_by' => $escaladePar->id,
                'escalated_at' => now()
            ])
        ]);

        // Notification aux responsables de niveau supérieur
        $message = "🚨 INCIDENT ESCALADÉ\n\n" .
                  "Un incident critique nécessite votre attention:\n\n" .
                  "📍 Bureau: {$this->bureau->nom}\n" .
                  "🔴 Type: {$this->type_display}\n" .
                  "⚠️ Gravité: {$this->gravite_display}\n" .
                  "📝 Motif escalade: {$motif}\n\n" .
                  "Intervention urgente requise!";

        // Envoyer aux administrateurs du système
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            if ($admin->phone) {
                app('ultramsg')->sendMessage($admin->phone, $message);
            }
        }

        return $this;
    }

    public function fermer($commentaire, $fermePar)
    {
        if ($this->status !== self::STATUS_RESOLU) {
            throw new \Exception('Seuls les incidents résolus peuvent être fermés.');
        }

        $this->update([
            'status' => self::STATUS_FERME,
            'metadata' => array_merge($this->metadata ?? [], [
                'closure_comment' => $commentaire,
                'closed_by' => $fermePar->id,
                'closed_at' => now()
            ])
        ]);

        return $this;
    }

    // Méthodes statiques
    public static function creerIncident($data, $signaleur)
    {
        $incident = self::create(array_merge($data, [
            'signale_par' => $signaleur->id,
            'status' => self::STATUS_OUVERT,
            'heure_incident' => now()
        ]));

        // Signaler l'incident au bureau
        if ($incident->bureau) {
            $incident->bureau->signalerIncident($incident);
        }

        // Notification automatique selon la gravité
        if ($incident->gravite === self::GRAVITE_CRITIQUE) {
            $incident->notifierIncidentCritique();
        }

        // Log d'activité
        activity()
            ->performedOn($incident)
            ->causedBy($signaleur)
            ->withProperties([
                'action' => 'incident_created',
                'type' => $incident->type_incident,
                'gravite' => $incident->gravite
            ])
            ->log('Incident signalé');

        return $incident;
    }

    private function notifierIncidentCritique()
    {
        $message = "🚨 INCIDENT CRITIQUE\n\n" .
                  "Un incident critique vient d'être signalé:\n\n" .
                  "📍 Bureau: {$this->bureau->nom}\n" .
                  "🔴 Type: {$this->type_display}\n" .
                  "📝 Description: {$this->description}\n" .
                  "⏰ Heure: " . now()->format('H:i') . "\n\n" .
                  "Intervention immédiate requise!";

        // Notification aux superviseurs du bureau
        foreach ($this->bureau->agents()->where('role', 'supervisor')->get() as $superviseur) {
            app('ultramsg')->sendMessage($superviseur->telephone, $message);
        }

        // Notification aux administrateurs
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            if ($admin->phone) {
                app('ultramsg')->sendMessage($admin->phone, $message);
            }
        }
    }

    // Méthodes d'export et statistiques
    public function getDataForExport()
    {
        return [
            'id' => $this->id,
            'bureau' => $this->bureau->nom,
            'type' => $this->type_display,
            'gravite' => $this->gravite_display,
            'titre' => $this->titre,
            'description' => $this->description,
            'heure_incident' => $this->heure_incident->format('d/m/Y H:i'),
            'signale_par' => $this->signaleur->name,
            'status' => $this->status_display,
            'assigne_a' => $this->assignee->name ?? 'Non assigné',
            'actions_prises' => $this->actions_prises,
            'resolution' => $this->resolution,
            'date_resolution' => $this->date_resolution?->format('d/m/Y H:i'),
            'temps_resolution' => $this->temps_ecoule,
            'impact_sur_vote' => $this->impact_sur_vote ? 'Oui' : 'Non'
        ];
    }

    public static function getStatistiques($scrutinId = null)
    {
        $query = self::query();
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return [
            'total' => $query->count(),
            'ouverts' => $query->clone()->ouverts()->count(),
            'critiques' => $query->clone()->critiques()->count(),
            'resolus_24h' => $query->clone()->where('status', self::STATUS_RESOLU)
                                  ->where('date_resolution', '>=', now()->subHours(24))
                                  ->count(),
            'par_type' => $query->clone()->selectRaw('type_incident, COUNT(*) as count')
                               ->groupBy('type_incident')
                               ->pluck('count', 'type_incident'),
            'par_gravite' => $query->clone()->selectRaw('gravite, COUNT(*) as count')
                                  ->groupBy('gravite')
                                  ->pluck('count', 'gravite'),
            'temps_moyen_resolution' => $query->clone()->whereNotNull('date_resolution')
                                             ->avg(\DB::raw('TIMESTAMPDIFF(MINUTE, created_at, date_resolution)'))
        ];
    }
}
