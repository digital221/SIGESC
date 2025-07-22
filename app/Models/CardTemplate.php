<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CardTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'template_type', // 'consular', 'diplomatic', 'service'
        'front_template',
        'back_template',
        'styles',
        'dimensions', // JSON: {width, height, dpi}
        'colors', // JSON: primary, secondary, accent colors
        'fonts', // JSON: font configurations
        'security_features', // JSON: watermarks, holograms, etc.
        'is_active',
        'version',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'dimensions' => 'array',
        'colors' => 'array',
        'fonts' => 'array',
        'security_features' => 'array',
        'is_active' => 'boolean'
    ];

    /**
     * Relation avec les cartes consulaires utilisant ce template
     */
    public function consularCards()
    {
        return $this->hasMany(ConsularCard::class, 'template_id');
    }

    /**
     * Utilisateur qui a créé le template
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Utilisateur qui a modifié le template
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope pour les templates actifs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope par type de template
     */
    public function scopeByType($query, $type)
    {
        return $query->where('template_type', $type);
    }

    /**
     * Obtenir les dimensions par défaut
     */
    public function getDefaultDimensionsAttribute()
    {
        return [
            'width' => 85.6, // mm (taille carte de crédit ISO/IEC 7810)
            'height' => 53.98, // mm
            'dpi' => 300,
            'bleed' => 2 // mm
        ];
    }

    /**
     * Obtenir les couleurs par défaut
     */
    public function getDefaultColorsAttribute()
    {
        return [
            'primary' => '#1e3a8a', // Bleu officiel
            'secondary' => '#dc2626', // Rouge
            'accent' => '#f59e0b', // Or
            'text' => '#1f2937', // Gris foncé
            'background' => '#ffffff', // Blanc
            'border' => '#e5e7eb' // Gris clair
        ];
    }

    /**
     * Obtenir les polices par défaut
     */
    public function getDefaultFontsAttribute()
    {
        return [
            'primary' => [
                'family' => 'Inter',
                'weight' => '600',
                'size' => '14px'
            ],
            'secondary' => [
                'family' => 'Inter',
                'weight' => '400',
                'size' => '12px'
            ],
            'title' => [
                'family' => 'Inter',
                'weight' => '700',
                'size' => '16px'
            ],
            'small' => [
                'family' => 'Inter',
                'weight' => '400',
                'size' => '10px'
            ]
        ];
    }
}
