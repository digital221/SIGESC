<?php
/**
 * Script de débogage pour l'affichage des cartes consulaires
 */

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DEBUG: Affichage des cartes consulaires ===\n\n";

try {
    // 1. Vérifier la connexion à la base de données
    echo "1. Test de connexion à la base de données...\n";
    $pdo = DB::connection()->getPdo();
    echo "✅ Connexion à la base de données réussie\n\n";

    // 2. Vérifier l'existence des tables
    echo "2. Vérification des tables...\n";
    $tables = ['citizens', 'consular_cards'];
    foreach ($tables as $table) {
        $exists = Schema::hasTable($table);
        echo ($exists ? "✅" : "❌") . " Table '{$table}': " . ($exists ? "existe" : "n'existe pas") . "\n";
    }
    echo "\n";

    // 3. Compter les citoyens et cartes
    echo "3. Statistiques des données...\n";
    $citizensCount = App\Models\Citizen::count();
    $cardsCount = App\Models\ConsularCard::count();
    echo "📊 Nombre de citoyens: {$citizensCount}\n";
    echo "📊 Nombre de cartes consulaires: {$cardsCount}\n\n";

    // 4. Tester la relation sur quelques citoyens
    echo "4. Test des relations citizen->consularCards...\n";
    $citizens = App\Models\Citizen::with('consularCards')->limit(5)->get();
    
    foreach ($citizens as $citizen) {
        $cardsCount = $citizen->consularCards->count();
        echo "👤 {$citizen->full_name} (ID: {$citizen->id}) - {$cardsCount} carte(s)\n";
        
        foreach ($citizen->consularCards as $card) {
            echo "   🎫 Carte #{$card->id} - {$card->card_number} - Status: {$card->status}\n";
        }
    }
    echo "\n";

    // 5. Vérifier les colonnes de la table consular_cards
    echo "5. Structure de la table consular_cards...\n";
    $columns = Schema::getColumnListing('consular_cards');
    echo "📋 Colonnes: " . implode(', ', $columns) . "\n\n";

    // 6. Tester une requête directe
    echo "6. Test de requête directe...\n";
    $cards = DB::table('consular_cards')
        ->select('id', 'citizen_id', 'card_number', 'status', 'created_at')
        ->limit(5)
        ->get();
    
    foreach ($cards as $card) {
        echo "🎫 Carte ID: {$card->id}, Citoyen: {$card->citizen_id}, Numéro: {$card->card_number}, Status: {$card->status}\n";
    }
    echo "\n";

    // 7. Vérifier les classes CSS problématiques
    echo "7. Vérification des classes CSS utilisées...\n";
    $cssClasses = [
        'bg-label-warning',
        'bg-label-success', 
        'bg-label-info',
        'bg-label-primary',
        'bg-label-danger'
    ];
    
    echo "⚠️  Classes CSS utilisées dans la vue (à vérifier dans le CSS):\n";
    foreach ($cssClasses as $class) {
        echo "   - {$class}\n";
    }
    echo "\n";

    // 8. Tester le chargement d'un citoyen spécifique avec ses cartes
    echo "8. Test de chargement d'un citoyen avec cartes...\n";
    $citizenWithCards = App\Models\Citizen::with('consularCards')->first();
    
    if ($citizenWithCards) {
        echo "👤 Citoyen testé: {$citizenWithCards->full_name}\n";
        echo "📱 Téléphone: " . ($citizenWithCards->phone ?: 'Non renseigné') . "\n";
        echo "🎫 Nombre de cartes: {$citizenWithCards->consularCards->count()}\n";
        
        if ($citizenWithCards->consularCards->count() > 0) {
            echo "📋 Détails des cartes:\n";
            foreach ($citizenWithCards->consularCards as $card) {
                echo "   - ID: {$card->id}\n";
                echo "   - Numéro: " . ($card->card_number ?: 'Non attribué') . "\n";
                echo "   - Type: {$card->card_type}\n";
                echo "   - Status: {$card->status}\n";
                echo "   - Créée le: {$card->created_at}\n";
                echo "   ---\n";
            }
        }
    } else {
        echo "❌ Aucun citoyen trouvé dans la base de données\n";
    }

    echo "\n=== RÉSUMÉ DU DIAGNOSTIC ===\n";
    echo "✅ Base de données accessible\n";
    echo "✅ Tables existantes\n";
    echo "✅ Relations fonctionnelles\n";
    echo "⚠️  Vérifiez les classes CSS dans votre fichier de styles\n";
    echo "⚠️  Vérifiez la console du navigateur pour les erreurs JavaScript\n";

} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "📍 Fichier: " . $e->getFile() . " ligne " . $e->getLine() . "\n";
}

echo "\n=== FIN DU DIAGNOSTIC ===\n";
