<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    /**
     * Log une activité dans le système
     *
     * @param string $action Type d'action (create, update, delete, etc)
     * @param Model|null $model Le modèle concerné
     * @param string $description Description de l'action
     * @param array|null $oldValues Anciennes valeurs (pour les mises à jour)
     * @param array|null $newValues Nouvelles valeurs (pour les mises à jour)
     * @return ActivityLog
     */
    public function log(string $action, ?Model $model = null, string $description = '', ?array $oldValues = null, ?array $newValues = null): ActivityLog
    {
        $user = Auth::user();
        $request = request();
        
        // Utiliser une valeur par défaut pour model_type si aucun modèle n'est fourni
        // car la colonne model_type ne peut pas être NULL dans la base de données
        $modelType = $model ? get_class($model) : 'App\Models\System';
        $modelId = $model ? $model->getKey() : 0;
        
        return ActivityLog::create([
            'user_id' => $user ? $user->id : null,
            'consulate_id' => null, // Consulate n'est plus utilisé
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
    
    /**
     * Raccourci pour logger une création
     */
    public function logCreated(Model $model, string $description = ''): ActivityLog
    {
        if (empty($description)) {
            $description = class_basename($model) . ' créé avec ID: ' . $model->getKey();
        }
        
        return $this->log('create', $model, $description, null, $model->toArray());
    }
    
    /**
     * Raccourci pour logger une mise à jour
     */
    public function logUpdated(Model $model, array $oldValues, string $description = ''): ActivityLog
    {
        if (empty($description)) {
            $description = class_basename($model) . ' modifié avec ID: ' . $model->getKey();
        }
        
        return $this->log('update', $model, $description, $oldValues, $model->toArray());
    }
    
    /**
     * Raccourci pour logger une suppression
     */
    public function logDeleted(Model $model, string $description = ''): ActivityLog
    {
        if (empty($description)) {
            $description = class_basename($model) . ' supprimé avec ID: ' . $model->getKey();
        }
        
        return $this->log('delete', $model, $description, $model->toArray(), null);
    }
    
    /**
     * Raccourci pour logger une connexion
     */
    public function logLogin(string $description = 'Utilisateur connecté'): ActivityLog
    {
        return $this->log('login', null, $description);
    }
    
    /**
     * Raccourci pour logger une déconnexion
     */
    public function logLogout(string $description = 'Utilisateur déconnecté'): ActivityLog
    {
        return $this->log('logout', null, $description);
    }
    
    /**
     * Raccourci pour logger une action personnalisée
     */
    public function logCustom(string $action, string $description, ?array $data = null): ActivityLog
    {
        return $this->log($action, null, $description, null, $data);
    }
}
