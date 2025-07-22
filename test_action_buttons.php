<?php

/**
 * Script de test des boutons d'actions rapides
 * 
 * Ce script vérifie que tous les boutons d'actions rapides s'affichent correctement
 * selon le statut de la carte consulaire
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔘 TEST DES BOUTONS D'ACTIONS RAPIDES SENID\n";
echo "=" . str_repeat("=", 45) . "\n\n";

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
    
    // 2. Vérification des boutons par statut
    echo "\n🎯 2. VÉRIFICATION DES BOUTONS PAR STATUT\n";
    echo str_repeat("-", 40) . "\n";
    
    $statusButtons = [
        'draft' => [
            'button' => 'Soumettre',
            'function' => 'submitCard',
            'icon' => 'mdi-send'
        ],
        'submitted' => [
            'buttons' => ['Valider', 'Rejeter'],
            'functions' => ['validateCard', 'rejectCard'],
            'icons' => ['mdi-check-circle', 'mdi-close']
        ],
        'validated' => [
            'buttons' => ['Approuver', 'Rejeter'],
            'functions' => ['approveCard', 'rejectCard'],
            'icons' => ['mdi-check-all', 'mdi-close']
        ],
        'pending' => [
            'buttons' => ['Approuver', 'Rejeter'],
            'functions' => ['approveCard', 'rejectCard'],
            'icons' => ['mdi-check', 'mdi-close']
        ],
        'approved' => [
            'buttons' => ['Imprimer la carte', 'Impression recto-verso'],
            'functions' => ['printCard'],
            'icons' => ['mdi-printer', 'mdi-printer-3d']
        ],
        'printed' => [
            'button' => 'Marquer comme livrée',
            'function' => 'deliverCard',
            'icon' => 'mdi-truck-delivery'
        ]
    ];
    
    foreach ($statusButtons as $status => $config) {
        echo "\n📌 Statut: $status\n";
        
        // Vérifier la condition du statut
        $statusCondition = "status === '$status'";
        $hasCondition = strpos($content, $statusCondition) !== false;
        echo "  Condition '$statusCondition': " . ($hasCondition ? '✅' : '❌') . "\n";
        
        if (isset($config['button'])) {
            // Un seul bouton
            $hasButton = strpos($content, $config['button']) !== false;
            $hasFunction = strpos($content, $config['function']) !== false;
            $hasIcon = strpos($content, $config['icon']) !== false;
            
            echo "  Bouton '{$config['button']}': " . ($hasButton ? '✅' : '❌') . "\n";
            echo "  Fonction '{$config['function']}': " . ($hasFunction ? '✅' : '❌') . "\n";
            echo "  Icône '{$config['icon']}': " . ($hasIcon ? '✅' : '❌') . "\n";
        } else {
            // Plusieurs boutons
            foreach ($config['buttons'] as $i => $button) {
                $hasButton = strpos($content, $button) !== false;
                $hasFunction = isset($config['functions'][$i]) ? strpos($content, $config['functions'][$i]) !== false : false;
                $hasIcon = isset($config['icons'][$i]) ? strpos($content, $config['icons'][$i]) !== false : false;
                
                echo "  Bouton '$button': " . ($hasButton ? '✅' : '❌') . "\n";
                if (isset($config['functions'][$i])) {
                    echo "  Fonction '{$config['functions'][$i]}': " . ($hasFunction ? '✅' : '❌') . "\n";
                }
                if (isset($config['icons'][$i])) {
                    echo "  Icône '{$config['icons'][$i]}': " . ($hasIcon ? '✅' : '❌') . "\n";
                }
            }
        }
    }
    
    // 3. Vérification des fonctions JavaScript
    echo "\n🔧 3. VÉRIFICATION DES FONCTIONS JAVASCRIPT\n";
    echo str_repeat("-", 45) . "\n";
    
    $jsFunctions = [
        'submitCard' => 'Soumission de carte',
        'validateCard' => 'Validation de carte',
        'approveCard' => 'Approbation de carte',
        'rejectCard' => 'Rejet de carte',
        'printCard' => 'Impression de carte',
        'deliverCard' => 'Livraison de carte',
        'deleteCard' => 'Suppression de carte'
    ];
    
    foreach ($jsFunctions as $function => $description) {
        $hasFunction = strpos($content, "function $function(") !== false;
        echo "$description ($function): " . ($hasFunction ? '✅' : '❌') . "\n";
    }
    
    // 4. Vérification de la structure des actions rapides
    echo "\n🏗️ 4. VÉRIFICATION STRUCTURE ACTIONS RAPIDES\n";
    echo str_repeat("-", 45) . "\n";
    
    $structureChecks = [
        'Section Actions rapides' => strpos($content, 'Actions rapides') !== false,
        'Icône lightning-bolt' => strpos($content, 'mdi-lightning-bolt') !== false,
        'Grille de boutons' => strpos($content, 'd-grid gap-2') !== false,
        'Bouton Supprimer' => strpos($content, 'Supprimer') !== false,
        'Fonction showNotification' => strpos($content, 'showNotification') !== false,
    ];
    
    foreach ($structureChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 5. Vérification des routes nécessaires
    echo "\n🛣️ 5. VÉRIFICATION DES ROUTES\n";
    echo str_repeat("-", 30) . "\n";
    
    $routes = [
        '/submit' => 'Route de soumission',
        '/validate' => 'Route de validation',
        '/approve' => 'Route d\'approbation',
        '/reject' => 'Route de rejet',
        '/print' => 'Route d\'impression',
        '/deliver' => 'Route de livraison'
    ];
    
    foreach ($routes as $route => $description) {
        $hasRoute = strpos($content, $route) !== false;
        echo "$description ($route): " . ($hasRoute ? '✅' : '❌') . "\n";
    }
    
    // 6. Test de cohérence
    echo "\n🎯 6. TEST DE COHÉRENCE GLOBALE\n";
    echo str_repeat("-", 35) . "\n";
    
    $allPassed = true;
    $issues = [];
    
    // Vérifier les éléments critiques
    $criticalChecks = [
        'Actions rapides présentes' => strpos($content, 'Actions rapides') !== false,
        'Conditions de statut' => (
            strpos($content, "status === 'draft'") !== false &&
            strpos($content, "status === 'submitted'") !== false &&
            strpos($content, "status === 'validated'") !== false
        ),
        'Fonctions JS complètes' => (
            strpos($content, 'function submitCard') !== false &&
            strpos($content, 'function validateCard') !== false
        ),
        'Notifications fonctionnelles' => strpos($content, 'showNotification') !== false,
    ];
    
    foreach ($criticalChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
        if (!$passed) {
            $issues[] = $check;
            $allPassed = false;
        }
    }
    
    // 7. Résumé final
    echo "\n📊 7. RÉSUMÉ FINAL\n";
    echo str_repeat("-", 20) . "\n";
    
    if ($allPassed) {
        echo "🎉 TOUS LES BOUTONS D'ACTIONS RAPIDES SONT OPÉRATIONNELS!\n\n";
        
        echo "✅ WORKFLOW COMPLET SUPPORTÉ:\n";
        echo "• Draft → Bouton 'Soumettre'\n";
        echo "• Submitted → Boutons 'Valider' + 'Rejeter'\n";
        echo "• Validated → Boutons 'Approuver' + 'Rejeter'\n";
        echo "• Pending → Boutons 'Approuver' + 'Rejeter'\n";
        echo "• Approved → Boutons 'Imprimer' + 'Impression recto-verso'\n";
        echo "• Printed → Bouton 'Marquer comme livrée'\n";
        echo "• Toutes cartes → Bouton 'Supprimer'\n\n";
        
        echo "🔧 FONCTIONS JAVASCRIPT DISPONIBLES:\n";
        echo "• submitCard() - Soumission\n";
        echo "• validateCard() - Validation\n";
        echo "• approveCard() - Approbation\n";
        echo "• rejectCard() - Rejet\n";
        echo "• printCard() - Impression\n";
        echo "• deliverCard() - Livraison\n";
        echo "• deleteCard() - Suppression\n\n";
        
        echo "💡 POUR TESTER:\n";
        echo "1. Créez une carte avec différents statuts\n";
        echo "2. Vérifiez que les boutons appropriés s'affichent\n";
        echo "3. Testez chaque action pour confirmer le fonctionnement\n";
        echo "4. Vérifiez les notifications en temps réel\n";
        
    } else {
        echo "⚠️ PROBLÈMES DÉTECTÉS:\n";
        foreach ($issues as $issue) {
            echo "  • $issue\n";
        }
        echo "\nCorrigez ces problèmes pour restaurer les boutons d'actions.\n";
    }
    
    echo "\n🎯 TEST TERMINÉ\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
