<?php

/**
 * Script de test de l'optimisation de l'interface utilisateur
 * 
 * Ce script vérifie que l'optimisation des boutons "Modifier" a été correctement appliquée
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🎨 TEST D'OPTIMISATION DE L'INTERFACE UTILISATEUR SENID\n";
echo "=" . str_repeat("=", 55) . "\n\n";

try {
    // 1. Vérification du fichier de vue
    echo "📄 1. VÉRIFICATION DU FICHIER DE VUE\n";
    echo str_repeat("-", 35) . "\n";
    
    $showViewPath = resource_path('views/consular-cards/show.blade.php');
    
    if (!file_exists($showViewPath)) {
        echo "❌ Fichier de vue non trouvé: $showViewPath\n";
        exit(1);
    }
    
    $content = file_get_contents($showViewPath);
    echo "✅ Fichier de vue trouvé et lu\n";
    
    // 2. Vérification du bouton principal optimisé
    echo "\n🔘 2. VÉRIFICATION DU BOUTON PRINCIPAL\n";
    echo str_repeat("-", 40) . "\n";
    
    $checks = [
        'Bouton "CHANGER STATUT"' => strpos($content, 'CHANGER STATUT') !== false,
        'Icône swap-horizontal' => strpos($content, 'mdi-swap-horizontal') !== false,
        'Modal target correct' => strpos($content, 'data-bs-target="#editCardModal"') !== false,
        'Titre modal mis à jour' => strpos($content, 'Changer le Statut de la Carte') !== false,
    ];
    
    foreach ($checks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 3. Vérification de la suppression du bouton dupliqué
    echo "\n🗑️ 3. VÉRIFICATION SUPPRESSION BOUTON DUPLIQUÉ\n";
    echo str_repeat("-", 45) . "\n";
    
    // Compter les occurrences de "Modifier" (il ne devrait plus y en avoir dans les boutons)
    $modifierCount = substr_count($content, '>Modifier<');
    $editRouteCount = substr_count($content, "route('consular-cards.edit'");
    
    echo "Boutons 'Modifier' restants: $modifierCount " . ($modifierCount === 0 ? '✅' : '❌') . "\n";
    echo "Routes d'édition restantes: $editRouteCount " . ($editRouteCount === 0 ? '✅' : '❌') . "\n";
    
    // 4. Vérification de la cohérence de l'interface
    echo "\n🎯 4. VÉRIFICATION DE LA COHÉRENCE\n";
    echo str_repeat("-", 35) . "\n";
    
    $coherenceChecks = [
        'Un seul bouton principal' => substr_count($content, 'data-bs-toggle="modal"') === 1,
        'Modal fonctionnel' => strpos($content, 'id="editCardModal"') !== false,
        'JavaScript présent' => strpos($content, 'editCardForm') !== false,
        'Gestion des statuts' => strpos($content, 'reasonField') !== false,
    ];
    
    foreach ($coherenceChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 5. Test de structure HTML
    echo "\n🏗️ 5. VALIDATION STRUCTURE HTML\n";
    echo str_repeat("-", 35) . "\n";
    
    $structureChecks = [
        'Header avec bouton' => strpos($content, 'class="card-header"') !== false,
        'Actions rapides' => strpos($content, 'Actions rapides') !== false,
        'Modal complet' => strpos($content, 'class="modal fade"') !== false,
        'Formulaire AJAX' => strpos($content, 'id="editCardForm"') !== false,
    ];
    
    foreach ($structureChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 6. Résumé de l'optimisation
    echo "\n📊 6. RÉSUMÉ DE L'OPTIMISATION\n";
    echo str_repeat("-", 30) . "\n";
    
    $allPassed = true;
    $issues = [];
    
    // Vérifier les éléments critiques
    if (strpos($content, 'CHANGER STATUT') === false) {
        $issues[] = "Bouton principal non renommé";
        $allPassed = false;
    }
    
    if ($modifierCount > 0) {
        $issues[] = "Boutons 'Modifier' encore présents";
        $allPassed = false;
    }
    
    if ($editRouteCount > 0) {
        $issues[] = "Routes d'édition encore présentes";
        $allPassed = false;
    }
    
    if (substr_count($content, 'data-bs-toggle="modal"') !== 1) {
        $issues[] = "Nombre incorrect de boutons modal";
        $allPassed = false;
    }
    
    if ($allPassed) {
        echo "🎉 OPTIMISATION RÉUSSIE!\n\n";
        echo "✅ Bouton unique 'CHANGER STATUT' implémenté\n";
        echo "✅ Bouton dupliqué 'Modifier' supprimé\n";
        echo "✅ Interface cohérente et optimisée\n";
        echo "✅ Modal fonctionnel avec titre approprié\n";
        echo "✅ Icône appropriée (swap-horizontal)\n\n";
        
        echo "🚀 AVANTAGES DE L'OPTIMISATION:\n";
        echo "• Interface plus claire et intuitive\n";
        echo "• Nom de bouton plus descriptif\n";
        echo "• Élimination de la confusion utilisateur\n";
        echo "• Cohérence visuelle améliorée\n";
        echo "• Focus sur l'action principale (changement de statut)\n\n";
        
        echo "💡 POUR TESTER:\n";
        echo "1. Allez sur http://127.0.0.1:8000/consular-cards/[ID]\n";
        echo "2. Vérifiez qu'il n'y a qu'un seul bouton 'CHANGER STATUT'\n";
        echo "3. Cliquez dessus pour ouvrir le modal\n";
        echo "4. Vérifiez le titre du modal\n";
        echo "5. Testez le changement de statut\n";
        
    } else {
        echo "⚠️ PROBLÈMES DÉTECTÉS:\n";
        foreach ($issues as $issue) {
            echo "  • $issue\n";
        }
        echo "\nCorrigez ces problèmes avant de continuer.\n";
    }
    
    echo "\n🎯 TEST TERMINÉ\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
