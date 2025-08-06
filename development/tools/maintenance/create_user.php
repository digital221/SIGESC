<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Vérifier si un utilisateur existe déjà
if (User::count() > 0) {
    echo "Des utilisateurs existent déjà dans la base de données.\n";
    $users = User::all();
    echo "Liste des utilisateurs existants:\n";
    foreach ($users as $user) {
        echo "- {$user->name} ({$user->email})\n";
    }
} else {
    // Créer un nouvel utilisateur administrateur
    $user = new User();
    $user->name = 'Admin';
    $user->email = 'admin@senid.local';
    $user->password = Hash::make('password123');
    $user->email_verified_at = now();
    $user->remember_token = Str::random(10);
    $user->save();
    
    echo "Utilisateur administrateur créé avec succès!\n";
    echo "Email: admin@senid.local\n";
    echo "Mot de passe: password123\n";
}

// Afficher toutes les informations utiles pour l'utilisateur
echo "\nInformations supplémentaires:\n";
echo "- URL de connexion: http://127.0.0.1:8000/login\n";
echo "- Assurez-vous que le serveur Laravel est en cours d'exécution\n";
