<?php

namespace App\Models\Elections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Candidat extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'candidates';

    protected $fillable = [
        'scrutin_id',
        'prenom',
        'nom',
        'date_naissance',
        'lieu_naissance',
        'nationalite',
        'profession',
        'parti_politique',
        'coalition',
        'numero_bulletin',
        'couleur_graphique',
        'photo_candidat',
        'logo_parti',
        'image_bulletin',
        'programme_electoral',
        'biographie',
        'slogan_campagne',
        'site_web',
        'reseaux_sociaux',
        'total_votes',
        'pourcentage_votes',
        'position_finale',
        'status',
        'is_active',
        'created_by',
        'metadata'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'reseaux_sociaux' => 'array',
        'total_votes' => 'integer',
        'pourcentage_votes' => 'decimal:2',
        'position_finale' => 'integer',
        'is_active' => 'boolean',
        'metadata' => 'array'
    ];

    // Constantes pour les statuts
    const STATUS_ACTIF = 'actif';
    const STATUS_INACTIF = 'inactif';
    const STATUS_RETIRE = 'retire';
    const STATUS_DISQUALIFIE = 'disqualifie';

    // Relations
    public function scrutin()
    {
        return $this->belongsTo(ElectionScrutin::class, 'scrutin_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'candidat_id');
    }

    public function resultats()
    {
        return $this->hasMany(ResultatBureau::class, 'candidat_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByScrutin($query, $scrutinId)
    {
        return $query->where('scrutin_id', $scrutinId);
    }

    public function scopeOrderByBulletin($query)
    {
        return $query->orderBy('numero_bulletin');
    }

    public function scopeByParti($query, $parti)
    {
        return $query->where('parti_politique', $parti);
    }

    // Accesseurs
    public function getNomCompletAttribute()
    {
        return trim("{$this->prenom} {$this->nom}");
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            self::STATUS_ACTIF => 'Actif',
            self::STATUS_INACTIF => 'Inactif',
            self::STATUS_RETIRE => 'Retiré',
            self::STATUS_DISQUALIFIE => 'Disqualifié',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_ACTIF => 'success',
            self::STATUS_INACTIF => 'secondary',
            self::STATUS_RETIRE => 'warning',
            self::STATUS_DISQUALIFIE => 'danger',
            default => 'secondary'
        };
    }

    public function getAgeAttribute()
    {
        return $this->date_naissance ? $this->date_naissance->age : null;
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo_candidat ? asset('storage/' . $this->photo_candidat) : asset('assets/img/avatars/default-candidate.png');
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo_parti ? asset('storage/' . $this->logo_parti) : null;
    }

    public function getBulletinUrlAttribute()
    {
        return $this->image_bulletin ? asset('storage/' . $this->image_bulletin) : null;
    }

    // Méthodes métier
    public function calculerResultats()
    {
        $totalVotes = $this->votes()->count();
        $totalVotesScrutin = $this->scrutin->total_votes_cast;
        
        $pourcentage = $totalVotesScrutin > 0 ? 
            round(($totalVotes / $totalVotesScrutin) * 100, 2) : 0;

        $this->update([
            'total_votes' => $totalVotes,
            'pourcentage_votes' => $pourcentage
        ]);

        return $this;
    }

    public function definirPosition()
    {
        // Calculer la position basée sur le nombre de votes
        $candidatsOrdonnes = self::where('scrutin_id', $this->scrutin_id)
                                ->where('status', self::STATUS_ACTIF)
                                ->orderBy('total_votes', 'desc')
                                ->get();

        foreach ($candidatsOrdonnes as $index => $candidat) {
            $candidat->update(['position_finale' => $index + 1]);
        }

        return $this;
    }

    public function retirer($motif, $user)
    {
        $this->update([
            'status' => self::STATUS_RETIRE,
            'metadata' => array_merge($this->metadata ?? [], [
                'retrait_motif' => $motif,
                'retire_par' => $user->id,
                'retire_le' => now()
            ])
        ]);

        // Notification UltraMsg aux agents électoraux
        $message = "🚫 CANDIDAT RETIRÉ\n\n" .
                  "Le candidat {$this->nom_complet} (N°{$this->numero_bulletin}) " .
                  "s'est retiré du scrutin '{$this->scrutin->title}'.\n\n" .
                  "Motif: {$motif}";

        foreach ($this->scrutin->agents as $agent) {
            app('ultramsg')->sendMessage($agent->telephone, $message);
        }

        // Log d'activité
        activity()
            ->performedOn($this)
            ->causedBy($user)
            ->withProperties(['action' => 'candidat_retired', 'motif' => $motif])
            ->log('Candidat retiré');

        return $this;
    }

    public function disqualifier($motif, $user)
    {
        $this->update([
            'status' => self::STATUS_DISQUALIFIE,
            'metadata' => array_merge($this->metadata ?? [], [
                'disqualification_motif' => $motif,
                'disqualifie_par' => $user->id,
                'disqualifie_le' => now()
            ])
        ]);

        // Notification UltraMsg
        $message = "⛔ CANDIDAT DISQUALIFIÉ\n\n" .
                  "Le candidat {$this->nom_complet} (N°{$this->numero_bulletin}) " .
                  "a été disqualifié du scrutin '{$this->scrutin->title}'.\n\n" .
                  "Motif: {$motif}";

        foreach ($this->scrutin->agents as $agent) {
            app('ultramsg')->sendMessage($agent->telephone, $message);
        }

        return $this;
    }

    // Méthodes d'export
    public function getDataForExport()
    {
        return [
            'numero_bulletin' => $this->numero_bulletin,
            'nom_complet' => $this->nom_complet,
            'parti_politique' => $this->parti_politique,
            'coalition' => $this->coalition,
            'age' => $this->age,
            'profession' => $this->profession,
            'total_votes' => $this->total_votes,
            'pourcentage_votes' => $this->pourcentage_votes,
            'position_finale' => $this->position_finale,
            'status' => $this->status_display,
            'couleur_graphique' => $this->couleur_graphique
        ];
    }

    // Méthodes statiques
    public static function genererNumeroBulletin($scrutinId)
    {
        $dernierNumero = self::where('scrutin_id', $scrutinId)
                            ->max('numero_bulletin') ?? 0;
        
        return $dernierNumero + 1;
    }

    public static function getResultatsComplets($scrutinId)
    {
        return self::where('scrutin_id', $scrutinId)
                  ->where('status', self::STATUS_ACTIF)
                  ->orderBy('total_votes', 'desc')
                  ->get()
                  ->map(function($candidat) {
                      return [
                          'candidat' => $candidat,
                          'votes' => $candidat->total_votes,
                          'pourcentage' => $candidat->pourcentage_votes,
                          'position' => $candidat->position_finale
                      ];
                  });
    }
}
