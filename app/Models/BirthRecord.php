<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BirthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'annee_registre',
        'numero_registre',
        'numero_registre_lettres',
        'date_naissance',
        'heure_naissance',
        'lieu_naissance',
        'sexe',
        'prenom_enfant',
        'nom_enfant',
        'prenom_pere',
        'nom_pere',
        'prenom_mere',
        'nom_mere',
        'centre',
        'commune',
        'ville',
        'region',
        'extrait_date',
        'extrait_lieu',
        'officier_etat_civil',
        'scan_original_pdf',
        'statut_validation',
        'ajoute_par',
        'valide_par',
        'valide_le',
        'consular_post_id',
        'ocr_data',
        'ocr_confidence',
        'signature_electronique',
        'signature_date'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'heure_naissance' => 'datetime:H:i:s',
        'extrait_date' => 'date',
        'valide_le' => 'datetime',
        'signature_date' => 'datetime',
        'ocr_data' => 'array',
        'ocr_confidence' => 'decimal:2'
    ];

    protected $dates = [
        'date_naissance',
        'extrait_date',
        'valide_le',
        'signature_date'
    ];

    /**
     * Relations
     */
    public function ajoutePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ajoute_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function consularPost(): BelongsTo
    {
        return $this->belongsTo(ConsularPost::class);
    }

    /**
     * Scopes
     */
    public function scopeByYear(Builder $query, int $year): Builder
    {
        return $query->where('annee_registre', $year);
    }

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('statut_validation', $status);
    }

    public function scopeValidated(Builder $query): Builder
    {
        return $query->where('statut_validation', 'valide');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('statut_validation', 'en_attente');
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('statut_validation', 'rejete');
    }

    public function scopeByCenter(Builder $query, string $center): Builder
    {
        return $query->where('centre', $center);
    }

    public function scopeByCommune(Builder $query, string $commune): Builder
    {
        return $query->where('commune', $commune);
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('nom_enfant', 'like', "%{$search}%")
              ->orWhere('prenom_enfant', 'like', "%{$search}%")
              ->orWhere('nom_pere', 'like', "%{$search}%")
              ->orWhere('nom_mere', 'like', "%{$search}%")
              ->orWhereRaw("CONCAT(annee_registre, '-', numero_registre) LIKE ?", ["%{$search}%"]);
        });
    }

    /**
     * Accesseurs
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->prenom_enfant . ' ' . $this->nom_enfant);
    }

    public function getRegistreReferenceAttribute(): string
    {
        return $this->annee_registre . '-' . str_pad($this->numero_registre, 4, '0', STR_PAD_LEFT);
    }

    public function getAgeAttribute(): int
    {
        return $this->date_naissance ? $this->date_naissance->diffInYears(now()) : 0;
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->statut_validation) {
            'valide' => 'success',
            'en_attente' => 'warning',
            'rejete' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusDisplayAttribute(): string
    {
        return match($this->statut_validation) {
            'valide' => 'Validé',
            'en_attente' => 'En attente',
            'rejete' => 'Rejeté',
            default => 'Inconnu'
        };
    }

    public function getScanUrlAttribute(): ?string
    {
        return $this->scan_original_pdf ? Storage::url($this->scan_original_pdf) : null;
    }

    public function getIsValidatedAttribute(): bool
    {
        return $this->statut_validation === 'valide';
    }

    public function getCanBeEditedAttribute(): bool
    {
        return $this->statut_validation === 'en_attente';
    }

    /**
     * Méthodes métier
     */
    public function generateQrCode(): string
    {
        $verificationUrl = route('birth-records.verify', [
            'year' => $this->annee_registre,
            'number' => $this->numero_registre
        ]);

        $this->update(['qr_code_verification_url' => $verificationUrl]);

        return $verificationUrl;
    }

    public function validate(User $validator): bool
    {
        if ($this->statut_validation !== 'en_attente') {
            return false;
        }

        return $this->update([
            'statut_validation' => 'valide',
            'valide_par' => $validator->id,
            'valide_le' => now()
        ]);
    }

    public function reject(User $validator): bool
    {
        if ($this->statut_validation !== 'en_attente') {
            return false;
        }

        return $this->update([
            'statut_validation' => 'rejete',
            'valide_par' => $validator->id,
            'valide_le' => now()
        ]);
    }

    public function signElectronically(User $signer, string $signature): bool
    {
        if (!$this->is_validated) {
            return false;
        }

        return $this->update([
            'signature_electronique' => $signature,
            'signature_date' => now()
        ]);
    }

    public function updateOcrData(array $ocrData, float $confidence): bool
    {
        return $this->update([
            'ocr_data' => $ocrData,
            'ocr_confidence' => $confidence
        ]);
    }

    /**
     * Méthodes statiques
     */
    public static function getNextRegistreNumber(int $year): int
    {
        $lastRecord = static::where('annee_registre', $year)
                           ->orderBy('numero_registre', 'desc')
                           ->first();

        return $lastRecord ? $lastRecord->numero_registre + 1 : 1;
    }

    public static function existsRegistreNumber(int $year, int $number): bool
    {
        return static::where('annee_registre', $year)
                    ->where('numero_registre', $number)
                    ->exists();
    }

    public static function getStatisticsByYear(int $year): array
    {
        $query = static::where('annee_registre', $year);

        return [
            'total' => $query->count(),
            'valide' => $query->where('statut_validation', 'valide')->count(),
            'en_attente' => $query->where('statut_validation', 'en_attente')->count(),
            'rejete' => $query->where('statut_validation', 'rejete')->count(),
            'masculin' => $query->where('sexe', 'masculin')->count(),
            'feminin' => $query->where('sexe', 'feminin')->count(),
        ];
    }

    public static function getStatisticsByCenter(): array
    {
        return static::selectRaw('centre, COUNT(*) as total')
                    ->whereNotNull('centre')
                    ->groupBy('centre')
                    ->orderBy('total', 'desc')
                    ->get()
                    ->pluck('total', 'centre')
                    ->toArray();
    }

    public static function getRecentRecords(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return static::with(['ajoutePar', 'consularPost'])
                    ->orderBy('created_at', 'desc')
                    ->limit($limit)
                    ->get();
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($birthRecord) {
            // Générer automatiquement le QR code lors de la création
            if (!$birthRecord->qr_code_verification_url) {
                $verificationUrl = route('birth-records.verify', [
                    'year' => $birthRecord->annee_registre,
                    'number' => $birthRecord->numero_registre
                ]);
                $birthRecord->qr_code_verification_url = $verificationUrl;
            }
        });

        static::updating(function ($birthRecord) {
            // Empêcher la modification du numéro de registre une fois créé
            if ($birthRecord->isDirty(['annee_registre', 'numero_registre']) && $birthRecord->exists) {
                throw new \Exception('Le numéro de registre ne peut pas être modifié une fois enregistré.');
            }
        });
    }
}
