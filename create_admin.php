<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

// Créer l'utilisateur admin
$user = User::where('email', 'admin@senid.local')->first();
if (!$user) {
    $user = new User();
    $user->name = 'Administrateur SENID';
    $user->email = 'admin@senid.local';
    $user->password = Hash::make('password');
    $user->is_active = true;
    $user->save();
    echo "Utilisateur admin créé avec succès!\n";
} else {
    echo "L'utilisateur admin existe déjà, réinitialisation du mot de passe.\n";
    $user->password = Hash::make('password');
    $user->save();
}

// Créer le rôle admin si nécessaire
$adminRole = Role::where('name', 'admin')->first();
if (!$adminRole) {
    $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
    echo "Rôle admin créé avec succès!\n";
}

// Assigner le rôle admin à l'utilisateur
if (!$user->hasRole('admin')) {
    $user->assignRole('admin');
    echo "Rôle admin assigné à l'utilisateur!\n";
}

echo "=================================\n";
echo "Identifiants de connexion:\n";
echo "Email: admin@senid.local\n";
echo "Mot de passe: password\n";
echo "=================================\n";
