<?php

/**
 * Script pour créer les permissions manquantes
 * 
 * Ce script crée les permissions nécessaires pour le système de notifications
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔧 CRÉATION DES PERMISSIONS MANQUANTES\n";
echo "=" . str_repeat("=", 40) . "\n\n";

try {
    // Permissions nécessaires pour le système de notifications
    $requiredPermissions = [
        'manage_printing' => 'Gérer l\'impression des cartes',
        'manage_delivery' => 'Gérer la livraison des cartes',
        'view_notifications' => 'Voir les notifications',
        'manage_notifications' => 'Gérer les notifications',
    ];
    
    echo "📋 Création des permissions...\n";
    foreach ($requiredPermissions as $name => $description) {
        $permission = Permission::firstOrCreate(
            ['name' => $name],
            ['guard_name' => 'web']
        );
        
        if ($permission->wasRecentlyCreated) {
            echo "✅ Permission créée: $name\n";
        } else {
            echo "ℹ️ Permission existante: $name\n";
        }
    }
    
    echo "\n👥 Attribution des permissions aux rôles...\n";
    
    // Attribuer les permissions aux rôles appropriés
    $rolePermissions = [
        'admin' => ['manage_printing', 'manage_delivery', 'view_notifications', 'manage_notifications'],
        'supervisor' => ['view_notifications', 'manage_notifications'],
        'agent' => ['view_notifications'],
    ];
    
    foreach ($rolePermissions as $roleName => $permissions) {
        $role = Role::where('name', $roleName)->first();
        if ($role) {
            foreach ($permissions as $permissionName) {
                if (!$role->hasPermissionTo($permissionName)) {
                    $role->givePermissionTo($permissionName);
                    echo "✅ Permission '$permissionName' attribuée au rôle '$roleName'\n";
                } else {
                    echo "ℹ️ Permission '$permissionName' déjà attribuée au rôle '$roleName'\n";
                }
            }
        } else {
            echo "⚠️ Rôle '$roleName' non trouvé\n";
        }
    }
    
    echo "\n🎯 PERMISSIONS CRÉÉES AVEC SUCCÈS\n";
    echo "Les notifications WhatsApp devraient maintenant fonctionner correctement.\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
