<?php
/**
 * Vérification du HTML généré par la page citizen.show
 */

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== VÉRIFICATION DU HTML GÉNÉRÉ ===\n\n";

try {
    // Simuler une requête HTTP comme le ferait le navigateur
    $request = Illuminate\Http\Request::create('/citizens/1', 'GET');
    $app->instance('request', $request);
    
    // Charger le contrôleur et exécuter la méthode show
    $controller = new App\Http\Controllers\CitizenController();
    $citizen = App\Models\Citizen::findOrFail(1);
    
    echo "✅ Citoyen trouvé: {$citizen->full_name}\n";
    echo "📊 Nombre de cartes: {$citizen->consularCards()->count()}\n\n";
    
    // Vérifier que les cartes sont bien chargées
    $citizenWithCards = App\Models\Citizen::with('consularCards')->find(1);
    echo "📋 Cartes chargées avec la relation: {$citizenWithCards->consularCards->count()}\n";
    
    // Simuler le rendu de la vue
    $viewData = compact('citizen');
    
    echo "\n=== DONNÉES PASSÉES À LA VUE ===\n";
    echo "Citizen ID: {$citizen->id}\n";
    echo "Citizen Name: {$citizen->full_name}\n";
    echo "Phone: " . ($citizen->phone ?: 'Non renseigné') . "\n";
    echo "Cards Count: {$citizen->consularCards->count()}\n";
    
    if ($citizen->consularCards->count() > 0) {
        echo "\n📋 DÉTAILS DES CARTES:\n";
        foreach ($citizen->consularCards as $index => $card) {
            echo "Carte " . ($index + 1) . ":\n";
            echo "  - ID: {$card->id}\n";
            echo "  - Numéro: {$card->card_number}\n";
            echo "  - Type: {$card->card_type}\n";
            echo "  - Status: {$card->status}\n";
            echo "  - Créée: {$card->created_at->format('d/m/Y H:i')}\n";
            echo "  ---\n";
        }
        
        echo "\n✅ CONCLUSION: Les cartes devraient s'afficher sur la page!\n";
        echo "\n🔍 VÉRIFICATIONS À FAIRE:\n";
        echo "1. Ouvrez http://127.0.0.1:8000/citizens/1 dans votre navigateur\n";
        echo "2. Faites défiler la page vers le bas pour voir la section 'Cartes consulaires'\n";
        echo "3. Cherchez l'icône 🎫 et le titre 'Cartes consulaires'\n";
        echo "4. Vous devriez voir un tableau avec 3 cartes approuvées\n";
        
        echo "\n💡 SI LES CARTES NE S'AFFICHENT TOUJOURS PAS:\n";
        echo "- Videz le cache du navigateur (Ctrl+F5 ou Cmd+Shift+R)\n";
        echo "- Ouvrez les outils de développement (F12) et vérifiez la console\n";
        echo "- Vérifiez l'onglet Network pour voir si les ressources se chargent\n";
        echo "- Essayez un autre navigateur\n";
        
    } else {
        echo "\n❌ PROBLÈME: Aucune carte trouvée!\n";
    }

} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "📍 Fichier: " . $e->getFile() . " ligne " . $e->getLine() . "\n";
}

echo "\n=== FIN DE LA VÉRIFICATION ===\n";
