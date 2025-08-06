<?php

use Illuminate\Support\Facades\DB;

require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🔧 Ajout d'un alias temporaire pour date_of_birth...\n";

try {
    // Vérifier si la colonne date_of_birth existe déjà
    $columns = DB::select("SHOW COLUMNS FROM citizens LIKE 'date_of_birth'");

    if (empty($columns)) {
        // Ajouter la colonne date_of_birth comme alias de birth_date
        DB::statement("ALTER TABLE citizens ADD COLUMN date_of_birth DATE GENERATED ALWAYS AS (birth_date) VIRTUAL");
        echo "✅ Alias date_of_birth ajouté avec succès\n";
    } else {
        echo "⚠️  La colonne date_of_birth existe déjà\n";
    }

    // Faire de même pour place_of_birth
    $columns = DB::select("SHOW COLUMNS FROM citizens LIKE 'place_of_birth'");

    if (empty($columns)) {
        DB::statement("ALTER TABLE citizens ADD COLUMN place_of_birth VARCHAR(255) GENERATED ALWAYS AS (birth_place) VIRTUAL");
        echo "✅ Alias place_of_birth ajouté avec succès\n";
    } else {
        echo "⚠️  La colonne place_of_birth existe déjà\n";
    }

} catch (\Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
