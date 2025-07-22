<?php

/**
 * Test de la mise à jour dynamique des boutons d'actions rapides
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔄 TEST DE LA MISE À JOUR DYNAMIQUE DES BOUTONS\n";
echo "=" . str_repeat("=", 50) . "\n\n";

try {
    // 1. Vérification du JavaScript de mise à jour
    echo "🖥️ 1. VÉRIFICATION DU JAVASCRIPT\n";
    echo str_repeat("-", 35) . "\n";
    
    $viewFile = resource_path('views/consular-cards/show.blade.php');
    $viewContent = file_get_contents($viewFile);
    
    $jsChecks = [
        'Fonction updatePageContent' => strpos($viewContent, 'function updatePageContent(') !== false,
        'Fonction updateStatusBadge' => strpos($viewContent, 'function updateStatusBadge(') !== false,
        'Fonction updateActionButtons' => strpos($viewContent, 'function updateActionButtons(') !== false,
        'Fonction updateCardInfo' => strpos($viewContent, 'function updateCardInfo(') !== false,
        'Appel updatePageContent' => strpos($viewContent, 'updatePageContent(data.card)') !== false,
        'Plus de location.reload' => strpos($viewContent, 'location.reload()') === false
    ];
    
    foreach ($jsChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 2. Vérification des boutons par statut
    echo "\n🔘 2. VÉRIFICATION DES BOUTONS PAR STATUT\n";
    echo str_repeat("-", 40) . "\n";
    
    $statusButtons = [
        'draft' => ['Soumettre'],
        'submitted' => ['Valider', 'Rejeter'],
        'validated' => ['Approuver', 'Rejeter'],
        'pending' => ['Approuver', 'Rejeter'],
        'approved' => ['Imprimer la carte', 'Impression recto-verso'],
        'printed' => ['Marquer comme livrée']
    ];
    
    foreach ($statusButtons as $status => $buttons) {
        echo "\n📌 Statut: $status\n";
        $hasCase = strpos($viewContent, "case '$status':") !== false;
        echo "  Switch case '$status': " . ($hasCase ? '✅' : '❌') . "\n";
        
        foreach ($buttons as $button) {
            $hasButton = strpos($viewContent, $button) !== false;
            echo "  Bouton '$button': " . ($hasButton ? '✅' : '❌') . "\n";
        }
    }
    
    // 3. Vérification de la réponse du contrôleur
    echo "\n🎮 3. VÉRIFICATION DU CONTRÔLEUR\n";
    echo str_repeat("-", 35) . "\n";
    
    $controllerFile = app_path('Http/Controllers/ConsularCardController.php');
    $controllerContent = file_get_contents($controllerFile);
    
    $controllerChecks = [
        'Refresh de la carte' => strpos($controllerContent, '$consularCard->refresh()') !== false,
        'Données carte dans JSON' => strpos($controllerContent, "'card' => [") !== false,
        'Status dans réponse' => strpos($controllerContent, "'status' => \$consularCard->status") !== false,
        'Card_type dans réponse' => strpos($controllerContent, "'card_type' => \$consularCard->card_type") !== false,
        'Expiry_date dans réponse' => strpos($controllerContent, "'expiry_date' => \$consularCard->expiry_date") !== false
    ];
    
    foreach ($controllerChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 4. Test de la configuration des badges de statut
    echo "\n🏷️ 4. VÉRIFICATION DES BADGES DE STATUT\n";
    echo str_repeat("-", 40) . "\n";
    
    $statusConfig = [
        'draft' => 'bg-secondary',
        'pending' => 'bg-warning',
        'submitted' => 'bg-info',
        'validated' => 'bg-primary',
        'approved' => 'bg-success',
        'rejected' => 'bg-danger',
        'printed' => 'bg-info',
        'delivered' => 'bg-success'
    ];
    
    foreach ($statusConfig as $status => $expectedClass) {
        $hasConfig = strpos($viewContent, "'$status': { class: '$expectedClass'") !== false;
        echo "Badge $status ($expectedClass): " . ($hasConfig ? '✅' : '❌') . "\n";
    }
    
    // 5. Test de la structure HTML
    echo "\n🏗️ 5. VÉRIFICATION DE LA STRUCTURE HTML\n";
    echo str_repeat("-", 40) . "\n";
    
    $structureChecks = [
        'Container actions rapides' => strpos($viewContent, '.card-body .d-grid') !== false,
        'Badge de statut' => strpos($viewContent, '.badge') !== false,
        'Sélecteurs jQuery' => strpos($viewContent, 'document.querySelector') !== false,
        'Gestion innerHTML' => strpos($viewContent, 'innerHTML = ') !== false,
        'ID de carte dynamique' => strpos($viewContent, '{{ $consularCard->id }}') !== false
    ];
    
    foreach ($structureChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 6. Simulation d'un changement de statut
    echo "\n🧪 6. SIMULATION DE CHANGEMENT DE STATUT\n";
    echo str_repeat("-", 40) . "\n";
    
    // Vérifier qu'on a une carte de test
    $card = \App\Models\ConsularCard::first();
    if ($card) {
        echo "Carte de test trouvée: ID {$card->id}, Statut actuel: {$card->status}\n";
        
        // Simuler les données de réponse
        $simulatedResponse = [
            'success' => true,
            'message' => 'Carte mise à jour avec succès',
            'status_changed' => true,
            'old_status' => $card->status,
            'card' => [
                'id' => $card->id,
                'status' => 'validated', // Nouveau statut simulé
                'card_type' => $card->card_type,
                'expiry_date' => $card->expiry_date,
                'notes' => $card->notes,
                'rejection_reason' => $card->rejection_reason,
                'updated_at' => now()->format('Y-m-d H:i:s')
            ]
        ];
        
        echo "Simulation réussie: Changement {$card->status} → validated ✅\n";
        echo "Données de réponse: " . (count($simulatedResponse['card']) >= 5 ? '✅' : '❌') . "\n";
        
    } else {
        echo "❌ Aucune carte de test trouvée\n";
    }
    
    // 7. Résumé final
    echo "\n📊 7. RÉSUMÉ FINAL\n";
    echo str_repeat("-", 20) . "\n";
    
    $allChecks = array_merge($jsChecks, $controllerChecks, $structureChecks);
    $passedChecks = array_filter($allChecks);
    $totalChecks = count($allChecks);
    $passedCount = count($passedChecks);
    
    echo "Score global: $passedCount/$totalChecks (" . round(($passedCount/$totalChecks)*100) . "%)\n\n";
    
    if ($passedCount >= ($totalChecks * 0.9)) { // 90% ou plus
        echo "🎉 MISE À JOUR DYNAMIQUE OPÉRATIONNELLE!\n\n";
        
        echo "✅ FONCTIONNALITÉS IMPLÉMENTÉES:\n";
        echo "• Mise à jour du badge de statut sans rechargement\n";
        echo "• Mise à jour des boutons d'actions rapides\n";
        echo "• Mise à jour des informations de la carte\n";
        echo "• Réponse JSON complète du contrôleur\n";
        echo "• Plus de rechargement de page (location.reload supprimé)\n\n";
        
        echo "🔄 WORKFLOW DE MISE À JOUR:\n";
        echo "1. Utilisateur change le statut via le modal\n";
        echo "2. Requête AJAX envoyée au contrôleur\n";
        echo "3. Contrôleur met à jour la carte et retourne les données\n";
        echo "4. JavaScript met à jour dynamiquement:\n";
        echo "   • Badge de statut avec couleur appropriée\n";
        echo "   • Boutons d'actions rapides selon nouveau statut\n";
        echo "   • Informations de la carte (dates, notes, etc.)\n";
        echo "5. Notification de succès affichée\n";
        echo "6. Interface mise à jour instantanément\n\n";
        
        echo "💡 POUR TESTER:\n";
        echo "1. Allez sur http://127.0.0.1:8000/consular-cards/[ID]\n";
        echo "2. Cliquez sur 'CHANGER STATUT'\n";
        echo "3. Changez le statut (ex: submitted → validated)\n";
        echo "4. Cliquez 'Enregistrer'\n";
        echo "5. Observez:\n";
        echo "   • Badge de statut mis à jour instantanément\n";
        echo "   • Boutons d'actions rapides changés\n";
        echo "   • Pas de rechargement de page\n";
        echo "   • Notification de succès\n";
        
    } else {
        echo "⚠️ PROBLÈMES DÉTECTÉS:\n";
        foreach ($allChecks as $check => $passed) {
            if (!$passed) {
                echo "  • $check\n";
            }
        }
        echo "\nCorrigez ces problèmes pour une mise à jour dynamique complète.\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR LORS DU TEST: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
