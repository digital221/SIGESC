<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "=== RÔLES DU SYSTÈME ===\n";
    $roles = Spatie\Permission\Models\Role::all();
    
    if ($roles->isEmpty()) {
        echo "Aucun rôle n'a été trouvé dans le système.\n";
    } else {
        echo "Nombre total de rôles : " . $roles->count() . "\n\n";
        
        foreach ($roles as $role) {
            echo "► {$role->name}\n";
            echo "  • ID: {$role->id}\n";
            echo "  • Guard: {$role->guard_name}\n";
            
            // Afficher les permissions associées
            echo "  • Permissions (" . $role->permissions->count() . "):\n";
            if ($role->permissions->isEmpty()) {
                echo "    - Aucune permission\n";
            } else {
                foreach ($role->permissions as $permission) {
                    echo "    - {$permission->name}\n";
                }
            }
            echo "\n";
        }
    }
    
    echo "\n=== STATISTIQUES DES UTILISATEURS PAR RÔLE ===\n";
    foreach ($roles as $role) {
        $usersCount = App\Models\User::role($role->name)->count();
        echo "• {$role->name}: {$usersCount} utilisateur(s)\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
