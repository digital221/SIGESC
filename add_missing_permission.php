<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Vérifier si la permission existe déjà
    $existingPerm = Spatie\Permission\Models\Permission::where('name', 'manage_settings')->first();
    
    if (!$existingPerm) {
        // Créer la permission
        $newPerm = Spatie\Permission\Models\Permission::create([
            'name' => 'manage_settings',
            'guard_name' => 'web'
        ]);
        echo "✅ Permission 'manage_settings' créée avec succès.\n";
        
        // L'ajouter au rôle admin
        $adminRole = Spatie\Permission\Models\Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo('manage_settings');
            echo "✅ Permission 'manage_settings' attribuée au rôle 'admin'.\n";
        } else {
            echo "❌ Le rôle 'admin' n'existe pas.\n";
        }
        
        // L'ajouter également au rôle super_admin (si existant)
        $superAdminRole = Spatie\Permission\Models\Role::where('name', 'super_admin')->first();
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo('manage_settings');
            echo "✅ Permission 'manage_settings' attribuée au rôle 'super_admin'.\n";
        }
    } else {
        echo "⚠️ La permission 'manage_settings' existe déjà.\n";
    }

    // Synchroniser les permissions pour l'utilisateur admin
    $adminUser = App\Models\User::where('email', 'admin@senid.local')->first();
    if ($adminUser) {
        // Nous vérifions si l'utilisateur a déjà un rôle 
        $role = $adminUser->roles->first() ? $adminUser->roles->first()->name : 'super_admin';
        $adminUser->syncRoles([$role]);
        echo "✅ Rôles synchronisés pour l'utilisateur admin ({$role}).\n";
    } else {
        echo "❌ L'utilisateur admin n'a pas été trouvé.\n";
    }

} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
