<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

// Récupérer l'utilisateur
$user = User::where('email', 'admin@senid.local')->first();

echo "Informations de l'utilisateur:\n";
echo "Nom: {$user->name}\n";
echo "Email: {$user->email}\n";
echo "Rôle assigné dans DB: " . ($user->roles->count() ? implode(', ', $user->roles->pluck('name')->toArray()) : 'Aucun') . "\n\n";

echo "Permissions directes: \n";
$directPermissions = $user->getDirectPermissions();
if ($directPermissions->count() > 0) {
    foreach($directPermissions as $permission) {
        echo "- {$permission->name}\n";
    }
} else {
    echo "Aucune permission directe assignée.\n";
}

echo "\nPermissions via rôles: \n";
$rolePermissions = $user->getPermissionsViaRoles();
if ($rolePermissions->count() > 0) {
    foreach($rolePermissions as $permission) {
        echo "- {$permission->name}\n";
    }
} else {
    echo "Aucune permission via rôles assignée.\n";
}

echo "\nToutes les permissions: \n";
$allPermissions = $user->getAllPermissions();
if ($allPermissions->count() > 0) {
    foreach($allPermissions as $permission) {
        echo "- {$permission->name}\n";
    }
} else {
    echo "Aucune permission assignée.\n";
}

// Vérifions si le modèle User utilise bien le trait HasRoles
$reflectionClass = new ReflectionClass($user);
$traits = collect(class_uses_recursive($user));
echo "\nLe modèle User utilise le trait HasRoles: " . ($traits->contains('Spatie\Permission\Traits\HasRoles') ? 'Oui' : 'Non') . "\n";
