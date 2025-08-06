<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

echo "=== CRÉATION COMPLÈTE DES PERMISSIONS SIGESC ===\n\n";

try {
    // Définir toutes les permissions SIGESC par module
    $modules = [
        'cards' => ['view', 'create', 'edit', 'delete', 'manage', 'approve'],
        'visas' => ['view', 'create', 'edit', 'delete', 'manage', 'approve'],
        'civil_status' => ['view', 'create', 'edit', 'delete', 'manage'],
        'legalizations' => ['view', 'create', 'edit', 'delete', 'manage'],
        'citizens' => ['view', 'create', 'edit', 'delete', 'manage'],
        'users' => ['view', 'create', 'edit', 'delete', 'manage'],
        'consular_certificates' => ['view', 'create', 'edit', 'delete', 'manage'],
        'elections' => ['view', 'create', 'edit', 'delete', 'manage'],
        'appointments' => ['view', 'create', 'edit', 'delete', 'manage'],
        'birth_records' => ['view', 'create', 'edit', 'delete', 'manage'],
        'social_affairs' => ['view', 'create', 'edit', 'delete', 'manage'],
        'document_management' => ['view', 'create', 'edit', 'delete', 'manage'],
        'settings' => ['view', 'manage']
    ];

    $totalCreated = 0;
    $totalExisting = 0;

    echo "📋 CRÉATION DES PERMISSIONS PAR MODULE:\n\n";

    foreach ($modules as $module => $actions) {
        echo "🔧 Module: {$module}\n";
        
        foreach ($actions as $action) {
            $permissionName = "{$action}_{$module}";
            
            if (!Permission::where('name', $permissionName)->exists()) {
                Permission::create(['name' => $permissionName]);
                echo "  ✅ {$permissionName} - CRÉÉE\n";
                $totalCreated++;
            } else {
                echo "  ✓ {$permissionName} - EXISTE DÉJÀ\n";
                $totalExisting++;
            }
        }
        echo "\n";
    }

    // Créer le rôle admin s'il n'existe pas
    if (!Role::where('name', 'admin')->exists()) {
        $admin = Role::create(['name' => 'admin']);
        echo "✅ Rôle admin créé\n";
    } else {
        $admin = Role::where('name', 'admin')->first();
        echo "✓ Rôle admin existe déjà\n";
    }

    // Assigner TOUTES les permissions au rôle admin
    $allPermissions = Permission::all();
    $admin->syncPermissions($allPermissions);
    echo "✅ {$allPermissions->count()} permissions assignées au rôle admin\n\n";

    // Vérifier l'utilisateur admin
    $user = User::where('email', 'admin@senid.local')->first();
    if ($user) {
        if (!$user->hasRole('admin')) {
            $user->assignRole('admin');
            echo "✅ Rôle admin assigné à l'utilisateur\n";
        } else {
            echo "✓ L'utilisateur a déjà le rôle admin\n";
        }

        echo "\n📊 RÉSUMÉ FINAL:\n";
        echo "  Permissions créées: {$totalCreated}\n";
        echo "  Permissions existantes: {$totalExisting}\n";
        echo "  Total permissions dans l'app: {$allPermissions->count()}\n";
        echo "  Permissions de l'utilisateur admin: " . $user->getAllPermissions()->count() . "\n";

        // Vérifier quelques permissions clés
        echo "\n🔍 VÉRIFICATION PERMISSIONS CLÉS:\n";
        $keyPermissions = [
            'view_cards', 'create_cards', 'manage_cards',
            'view_visas', 'create_visas', 'manage_visas',
            'view_civil_status', 'create_civil_status',
            'view_legalizations', 'create_legalizations',
            'view_users', 'manage_users',
            'view_settings', 'manage_settings'
        ];

        $allOk = true;
        foreach ($keyPermissions as $perm) {
            $has = $user->hasPermissionTo($perm);
            $status = $has ? '✅' : '❌';
            echo "  {$status} {$perm}\n";
            if (!$has) $allOk = false;
        }

        if ($allOk) {
            echo "\n🎉 PARFAIT! L'admin a TOUS les droits de l'application SIGESC!\n";
            echo "L'utilisateur admin@senid.local peut maintenant accéder à toutes les fonctionnalités.\n";
        } else {
            echo "\n⚠️ Certaines permissions sont encore manquantes.\n";
        }

    } else {
        echo "❌ Utilisateur admin@senid.local non trouvé\n";
    }

} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    exit(1);
}
