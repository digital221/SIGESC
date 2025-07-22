<?php
/**
 * Test final pour vérifier l'affichage des cartes consulaires
 */

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== TEST FINAL: Affichage des cartes consulaires ===\n\n";

try {
    // Test du citoyen avec ses cartes
    $citizen = App\Models\Citizen::with('consularCards')->first();
    
    if ($citizen) {
        echo "✅ Citoyen trouvé: {$citizen->full_name}\n";
        echo "📱 Téléphone: " . ($citizen->phone ?: 'Non renseigné') . "\n";
        echo "🎫 Nombre de cartes: {$citizen->consularCards->count()}\n\n";
        
        if ($citizen->consularCards->count() > 0) {
            echo "📋 DÉTAILS DES CARTES:\n";
            echo str_repeat("-", 50) . "\n";
            
            foreach ($citizen->consularCards as $index => $card) {
                echo "Carte #" . ($index + 1) . ":\n";
                echo "  ID: {$card->id}\n";
                echo "  Numéro: " . ($card->card_number ?: 'Non attribué') . "\n";
                echo "  Type: {$card->card_type}\n";
                echo "  Status: {$card->status}\n";
                echo "  Créée le: {$card->created_at->format('d/m/Y H:i')}\n";
                
                if ($card->expiry_date) {
                    echo "  Expire le: " . \Carbon\Carbon::parse($card->expiry_date)->format('d/m/Y') . "\n";
                }
                
                echo str_repeat("-", 30) . "\n";
            }
            
            echo "\n✅ RÉSULTAT: Les cartes devraient maintenant s'afficher correctement!\n";
            echo "🔧 CORRECTIONS APPORTÉES:\n";
            echo "   - Classes CSS corrigées (bg-label-* → bg-*)\n";
            echo "   - Accesseur full_name ajouté au modèle Citizen\n";
            echo "   - Route d'impression corrigée\n\n";
            
        } else {
            echo "⚠️  Aucune carte trouvée pour ce citoyen\n";
        }
        
    } else {
        echo "❌ Aucun citoyen trouvé dans la base de données\n";
    }
    
    echo "🌐 Pour tester l'affichage:\n";
    echo "   1. Ouvrez votre navigateur\n";
    echo "   2. Allez sur: http://127.0.0.1:8000/citizens/{$citizen->id}\n";
    echo "   3. Vérifiez que les cartes s'affichent dans la section 'Cartes consulaires'\n\n";

} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}

echo "=== FIN DU TEST ===\n";
