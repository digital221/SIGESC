<?php

namespace App\Models\Elections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Observer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'election_observers';

    protected $fillable = [
        'scrutin_id',
        'bureau_id',
        'prenom',
        'nom',
        'date_naissance',
        'nationalite',
        'profession',
        'organisation',
        'type_observateur',
        'telephone',
        'email',
        'adresse',
        'ville',
        'pays',
        'numero_piece_identite',
        'type_piece_identite',
        'photo_identite',
        'lettre_accreditation',
        'numero_badge',
        'status',
        'date_accreditation',
        'accredite_par',
        'date_debut_mission',
        'date_fin_mission',
        'rapport_observation',
        'metadata',
        'is_active'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_accreditation' => 'datetime',
        'date_debut_mission' => 'date',
        'date_fin_mission' => 'date',
        'metadata' => 'array',
        'is_active' => 'boolean'
    ];

    // Constantes pour les types d'observateurs
    const TYPE_NATIONAL = 'national';
    const TYPE_INTERNATIONAL = 'international';
    const TYPE_MEDIA = 'media';
    const TYPE_SOCIETE_CIVILE = 'societe_civile';
    const TYPE_PARTI_POLITIQUE = 'parti_politique';

    // Constantes pour les statuts
    const STATUS_EN_ATTENTE = 'en_attente';
    const STATUS_ACCREDITE = 'accredite';
    const STATUS_REFUSE = 'refuse';
    const STATUS_SUSPENDU = 'suspendu';
    const STATUS_EXPIRE = 'expire';

    // Relations
    public function scrutin()
    {
        return $this->belongsTo(ElectionScrutin::class, 'scrutin_id');
    }

    public function bureau()
    {
        return $this->belongsTo(BureauVote::class, 'bureau_id');
    }

    public function accrediteur()
    {
        return $this->belongsTo(User::class, 'accredite_par');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAccredites($query)
    {
        return $query->where('status', self::STATUS_ACCREDITE);
    }

    public function scopeEnAttente($query)
    {
        return $query->where('status', self::STATUS_EN_ATTENTE);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type_observateur', $type);
    }

    public function scopeByScrutin($query, $scrutinId)
    {
        return $query->where('scrutin_id', $scrutinId);
    }

    public function scopeByBureau($query, $bureauId)
    {
        return $query->where('bureau_id', $bureauId);
    }

    // Accesseurs
    public function getNomCompletAttribute()
    {
        return trim("{$this->prenom} {$this->nom}");
    }

    public function getTypeDisplayAttribute()
    {
        return match($this->type_observateur) {
            self::TYPE_NATIONAL => 'Observateur National',
            self::TYPE_INTERNATIONAL => 'Observateur International',
            self::TYPE_MEDIA => 'Média',
            self::TYPE_SOCIETE_CIVILE => 'Société Civile',
            self::TYPE_PARTI_POLITIQUE => 'Parti Politique',
            default => ucfirst($this->type_observateur)
        };
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            self::STATUS_EN_ATTENTE => 'En attente',
            self::STATUS_ACCREDITE => 'Accrédité',
            self::STATUS_REFUSE => 'Refusé',
            self::STATUS_SUSPENDU => 'Suspendu',
            self::STATUS_EXPIRE => 'Expiré',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_EN_ATTENTE => 'warning',
            self::STATUS_ACCREDITE => 'success',
            self::STATUS_REFUSE => 'danger',
            self::STATUS_SUSPENDU => 'secondary',
            self::STATUS_EXPIRE => 'dark',
            default => 'secondary'
        };
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo_identite ? asset('storage/' . $this->photo_identite) : asset('assets/img/avatars/default-observer.png');
    }

    public function getBadgeUrlAttribute()
    {
        if ($this->status === self::STATUS_ACCREDITE && $this->numero_badge) {
            return route('elections.observers.badge', $this->id);
        }
        return null;
    }

    public function getEstAccrediteAttribute()
    {
        return $this->status === self::STATUS_ACCREDITE;
    }

    public function getEstActifAttribute()
    {
        return $this->est_accredite && 
               $this->date_debut_mission <= now() && 
               $this->date_fin_mission >= now();
    }

    // Méthodes métier
    public function accrediter($accrediteur, $dateDebut = null, $dateFin = null)
    {
        if ($this->status !== self::STATUS_EN_ATTENTE) {
            throw new \Exception('Seuls les observateurs en attente peuvent être accrédités.');
        }

        // Générer un numéro de badge unique
        $numeroBadge = $this->genererNumeroBadge();

        $this->update([
            'status' => self::STATUS_ACCREDITE,
            'accredite_par' => $accrediteur->id,
            'date_accreditation' => now(),
            'numero_badge' => $numeroBadge,
            'date_debut_mission' => $dateDebut ?? now()->toDateString(),
            'date_fin_mission' => $dateFin ?? $this->scrutin->election_date->addDays(7)->toDateString()
        ]);

        // Notification UltraMsg
        if ($this->telephone) {
            app('ultramsg')->sendMessage(
                $this->telephone,
                "✅ ACCRÉDITATION APPROUVÉE\n\n" .
                "Félicitations {$this->prenom}!\n" .
                "Votre demande d'accréditation a été approuvée.\n\n" .
                "📋 N° Badge: {$numeroBadge}\n" .
                "👁️ Type: {$this->type_display}\n" .
                "📍 Bureau: {$this->bureau->nom}\n\n" .
                "🗳️ Scrutin: {$this->scrutin->title}\n" .
                "📅 Mission: du {$this->date_debut_mission->format('d/m/Y')} au {$this->date_fin_mission->format('d/m/Y')}\n\n" .
                "Téléchargez votre badge officiel depuis votre espace."
            );
        }

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($accrediteur)
            ->withProperties([
                'action' => 'observer_accredited',
                'numero_badge' => $numeroBadge,
                'type' => $this->type_observateur
            ])
            ->log('Observateur accrédité');

        return $this;
    }

    public function refuser($motif, $accrediteur)
    {
        if ($this->status !== self::STATUS_EN_ATTENTE) {
            throw new \Exception('Seuls les observateurs en attente peuvent être refusés.');
        }

        $this->update([
            'status' => self::STATUS_REFUSE,
            'accredite_par' => $accrediteur->id,
            'date_accreditation' => now(),
            'metadata' => array_merge($this->metadata ?? [], [
                'refus_motif' => $motif
            ])
        ]);

        // Notification UltraMsg
        if ($this->telephone) {
            app('ultramsg')->sendMessage(
                $this->telephone,
                "❌ ACCRÉDITATION REFUSÉE\n\n" .
                "Bonjour {$this->prenom},\n\n" .
                "Votre demande d'accréditation a été refusée.\n\n" .
                "Motif: {$motif}\n\n" .
                "Vous pouvez contacter l'administration électorale pour plus d'informations."
            );
        }

        return $this;
    }

    public function suspendre($motif, $user)
    {
        if ($this->status !== self::STATUS_ACCREDITE) {
            throw new \Exception('Seuls les observateurs accrédités peuvent être suspendus.');
        }

        $this->update([
            'status' => self::STATUS_SUSPENDU,
            'metadata' => array_merge($this->metadata ?? [], [
                'suspension_motif' => $motif,
                'suspendu_par' => $user->id,
                'suspendu_le' => now()
            ])
        ]);

        // Notification UltraMsg
        if ($this->telephone) {
            app('ultramsg')->sendMessage(
                $this->telephone,
                "⚠️ ACCRÉDITATION SUSPENDUE\n\n" .
                "Bonjour {$this->prenom},\n\n" .
                "Votre accréditation d'observateur a été temporairement suspendue.\n\n" .
                "Motif: {$motif}\n\n" .
                "Contactez l'administration pour régulariser votre situation."
            );
        }

        return $this;
    }

    public function soumettreRapport($rapport, $fichiers = [])
    {
        if ($this->status !== self::STATUS_ACCREDITE) {
            throw new \Exception('Seuls les observateurs accrédités peuvent soumettre un rapport.');
        }

        $this->update([
            'rapport_observation' => $rapport,
            'metadata' => array_merge($this->metadata ?? [], [
                'rapport_soumis_le' => now(),
                'fichiers_joints' => $fichiers
            ])
        ]);

        // Notification aux administrateurs
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            if ($admin->phone) {
                app('ultramsg')->sendMessage(
                    $admin->phone,
                    "📋 NOUVEAU RAPPORT D'OBSERVATION\n\n" .
                    "Un observateur a soumis son rapport:\n\n" .
                    "👤 Observateur: {$this->nom_complet}\n" .
                    "📍 Bureau: {$this->bureau->nom}\n" .
                    "🗳️ Scrutin: {$this->scrutin->title}\n\n" .
                    "Consultez le rapport dans l'interface d'administration."
                );
            }
        }

        return $this;
    }

    // Méthodes utilitaires
    private function genererNumeroBadge()
    {
        $prefix = strtoupper(substr($this->type_observateur, 0, 2));
        $annee = now()->year;
        $sequence = str_pad(
            self::where('type_observateur', $this->type_observateur)
                ->whereYear('created_at', $annee)
                ->count() + 1,
            4,
            '0',
            STR_PAD_LEFT
        );

        return "OBS-{$prefix}-{$annee}-{$sequence}";
    }

    public function genererBadgePDF()
    {
        if ($this->status !== self::STATUS_ACCREDITE) {
            throw new \Exception('Seuls les observateurs accrédités peuvent générer un badge.');
        }

        // Logique de génération du badge PDF
        $badgeData = [
            'nom_complet' => $this->nom_complet,
            'numero_badge' => $this->numero_badge,
            'type' => $this->type_display,
            'organisation' => $this->organisation,
            'bureau' => $this->bureau->nom,
            'scrutin' => $this->scrutin->title,
            'date_debut' => $this->date_debut_mission->format('d/m/Y'),
            'date_fin' => $this->date_fin_mission->format('d/m/Y'),
            'photo_url' => $this->photo_url,
            'qr_code' => $this->genererQRCode()
        ];

        // Ici, vous intégreriez une librairie PDF comme TCPDF ou DomPDF
        // return PDF::loadView('elections.observers.badge-pdf', $badgeData)->download();
        
        return $badgeData;
    }

    private function genererQRCode()
    {
        $data = json_encode([
            'observer_id' => $this->id,
            'badge_number' => $this->numero_badge,
            'election_id' => $this->scrutin_id,
            'valid_until' => $this->date_fin_mission->toDateString()
        ]);

        // Ici, vous intégreriez une librairie QR Code
        return base64_encode($data);
    }

    // Méthodes d'export
    public function getDataForExport()
    {
        return [
            'numero_badge' => $this->numero_badge,
            'nom_complet' => $this->nom_complet,
            'type_observateur' => $this->type_display,
            'organisation' => $this->organisation,
            'nationalite' => $this->nationalite,
            'telephone' => $this->telephone,
            'email' => $this->email,
            'bureau_assigne' => $this->bureau->nom,
            'status' => $this->status_display,
            'date_accreditation' => $this->date_accreditation?->format('d/m/Y H:i'),
            'date_debut_mission' => $this->date_debut_mission?->format('d/m/Y'),
            'date_fin_mission' => $this->date_fin_mission?->format('d/m/Y'),
            'accredite_par' => $this->accrediteur->name ?? 'N/A',
            'rapport_soumis' => !empty($this->rapport_observation) ? 'Oui' : 'Non'
        ];
    }

    // Méthodes statiques
    public static function getStatistiques($scrutinId = null)
    {
        $query = self::query();
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return [
            'total' => $query->count(),
            'accredites' => $query->clone()->where('status', self::STATUS_ACCREDITE)->count(),
            'en_attente' => $query->clone()->where('status', self::STATUS_EN_ATTENTE)->count(),
            'refuses' => $query->clone()->where('status', self::STATUS_REFUSE)->count(),
            'par_type' => $query->clone()->selectRaw('type_observateur, COUNT(*) as count')
                               ->groupBy('type_observateur')
                               ->pluck('count', 'type_observateur'),
            'par_nationalite' => $query->clone()->selectRaw('nationalite, COUNT(*) as count')
                                      ->groupBy('nationalite')
                                      ->pluck('count', 'nationalite'),
            'rapports_soumis' => $query->clone()->whereNotNull('rapport_observation')->count()
        ];
    }

    public static function verifierBadge($numeroBadge)
    {
        $observer = self::where('numero_badge', $numeroBadge)
                       ->where('status', self::STATUS_ACCREDITE)
                       ->first();

        if (!$observer) {
            return [
                'valid' => false,
                'message' => 'Badge non trouvé ou non valide'
            ];
        }

        if ($observer->date_fin_mission < now()) {
            return [
                'valid' => false,
                'message' => 'Badge expiré',
                'observer' => $observer
            ];
        }

        return [
            'valid' => true,
            'message' => 'Badge valide',
            'observer' => $observer
        ];
    }
}
