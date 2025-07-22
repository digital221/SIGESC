<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

// Vider les caches de permissions
app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

try {
    // Supprimer toutes les permissions et rôles existants pour repartir proprement
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    Permission::truncate();
    Role::truncate();
    DB::table('role_has_permissions')->truncate();
    DB::table('model_has_roles')->truncate();
    DB::table('model_has_permissions')->truncate();
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    
    echo "Création des permissions...\n";
    
    // Créer les permissions pour les citoyens
    $citizenPermissions = [
        'view_citizens', 
        'create_citizens',
        'edit_citizens',
        'delete_citizens'
    ];
    
    // Créer les permissions pour les cartes consulaires
    $cardPermissions = [
        'view_consular_cards', 
        'create_consular_cards', 
        'edit_consular_cards',
        'print_consular_cards',
        'validate_consular_cards',
        'delete_consular_cards'
    ];
    
    // Créer les permissions pour les utilisateurs
    $userPermissions = [
        'view_users',
        'create_users', 
        'edit_users',
        'delete_users'
    ];
    
    // Permissions de configuration et rapports
    $otherPermissions = [
        'view_dashboard',
        'view_settings',
        'edit_settings',
        'view_reports',
        'view_activity_logs'
    ];
    
    // Combiner toutes les permissions
    $allPermissions = array_merge(
        $citizenPermissions,
        $cardPermissions,
        $userPermissions,
        $otherPermissions
    );
    
    // Créer les permissions dans la base de données
    foreach ($allPermissions as $permission) {
        Permission::create(['name' => $permission]);
        echo "  - Permission '$permission' créée\n";
    }
    
    echo "\nCréation des rôles...\n";
    
    // Créer les rôles
    $adminRole = Role::create(['name' => 'super-admin']);
    $agentRole = Role::create(['name' => 'agent']);
    $receptionistRole = Role::create(['name' => 'receptionist']);
    
    echo "  - Rôle 'super-admin' créé\n";
    echo "  - Rôle 'agent' créé\n";
    echo "  - Rôle 'receptionist' créé\n";
    
    // Donner toutes les permissions au rôle admin
    $adminRole->givePermissionTo($allPermissions);
    echo "\nToutes les permissions ont été attribuées au rôle 'super-admin'\n";
    
    // Donner des permissions limitées au rôle agent
    $agentRole->givePermissionTo([
        'view_dashboard',
        'view_citizens', 'create_citizens', 'edit_citizens',
        'view_consular_cards', 'create_consular_cards', 'edit_consular_cards', 'print_consular_cards',
        'view_activity_logs'
    ]);
    echo "Permissions de base attribuées au rôle 'agent'\n";
    
    // Donner des permissions très limitées au rôle réceptionniste
    $receptionistRole->givePermissionTo([
        'view_dashboard',
        'view_citizens', 'create_citizens',
        'view_consular_cards', 'create_consular_cards'
    ]);
    echo "Permissions limitées attribuées au rôle 'receptionist'\n";
    
    // Attribuer le rôle admin à notre utilisateur administrateur
    $admin = User::where('email', 'admin@senid.local')->first();
    if ($admin) {
        $admin->assignRole('super-admin');
        echo "\nL'utilisateur '{$admin->name}' ({$admin->email}) a reçu le rôle 'super-admin'\n";
    }
    
    echo "\nConfiguration des permissions terminée avec succès!\n";
    
} catch (\Exception $e) {
    echo "ERREUR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
