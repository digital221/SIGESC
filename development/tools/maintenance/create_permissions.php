<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

// Définir toutes les permissions nécessaires
$permissions = [
    // Permissions pour les citoyens
    'view_citizens', 'create_citizens', 'edit_citizens', 'delete_citizens',
    
    // Permissions pour les cartes consulaires
    'view_consular_cards', 'create_consular_cards', 'edit_consular_cards', 'delete_consular_cards', 
    'approve_consular_cards', 'print_consular_cards', 'deliver_consular_cards',
    
    // Permissions pour l'impression
    'view_print_jobs', 'manage_print_jobs', 'manage_printers',
    
    // Permissions pour les utilisateurs et rôles
    'view_users', 'create_users', 'edit_users', 'delete_users',
    'view_roles', 'create_roles', 'edit_roles', 'delete_roles',
    
    // Permissions pour la configuration
    'manage_settings', 'view_reports', 'export_data',
    
    // Permissions pour la gestion des consulats
    'manage_consulates'
];

// Créer les permissions
$createdPermissions = [];
foreach ($permissions as $permission) {
    $existingPermission = Permission::where('name', $permission)->first();
    if (!$existingPermission) {
        $createdPermissions[] = Permission::create(['name' => $permission]);
        echo "Permission '$permission' créée.\n";
    } else {
        echo "Permission '$permission' existe déjà.\n";
        $createdPermissions[] = $existingPermission;
    }
}

// Récupérer le rôle admin
$adminRole = Role::where('name', 'admin')->first();
if (!$adminRole) {
    $adminRole = Role::create(['name' => 'admin']);
    echo "Rôle 'admin' créé.\n";
} else {
    echo "Rôle 'admin' existe déjà.\n";
}

// Assigner toutes les permissions au rôle admin
$adminRole->syncPermissions($permissions);
echo "Toutes les permissions ont été assignées au rôle admin.\n";

// Assigner le rôle admin à notre utilisateur
$user = User::where('email', 'admin@senid.local')->first();
if ($user) {
    $user->assignRole('admin');
    echo "Rôle 'admin' assigné à l'utilisateur {$user->name}.\n";
} else {
    echo "Utilisateur admin non trouvé.\n";
}

echo "Configuration des permissions terminée.\n";
