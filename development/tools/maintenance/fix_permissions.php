<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

echo "=== CORRECTION DES PERMISSIONS SIGESC ===\n\n";

try {
    // 1. Créer le rôle admin s'il n'existe pas
    if (!Role::where('name', 'admin')->exists()) {
        $admin = Role::create(['name' => 'admin']);
        echo "✅ Rôle admin créé\n";
    } else {
        $admin = Role::where('name', 'admin')->first();
        echo "✅ Rôle admin trouvé\n";
    }

    // 2. Assigner toutes les permissions au rôle admin
    $permissions = Permission::all();
    $admin->syncPermissions($permissions);
    echo "✅ " . $permissions->count() . " permissions assignées au rôle admin\n";

    // 3. Trouver l'utilisateur admin
    $user = User::where('email', 'admin@senid.local')->first();
    if (!$user) {
        echo "❌ Utilisateur admin@senid.local non trouvé\n";
        exit(1);
    }

    // 4. Assigner le rôle admin à l'utilisateur
    $user->assignRole('admin');
    echo "✅ Rôle admin assigné à l'utilisateur {$user->email}\n";

    // 5. Vérifier les permissions
    $userPermissions = $user->getAllPermissions();
    echo "✅ L'utilisateur a maintenant " . $userPermissions->count() . " permissions\n";

    // 6. Créer d'autres rôles si nécessaire
    $roles = ['supervisor', 'agent', 'manager'];
    foreach ($roles as $roleName) {
        if (!Role::where('name', $roleName)->exists()) {
            Role::create(['name' => $roleName]);
            echo "✅ Rôle $roleName créé\n";
        }
    }

    echo "\n🎉 CORRECTION DES PERMISSIONS TERMINÉE AVEC SUCCÈS!\n";
    echo "L'utilisateur admin@senid.local peut maintenant accéder à toutes les fonctionnalités SIGESC.\n";

} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    exit(1);
}
