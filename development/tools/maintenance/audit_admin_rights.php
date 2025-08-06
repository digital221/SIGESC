<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

echo "=== AUDIT COMPLET DES DROITS ADMIN SIGESC ===\n\n";

try {
    // 1. Vérifier l'utilisateur admin
    $user = User::where('email', 'admin@senid.local')->first();
    if (!$user) {
        echo "❌ Utilisateur admin non trouvé\n";
        exit(1);
    }

    echo "👤 UTILISATEUR: {$user->email}\n";
    echo "🆔 ID: {$user->id}\n";
    echo "📅 Créé le: {$user->created_at}\n\n";

    // 2. Vérifier les rôles
    echo "🎭 RÔLES ASSIGNÉS:\n";
    $userRoles = $user->roles;
    if ($userRoles->count() > 0) {
        foreach ($userRoles as $role) {
            echo "  ✅ {$role->name}\n";
        }
    } else {
        echo "  ❌ Aucun rôle assigné\n";
    }

    // 3. Lister toutes les permissions disponibles
    echo "\n📋 TOUTES LES PERMISSIONS DISPONIBLES:\n";
    $allPermissions = Permission::all();
    $hasAllPermissions = true;
    $missingPermissions = [];

    foreach ($allPermissions as $perm) {
        $hasPermission = $user->hasPermissionTo($perm->name);
        $status = $hasPermission ? '✅' : '❌';
        echo "  {$status} {$perm->name}\n";
        
        if (!$hasPermission) {
            $hasAllPermissions = false;
            $missingPermissions[] = $perm->name;
        }
    }

    // 4. Résumé des permissions
    echo "\n📊 RÉSUMÉ:\n";
    echo "  Total permissions dans l'app: " . $allPermissions->count() . "\n";
    echo "  Permissions de l'utilisateur: " . $user->getAllPermissions()->count() . "\n";
    echo "  Permissions directes: " . $user->getDirectPermissions()->count() . "\n";
    echo "  Permissions via rôles: " . $user->getPermissionsViaRoles()->count() . "\n";

    // 5. Vérification finale
    if ($hasAllPermissions) {
        echo "\n🎉 PARFAIT! L'admin a TOUS les droits de l'application SIGESC.\n";
    } else {
        echo "\n⚠️  PERMISSIONS MANQUANTES (" . count($missingPermissions) . "):\n";
        foreach ($missingPermissions as $missing) {
            echo "  ❌ {$missing}\n";
        }
        
        // Corriger automatiquement
        echo "\n🔧 CORRECTION AUTOMATIQUE...\n";
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->syncPermissions(Permission::all());
            echo "✅ Toutes les permissions assignées au rôle admin\n";
            
            if (!$user->hasRole('admin')) {
                $user->assignRole('admin');
                echo "✅ Rôle admin assigné à l'utilisateur\n";
            }
            
            echo "🎉 CORRECTION TERMINÉE! L'admin a maintenant tous les droits.\n";
        }
    }

    // 6. Vérifier les permissions spécifiques SIGESC
    echo "\n🏛️  PERMISSIONS SPÉCIFIQUES SIGESC:\n";
    $sigescPermissions = [
        'view_cards', 'create_cards', 'edit_cards', 'delete_cards', 'manage_cards', 'approve_cards',
        'view_visas', 'create_visas', 'edit_visas', 'delete_visas', 'manage_visas', 'approve_visas',
        'view_civil_status', 'create_civil_status', 'edit_civil_status', 'delete_civil_status', 'manage_civil_status',
        'view_legalizations', 'create_legalizations', 'edit_legalizations', 'delete_legalizations', 'manage_legalizations',
        'view_citizens', 'create_citizens', 'edit_citizens', 'delete_citizens', 'manage_citizens',
        'view_users', 'create_users', 'edit_users', 'delete_users', 'manage_users',
        'view_settings', 'manage_settings'
    ];

    $missingSigescPerms = [];
    foreach ($sigescPermissions as $perm) {
        $exists = Permission::where('name', $perm)->exists();
        $hasIt = $user->hasPermissionTo($perm);
        
        if (!$exists) {
            echo "  ⚠️  {$perm} (permission n'existe pas)\n";
            $missingSigescPerms[] = $perm;
        } elseif (!$hasIt) {
            echo "  ❌ {$perm} (permission existe mais pas assignée)\n";
        } else {
            echo "  ✅ {$perm}\n";
        }
    }

    // Créer les permissions SIGESC manquantes
    if (!empty($missingSigescPerms)) {
        echo "\n🔧 CRÉATION DES PERMISSIONS SIGESC MANQUANTES...\n";
        foreach ($missingSigescPerms as $perm) {
            Permission::create(['name' => $perm]);
            echo "  ✅ Permission {$perm} créée\n";
        }
        
        // Réassigner toutes les permissions à admin
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->syncPermissions(Permission::all());
            echo "✅ Toutes les permissions réassignées au rôle admin\n";
        }
    }

    echo "\n🎯 STATUT FINAL: L'utilisateur admin@senid.local a maintenant accès à toutes les fonctionnalités SIGESC!\n";

} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    exit(1);
}
