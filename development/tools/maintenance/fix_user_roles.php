<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

// Vider les caches de permissions
app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

echo "1. Mise à jour du rôle dans la base de données...\n";
$user = User::where('email', 'admin@senid.local')->first();
$user->role = 'super_admin'; // Utilisation de la valeur compatible avec l'enum
$user->save();
echo "   ✓ Rôle de l'utilisateur mis à jour vers 'super_admin'\n\n";

echo "2. Création d'un nouveau rôle Spatie compatible...\n";
// Supprimer l'ancien rôle
$oldRole = Role::where('name', 'super-admin')->first();
if ($oldRole) {
    // Sauvegarder les permissions avant de supprimer le rôle
    $permissions = $oldRole->permissions()->pluck('name')->toArray();
    echo "   - Ancien rôle 'super-admin' trouvé avec " . count($permissions) . " permissions\n";
    
    // Retirer le rôle de l'utilisateur
    $user->removeRole('super-admin');
    
    // Supprimer l'ancien rôle
    $oldRole->delete();
    echo "   - Ancien rôle supprimé\n";
    
    // Créer un nouveau rôle avec le bon nom
    $newRole = Role::create(['name' => 'super_admin']);
    echo "   - Nouveau rôle 'super_admin' créé\n";
    
    // Attribuer les mêmes permissions au nouveau rôle
    $newRole->givePermissionTo($permissions);
    echo "   - Permissions transférées au nouveau rôle\n";
    
    // Attribuer le nouveau rôle à l'utilisateur
    $user->assignRole('super_admin');
    echo "   - Nouveau rôle attribué à l'utilisateur\n";
} else {
    echo "   - Aucun rôle 'super-admin' trouvé, création d'un nouveau rôle 'super_admin'\n";
    $newRole = Role::create(['name' => 'super_admin']);
    $user->assignRole('super_admin');
}

echo "\n3. Vérification finale...\n";
// Recharger l'utilisateur
$user = User::where('email', 'admin@senid.local')->first();
echo "   - Colonne role: {$user->role}\n";
echo "   - Rôles Spatie: " . implode(', ', $user->roles->pluck('name')->toArray()) . "\n";
echo "   - L'utilisateur a le rôle super_admin: " . ($user->hasRole('super_admin') ? 'Oui' : 'Non') . "\n";

echo "\nLe problème de rôle a été résolu. Veuillez vous déconnecter et vous reconnecter\n";
echo "pour que les changements soient appliqués à votre session.\n";
