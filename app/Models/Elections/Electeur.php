<?php

namespace App\Models\Elections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Electeur extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'voters';

    protected $fillable = [
        'numero_electeur',
        'prenom',
        'nom',
        'date_naissance',
        'lieu_naissance',
        'nationalite',
        'sexe',
        'adresse',
        'ville',
        'pays_residence',
        'telephone',
        'email',
        'numero_cni',
        'numero_passeport',
        'numero_carte_consulaire',
        'bureau_id',
        'scrutin_id',
        'status',
        'date_inscription',
        'inscrit_par',
        'valide_par',
        'date_validation',
        'motif_refus',
        'a_vote',
        'date_vote',
        'heure_vote',
        'documents_fournis',
        'metadata',
        'is_active'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_inscription' => 'datetime',
        'date_validation' => 'datetime',
        'a_vote' => 'boolean',
        'date_vote' => 'date',
        'heure_vote' => 'time',
        'documents_fournis' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean'
    ];

    // Constantes pour les statuts
    const STATUS_EN_ATTENTE = 'en_attente';
    const STATUS_VALIDE = 'valide';
    const STATUS_REFUSE = 'refuse';
    const STATUS_SUPPRIME = 'supprime';
    const STATUS_SUSPENDU = 'suspendu';

    // Constantes pour le sexe
    const SEXE_MASCULIN = 'M';
    const SEXE_FEMININ = 'F';

    // Relations
    public function bureau()
    {
        return $this->belongsTo(BureauVote::class, 'bureau_id');
    }

    public function scrutin()
    {
        return $this->belongsTo(ElectionScrutin::class, 'scrutin_id');
    }

    public function inscripteur()
    {
        return $this->belongsTo(User::class, 'inscrit_par');
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'electeur_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeValides($query)
    {
        return $query->where('status', self::STATUS_VALIDE);
    }

    public function scopeEnAttente($query)
    {
        return $query->where('status', self::STATUS_EN_ATTENTE);
    }

    public function scopeByBureau($query, $bureauId)
    {
        return $query->where('bureau_id', $bureauId);
    }

    public function scopeByPays($query, $pays)
    {
        return $query->where('pays_residence', $pays);
    }

    public function scopeAyantVote($query)
    {
        return $query->where('a_vote', true);
    }

    public function scopeNonVotants($query)
    {
        return $query->where('a_vote', false);
    }

    // Accesseurs
    public function getNomCompletAttribute()
    {
        return trim("{$this->prenom} {$this->nom}");
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            self::STATUS_EN_ATTENTE => 'En attente',
            self::STATUS_VALIDE => 'Validé',
            self::STATUS_REFUSE => 'Refusé',
            self::STATUS_SUPPRIME => 'Supprimé',
            self::STATUS_SUSPENDU => 'Suspendu',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_EN_ATTENTE => 'warning',
            self::STATUS_VALIDE => 'success',
            self::STATUS_REFUSE => 'danger',
            self::STATUS_SUPPRIME => 'dark',
            self::STATUS_SUSPENDU => 'secondary',
            default => 'secondary'
        };
    }

    public function getAgeAttribute()
    {
        return $this->date_naissance ? $this->date_naissance->age : null;
    }

    public function getSexeDisplayAttribute()
    {
        return match($this->sexe) {
            self::SEXE_MASCULIN => 'Masculin',
            self::SEXE_FEMININ => 'Féminin',
            default => 'Non spécifié'
        };
    }

    public function getAdresseCompleteAttribute()
    {
        return trim("{$this->adresse}, {$this->ville}, {$this->pays_residence}");
    }

    public function getStatutVoteAttribute()
    {
        return $this->a_vote ? 'A voté' : 'N\'a pas voté';
    }

    // Méthodes métier
    public function valider($validateur, $bureauId = null)
    {
        if ($this->status !== self::STATUS_EN_ATTENTE) {
            throw new \Exception('Seuls les électeurs en attente peuvent être validés.');
        }

        // Générer un numéro d'électeur unique
        if (!$this->numero_electeur) {
            $this->numero_electeur = $this->genererNumeroElecteur();
        }

        // Assigner à un bureau si spécifié
        if ($bureauId) {
            $bureau = BureauVote::findOrFail($bureauId);
            if ($bureau->capacite_restante <= 0) {
                throw new \Exception('Le bureau sélectionné a atteint sa capacité maximale.');
            }
        } else {
            // Auto-assignation au bureau le plus proche
            $bureau = $this->trouverMeilleurBureau();
            $bureauId = $bureau->id;
        }

        $this->update([
            'status' => self::STATUS_VALIDE,
            'valide_par' => $validateur->id,
            'date_validation' => now(),
            'bureau_id' => $bureauId,
            'motif_refus' => null
        ]);

        // Notification UltraMsg
        if ($this->telephone) {
            app('ultramsg')->sendMessage(
                $this->telephone,
                "✅ INSCRIPTION VALIDÉE\n\n" .
                "Félicitations {$this->prenom}!\n" .
                "Votre inscription électorale a été validée.\n\n" .
                "📋 N° Électeur: {$this->numero_electeur}\n" .
                "📍 Bureau: {$bureau->nom}\n" .
                "🏢 Adresse: {$bureau->adresse_complete}\n\n" .
                "Scrutin: {$this->scrutin->title}\n" .
                "📅 Date: {$this->scrutin->election_date->format('d/m/Y')}\n\n" .
                "N'oubliez pas votre pièce d'identité le jour J!"
            );
        }

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($validateur)
            ->withProperties([
                'action' => 'electeur_validated',
                'bureau_id' => $bureauId,
                'bureau_nom' => $bureau->nom
            ])
            ->log('Électeur validé et affecté');

        return $this;
    }

    public function refuser($motif, $validateur)
    {
        if ($this->status !== self::STATUS_EN_ATTENTE) {
            throw new \Exception('Seuls les électeurs en attente peuvent être refusés.');
        }

        $this->update([
            'status' => self::STATUS_REFUSE,
            'valide_par' => $validateur->id,
            'date_validation' => now(),
            'motif_refus' => $motif
        ]);

        // Notification UltraMsg
        if ($this->telephone) {
            app('ultramsg')->sendMessage(
                $this->telephone,
                "❌ INSCRIPTION REFUSÉE\n\n" .
                "Bonjour {$this->prenom},\n\n" .
                "Votre demande d'inscription électorale a été refusée.\n\n" .
                "Motif: {$motif}\n\n" .
                "Vous pouvez contacter le consulat pour plus d'informations."
            );
        }

        return $this;
    }

    public function enregistrerVote($candidatId, $agent)
    {
        if ($this->a_vote) {
            throw new \Exception('Cet électeur a déjà voté.');
        }

        if ($this->status !== self::STATUS_VALIDE) {
            throw new \Exception('Seuls les électeurs validés peuvent voter.');
        }

        // Créer le vote
        Vote::create([
            'electeur_id' => $this->id,
            'candidat_id' => $candidatId,
            'bureau_id' => $this->bureau_id,
            'scrutin_id' => $this->scrutin_id,
            'agent_id' => $agent->id,
            'date_vote' => now()->toDateString(),
            'heure_vote' => now()->toTimeString()
        ]);

        // Marquer comme ayant voté
        $this->update([
            'a_vote' => true,
            'date_vote' => now()->toDateString(),
            'heure_vote' => now()->toTimeString()
        ]);

        return $this;
    }

    // Méthodes utilitaires
    private function genererNumeroElecteur()
    {
        $pays = strtoupper(substr($this->pays_residence, 0, 3));
        $annee = now()->year;
        $sequence = str_pad(
            self::where('pays_residence', $this->pays_residence)
                ->whereYear('created_at', $annee)
                ->count() + 1,
            4,
            '0',
            STR_PAD_LEFT
        );

        return "EL-{$pays}-{$annee}-{$sequence}";
    }

    private function trouverMeilleurBureau()
    {
        // Bureau dans le même pays avec de la capacité
        $bureau = BureauVote::where('pays', $this->pays_residence)
                           ->where('scrutin_id', $this->scrutin_id)
                           ->whereRaw('electeurs_inscrits < capacite_max')
                           ->orderBy('electeurs_inscrits', 'asc')
                           ->first();

        if ($bureau) {
            return $bureau;
        }

        // Bureau avec le plus de capacité restante
        return BureauVote::where('scrutin_id', $this->scrutin_id)
                        ->whereRaw('electeurs_inscrits < capacite_max')
                        ->orderByRaw('(capacite_max - electeurs_inscrits) DESC')
                        ->firstOrFail();
    }

    // Méthodes d'import/export
    public static function importFromCsv($csvData, $scrutinId, $user)
    {
        $imported = 0;
        $errors = [];

        foreach ($csvData as $index => $row) {
            try {
                $electeur = self::create([
                    'prenom' => $row['prenom'],
                    'nom' => $row['nom'],
                    'date_naissance' => $row['date_naissance'],
                    'lieu_naissance' => $row['lieu_naissance'] ?? '',
                    'nationalite' => $row['nationalite'] ?? 'Sénégalaise',
                    'sexe' => $row['sexe'],
                    'adresse' => $row['adresse'],
                    'ville' => $row['ville'],
                    'pays_residence' => $row['pays_residence'],
                    'telephone' => $row['telephone'],
                    'email' => $row['email'] ?? null,
                    'numero_cni' => $row['numero_cni'] ?? null,
                    'numero_passeport' => $row['numero_passeport'] ?? null,
                    'numero_carte_consulaire' => $row['numero_carte_consulaire'] ?? null,
                    'scrutin_id' => $scrutinId,
                    'status' => self::STATUS_EN_ATTENTE,
                    'date_inscription' => now(),
                    'inscrit_par' => $user->id,
                    'is_active' => true
                ]);

                $imported++;

            } catch (\Exception $e) {
                $errors[] = "Ligne " . ($index + 1) . ": " . $e->getMessage();
            }
        }

        return [
            'imported' => $imported,
            'errors' => $errors
        ];
    }

    public function getDataForExport()
    {
        return [
            'numero_electeur' => $this->numero_electeur,
            'nom_complet' => $this->nom_complet,
            'date_naissance' => $this->date_naissance->format('d/m/Y'),
            'lieu_naissance' => $this->lieu_naissance,
            'nationalite' => $this->nationalite,
            'sexe' => $this->sexe_display,
            'adresse_complete' => $this->adresse_complete,
            'telephone' => $this->telephone,
            'email' => $this->email,
            'numero_cni' => $this->numero_cni,
            'numero_passeport' => $this->numero_passeport,
            'bureau' => $this->bureau->nom ?? 'Non assigné',
            'status' => $this->status_display,
            'date_inscription' => $this->date_inscription->format('d/m/Y H:i'),
            'a_vote' => $this->statut_vote,
            'date_vote' => $this->date_vote?->format('d/m/Y'),
            'heure_vote' => $this->heure_vote?->format('H:i')
        ];
    }
}
