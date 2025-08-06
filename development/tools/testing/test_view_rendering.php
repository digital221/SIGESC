<?php
/**
 * Test du rendu de la vue citizen.show avec les cartes
 */

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== TEST DU RENDU DE LA VUE CITIZEN.SHOW ===\n\n";

try {
    // Charger le citoyen avec ses cartes
    $citizen = App\Models\Citizen::with('consularCards')->first();
    
    if (!$citizen) {
        echo "❌ Aucun citoyen trouvé\n";
        exit(1);
    }
    
    echo "✅ Citoyen chargé: {$citizen->full_name}\n";
    echo "📊 Nombre de cartes: {$citizen->consularCards->count()}\n\n";
    
    // Simuler le rendu de la section des cartes
    echo "=== SIMULATION DU RENDU HTML DES CARTES ===\n";
    
    if ($citizen->consularCards->count() > 0) {
        echo "<div class=\"card\">\n";
        echo "  <h5 class=\"card-header\">🎫 Cartes consulaires <span class=\"badge bg-primary\">{$citizen->consularCards->count()}</span></h5>\n";
        echo "  <div class=\"card-body\">\n";
        echo "    <div class=\"table-responsive\">\n";
        echo "      <table class=\"table table-hover\">\n";
        echo "        <thead class=\"table-light\">\n";
        echo "          <tr>\n";
        echo "            <th>Numéro</th>\n";
        echo "            <th>Type</th>\n";
        echo "            <th>Statut</th>\n";
        echo "            <th>Date de demande</th>\n";
        echo "            <th>Validité</th>\n";
        echo "          </tr>\n";
        echo "        </thead>\n";
        echo "        <tbody>\n";
        
        foreach ($citizen->consularCards as $card) {
            $statusConfig = [
                'pending' => ['class' => 'bg-warning text-dark', 'icon' => 'mdi-clock-outline', 'text' => 'En attente'],
                'approved' => ['class' => 'bg-success text-white', 'icon' => 'mdi-check-circle', 'text' => 'Approuvée'],
                'printed' => ['class' => 'bg-info text-white', 'icon' => 'mdi-printer', 'text' => 'Imprimée'],
                'delivered' => ['class' => 'bg-primary text-white', 'icon' => 'mdi-truck-delivery', 'text' => 'Livrée'],
                'rejected' => ['class' => 'bg-danger text-white', 'icon' => 'mdi-close-circle', 'text' => 'Rejetée'],
            ];
            $config = $statusConfig[$card->status] ?? $statusConfig['pending'];
            
            echo "          <tr>\n";
            echo "            <td><span class=\"fw-medium\">" . ($card->card_number ?: 'Non attribué') . "</span></td>\n";
            echo "            <td><span class=\"text-capitalize\">{$card->card_type}</span></td>\n";
            echo "            <td><span class=\"badge {$config['class']}\"><i class=\"mdi {$config['icon']} me-1\"></i>{$config['text']}</span></td>\n";
            echo "            <td>{$card->created_at->format('d/m/Y')}<br><small class=\"text-muted\">{$card->created_at->diffForHumans()}</small></td>\n";
            
            if ($card->expiry_date) {
                $expiryDate = \Carbon\Carbon::parse($card->expiry_date);
                echo "            <td>{$expiryDate->format('d/m/Y')}<br><small class=\"text-muted\">";
                if ($expiryDate->isPast()) {
                    echo "<span class=\"text-danger\">Expirée</span>";
                } else {
                    echo "Expire dans {$expiryDate->diffForHumans()}";
                }
                echo "</small></td>\n";
            } else {
                echo "            <td><span class=\"text-muted\">Non définie</span></td>\n";
            }
            
            echo "          </tr>\n";
        }
        
        echo "        </tbody>\n";
        echo "      </table>\n";
        echo "    </div>\n";
        echo "  </div>\n";
        echo "</div>\n";
        
        echo "\n✅ HTML généré avec succès!\n";
        echo "📝 Le problème pourrait être:\n";
        echo "   1. La section des cartes est plus bas sur la page (faire défiler)\n";
        echo "   2. Un problème de CSS qui cache la section\n";
        echo "   3. Un problème JavaScript qui empêche l'affichage\n\n";
        
    } else {
        echo "⚠️  Aucune carte à afficher\n";
    }
    
    // Vérifier le contenu exact de la vue
    echo "=== VÉRIFICATION DU FICHIER VUE ===\n";
    $viewPath = resource_path('views/citizens/show.blade.php');
    if (file_exists($viewPath)) {
        $viewContent = file_get_contents($viewPath);
        $hasCardsSection = strpos($viewContent, 'Cartes consulaires') !== false;
        $hasTableStructure = strpos($viewContent, 'table-responsive') !== false;
        $hasStatusConfig = strpos($viewContent, 'statusConfig') !== false;
        
        echo "📄 Fichier vue trouvé: {$viewPath}\n";
        echo "🎫 Section cartes présente: " . ($hasCardsSection ? "✅ OUI" : "❌ NON") . "\n";
        echo "📊 Structure table présente: " . ($hasTableStructure ? "✅ OUI" : "❌ NON") . "\n";
        echo "🏷️  Configuration statuts présente: " . ($hasStatusConfig ? "✅ OUI" : "❌ NON") . "\n";
        
        if ($hasCardsSection && $hasTableStructure && $hasStatusConfig) {
            echo "\n✅ La vue semble correcte. Le problème est probablement visuel.\n";
            echo "💡 SOLUTIONS À ESSAYER:\n";
            echo "   1. Faire défiler la page vers le bas\n";
            echo "   2. Vérifier la console du navigateur (F12)\n";
            echo "   3. Vider le cache du navigateur\n";
            echo "   4. Redémarrer le serveur Laravel\n";
        }
        
    } else {
        echo "❌ Fichier vue non trouvé\n";
    }

} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "📍 Fichier: " . $e->getFile() . " ligne " . $e->getLine() . "\n";
}

echo "\n=== FIN DU TEST ===\n";
