<?php

/**
 * Script de correction des permissions admin SIGESC
 * Ce script corrige les problèmes d'accès 403 pour les administrateurs
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

echo "\n";
echo "===================================================\n";
echo "🔑 CORRECTIF DE PERMISSIONS ADMIN SIGESC\n";
echo "===================================================\n";

// 1. Vérifier si la table permissions existe
try {
    $hasPermissionTables = Schema::hasTable('permissions') && Schema::hasTable('roles');
    if (!$hasPermissionTables) {
        echo "❌ Erreur: Tables de permissions Spatie non trouvées. Exécutez d'abord les migrations.\n";
        exit(1);
    }
} catch (\Exception $e) {
    echo "❌ Erreur de connexion à la base de données: " . $e->getMessage() . "\n";
    exit(1);
}

// 2. Créer ou récupérer le rôle admin
$adminRole = Role::firstOrCreate(['name' => 'admin']);
echo "✅ Rôle admin " . ($adminRole->wasRecentlyCreated ? 'créé' : 'existant') . ".\n";

// 3. Définir les permissions critiques système
$criticalPermissions = [
    // Permissions système
    'access_dashboard',
    'access_settings',
    'view_statistics',
    'manage_users',
    'manage_roles',
    'manage_permissions',
    'view_logs',
    'access_api',
    
    // Permissions pour les modules de base
    'birth-records.*',
    'birth-records.view',
    'birth-records.create',
    'birth-records.edit',
    'birth-records.delete',
    'birth-records.validate',
    'birth-records.archive',
    'birth-records.pdf',
    'birth-records.ocr',
    'birth-records.export',
    'birth-records.import',
    
    // Permissions autres modules
    'cards.*',
    'cards.view',
    'cards.create',
    'cards.edit',
    'cards.delete',
    
    'visas.*',
    'visas.view',
    'visas.create',
    'visas.edit',
    'visas.delete',
    
    'legalizations.*',
    'legalizations.view',
    'legalizations.create',
    'legalizations.edit',
    'legalizations.delete',
    
    'certificates.*',
    'certificates.view',
    'certificates.create',
    'certificates.edit',
    'certificates.delete',
    
    'elections.*',
    'elections.view',
    'elections.create',
    'elections.edit',
    'elections.delete',
    
    'passports.*',
    'passports.view',
    'passports.create',
    'passports.edit',
    'passports.delete',
    
    'identity-cards.*',
    'identity-cards.view',
    'identity-cards.create',
    'identity-cards.edit',
    'identity-cards.delete',
    
    // Permissions génériques pour tous les modules
    '*.view',
    '*.create', 
    '*.edit',
    '*.delete',
    '*.export',
    '*.import',
    '*.validate',
    '*.archive',
];

// 4. Créer toutes les permissions manquantes
$permissionsCreated = 0;
foreach ($criticalPermissions as $permName) {
    $permission = Permission::firstOrCreate(['name' => $permName]);
    if ($permission->wasRecentlyCreated) {
        $permissionsCreated++;
    }
}

echo "✅ $permissionsCreated nouvelles permissions créées.\n";

// 5. Donner toutes les permissions au rôle admin
$permissions = Permission::all();
$adminRole->syncPermissions($permissions);
echo "✅ Toutes les permissions synchronisées avec le rôle admin (" . $permissions->count() . " permissions).\n";

// 6. S'assurer que tous les utilisateurs admin ont le rôle admin
$adminUsers = User::whereHas('roles', function ($query) {
    $query->where('name', 'admin');
})->get();

$adminEmailsPattern = ['%admin%', '%super%', '%root%'];
$possibleAdmins = User::where(function ($query) use ($adminEmailsPattern) {
    foreach ($adminEmailsPattern as $pattern) {
        $query->orWhere('email', 'like', $pattern);
    }
})->get();

$assignedCount = 0;

// Assigner le rôle admin aux utilisateurs qui ont admin dans leur email mais pas le rôle
foreach ($possibleAdmins as $user) {
    if (!$user->hasRole('admin')) {
        $user->assignRole('admin');
        $assignedCount++;
    }
}

echo "✅ Rôle admin assigné à $assignedCount utilisateurs supplémentaires.\n";

// 7. S'assurer que le premier utilisateur a toujours le rôle admin
$firstUser = User::orderBy('id', 'asc')->first();
if ($firstUser && !$firstUser->hasRole('admin')) {
    $firstUser->assignRole('admin');
    echo "✅ Rôle admin assigné au premier utilisateur ({$firstUser->email}).\n";
}

// 8. Vider le cache des permissions
try {
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    Cache::flush();
    echo "✅ Cache des permissions vidé avec succès.\n";
} catch (\Exception $e) {
    echo "⚠️ Avertissement lors du vidage du cache: " . $e->getMessage() . "\n";
}

// 9. Vérifier les utilisateurs admin
echo "\n--- Utilisateurs avec rôle admin ---\n";
$adminUsers = User::role('admin')->get();
foreach ($adminUsers as $admin) {
    echo "- {$admin->name} ({$admin->email})\n";
}

// 10. Afficher un résumé
echo "\n=== RÉSUMÉ ===\n";
echo "Rôle admin: " . ($adminRole ? "Existant avec " . $adminRole->permissions->count() . " permissions" : "Non trouvé") . "\n";
echo "Utilisateurs admin: " . $adminUsers->count() . "\n";
echo "Total permissions système: " . Permission::count() . "\n";

echo "\n✅ CORRECTIF APPLIQUÉ AVEC SUCCÈS!\n";
echo "Les utilisateurs admin devraient maintenant avoir accès à toutes les pages.\n";
echo "Si le problème persiste, vérifiez les middleware de protection des routes et les contrôleurs.\n";
echo "===================================================\n";
