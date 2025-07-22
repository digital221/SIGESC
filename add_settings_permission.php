<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Création de la permission view_settings
    $permission = Spatie\Permission\Models\Permission::create([
        'name' => 'view_settings',
        'guard_name' => 'web'
    ]);
    echo "✅ Permission 'view_settings' créée avec succès.\n";

    // Ajout de la permission au rôle admin
    $adminRole = Spatie\Permission\Models\Role::where('name', 'admin')->first();
    
    if ($adminRole) {
        $adminRole->givePermissionTo('view_settings');
        echo "✅ Permission 'view_settings' attribuée au rôle 'admin'.\n";
    } else {
        echo "❌ Le rôle 'admin' n'existe pas.\n";
    }

    // Autres permissions liées aux paramètres
    $settingsPermissions = [
        'edit_settings',
        'create_settings',
        'delete_settings',
        'manage_settings',
    ];

    foreach ($settingsPermissions as $permName) {
        // Vérifier si la permission existe déjà
        $existingPerm = Spatie\Permission\Models\Permission::where('name', $permName)->first();
        
        if (!$existingPerm) {
            // Créer la permission
            $newPerm = Spatie\Permission\Models\Permission::create([
                'name' => $permName,
                'guard_name' => 'web'
            ]);
            echo "✅ Permission '{$permName}' créée avec succès.\n";
            
            // L'ajouter au rôle admin
            if ($adminRole) {
                $adminRole->givePermissionTo($permName);
                echo "✅ Permission '{$permName}' attribuée au rôle 'admin'.\n";
            }
        } else {
            echo "⚠️ La permission '{$permName}' existe déjà.\n";
        }
    }

    // Synchroniser les permissions pour l'utilisateur admin
    $adminUser = App\Models\User::where('email', 'admin@senid.local')->first();
    if ($adminUser) {
        $adminUser->syncRoles(['admin']);
        echo "✅ Rôles synchronisés pour l'utilisateur admin.\n";
    } else {
        echo "❌ L'utilisateur admin n'a pas été trouvé.\n";
    }

} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
