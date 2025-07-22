<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe modèle System
 * 
 * Cette classe sert uniquement de référence pour les logs d'activité
 * qui ne sont pas associés à un modèle spécifique.
 */
class System extends Model
{
    /**
     * Indique si les timestamps sont gérés automatiquement.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'systems';
    
    /**
     * Cette méthode renvoie une description du système
     * pour l'affichage dans les logs.
     */
    public function __toString()
    {
        return 'Système';
    }
}
