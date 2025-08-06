<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

// Récupérer l'utilisateur admin
$user = User::where('email', 'admin@senid.local')->first();

// Afficher l'état actuel
echo "État avant modification:\n";
echo "Nom: {$user->name}\n";
echo "Email: {$user->email}\n";
echo "Colonne 'role': {$user->role}\n";
echo "Rôle Spatie: " . ($user->roles->count() ? implode(', ', $user->roles->pluck('name')->toArray()) : 'Aucun') . "\n\n";

// Mettre à jour la colonne role pour qu'elle corresponde au rôle Spatie
$user->role = 'super-admin';
$user->save();

// Vérifier l'état après modification
$user = User::where('email', 'admin@senid.local')->first();
echo "État après modification:\n";
echo "Nom: {$user->name}\n";
echo "Email: {$user->email}\n";
echo "Colonne 'role': {$user->role}\n";
echo "Rôle Spatie: " . ($user->roles->count() ? implode(', ', $user->roles->pluck('name')->toArray()) : 'Aucun') . "\n";
