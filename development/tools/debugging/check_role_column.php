<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Afficher la structure de la table users
echo "Structure de la table users:\n";
$columns = DB::select("SHOW COLUMNS FROM users");

foreach ($columns as $column) {
    if ($column->Field === 'role') {
        echo "Nom: {$column->Field}\n";
        echo "Type: {$column->Type}\n";
        echo "Null: {$column->Null}\n";
        echo "Par défaut: {$column->Default}\n";
        
        // Si c'est un ENUM, extraire les valeurs possibles
        if (strpos($column->Type, 'enum') === 0) {
            preg_match('/enum\((.*)\)/', $column->Type, $matches);
            $values = str_getcsv($matches[1], ',', "'");
            echo "Valeurs possibles: " . implode(', ', $values) . "\n";
        }
        break;
    }
}

// Afficher les informations de tous les utilisateurs pour comprendre la structure
echo "\nUtilisateurs existants:\n";
$users = DB::table('users')->get();
foreach ($users as $user) {
    echo "ID: {$user->id}, Nom: {$user->name}, Email: {$user->email}, Rôle: {$user->role}\n";
}
