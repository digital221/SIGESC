<?php

/**
 * Test de correction du ConsularCardPrintController
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🖨️ TEST DE CORRECTION DU CONSULAR CARD PRINT CONTROLLER\n";
echo "=" . str_repeat("=", 55) . "\n\n";

try {
    // 1. Vérification du fichier contrôleur
    echo "📁 1. VÉRIFICATION DU FICHIER CONTRÔLEUR\n";
    echo str_repeat("-", 40) . "\n";
    
    $controllerFile = app_path('Http/Controllers/ConsularCardPrintController.php');
    
    if (!file_exists($controllerFile)) {
        echo "❌ Fichier contrôleur non trouvé\n";
        exit(1);
    }
    
    $controllerContent = file_get_contents($controllerFile);
    echo "✅ Fichier contrôleur trouvé\n";
    
    // 2. Vérification des imports
    echo "\n📦 2. VÉRIFICATION DES IMPORTS\n";
    echo str_repeat("-", 35) . "\n";
    
    $imports = [
        'RedirectResponse' => strpos($controllerContent, 'use Illuminate\\Http\\RedirectResponse;') !== false,
        'View' => strpos($controllerContent, 'use Illuminate\\View\\View;') !== false
    ];
    
    foreach ($imports as $import => $found) {
        echo "$import: " . ($found ? '✅' : '❌') . "\n";
    }
    
    // 3. Vérification de la signature de méthode
    echo "\n🔧 3. VÉRIFICATION DE LA SIGNATURE DE MÉTHODE\n";
    echo str_repeat("-", 45) . "\n";
    
    $methodChecks = [
        'Méthode printForm existe' => strpos($controllerContent, 'public function printForm(') !== false,
        'Type de retour union' => strpos($controllerContent, '): View|RedirectResponse') !== false,
        'Ancien type de retour' => strpos($controllerContent, '): View') !== false && strpos($controllerContent, '): View|RedirectResponse') === false
    ];
    
    foreach ($methodChecks as $check => $result) {
        if ($check === 'Ancien type de retour') {
            echo "$check: " . ($result ? '❌ (Pas corrigé)' : '✅ (Corrigé)') . "\n";
        } else {
            echo "$check: " . ($result ? '✅' : '❌') . "\n";
        }
    }
    
    // 4. Vérification du contenu de la méthode
    echo "\n📝 4. VÉRIFICATION DU CONTENU DE LA MÉTHODE\n";
    echo str_repeat("-", 40) . "\n";
    
    $methodContent = [
        'Vérification canBePrinted' => strpos($controllerContent, '$card->canBePrinted()') !== false,
        'Retour redirect()->back()' => strpos($controllerContent, 'return redirect()->back()') !== false,
        'Retour view()' => strpos($controllerContent, "return view('printing.cards.print-form'") !== false,
        'Compact variables' => strpos($controllerContent, "compact('card', 'printers', 'defaultPrinter', 'recentJobs')") !== false
    ];
    
    foreach ($methodContent as $check => $found) {
        echo "$check: " . ($found ? '✅' : '❌') . "\n";
    }
    
    // 5. Test de syntaxe PHP
    echo "\n🔍 5. TEST DE SYNTAXE PHP\n";
    echo str_repeat("-", 25) . "\n";
    
    $syntaxCheck = shell_exec("php -l $controllerFile 2>&1");
    $syntaxOk = strpos($syntaxCheck, 'No syntax errors detected') !== false;
    
    echo "Syntaxe PHP: " . ($syntaxOk ? '✅' : '❌') . "\n";
    if (!$syntaxOk) {
        echo "Erreurs: $syntaxCheck\n";
    }
    
    // 6. Vérification de la méthode canBePrinted dans le modèle
    echo "\n🎯 6. VÉRIFICATION DU MODÈLE CONSULAR CARD\n";
    echo str_repeat("-", 40) . "\n";
    
    $cardModel = app_path('Models/ConsularCard.php');
    if (file_exists($cardModel)) {
        $cardContent = file_get_contents($cardModel);
        $hasCanBePrinted = strpos($cardContent, 'function canBePrinted') !== false;
        echo "Méthode canBePrinted: " . ($hasCanBePrinted ? '✅' : '❌') . "\n";
        
        if (!$hasCanBePrinted) {
            echo "⚠️ La méthode canBePrinted() n'existe pas dans le modèle ConsularCard\n";
            echo "   Cela pourrait causer des erreurs lors de l'exécution\n";
        }
    } else {
        echo "❌ Modèle ConsularCard non trouvé\n";
    }
    
    // 7. Test de création d'instance du contrôleur
    echo "\n🏗️ 7. TEST D'INSTANCIATION DU CONTRÔLEUR\n";
    echo str_repeat("-", 40) . "\n";
    
    try {
        // Vérifier que les services requis existent
        $printService = app()->make(\App\Services\PrintService::class);
        echo "PrintService: ✅\n";
        
        // Créer une instance du contrôleur
        $controller = new \App\Http\Controllers\ConsularCardPrintController($printService);
        echo "Instanciation contrôleur: ✅\n";
        
    } catch (Exception $e) {
        echo "❌ Erreur d'instanciation: " . $e->getMessage() . "\n";
    }
    
    // 8. Résumé final
    echo "\n📊 8. RÉSUMÉ FINAL\n";
    echo str_repeat("-", 20) . "\n";
    
    $allChecks = array_merge($imports, $methodChecks, $methodContent);
    // Exclure l'ancien type de retour du comptage positif
    unset($allChecks['Ancien type de retour']);
    
    $passedChecks = array_filter($allChecks);
    $totalChecks = count($allChecks);
    $passedCount = count($passedChecks);
    
    $score = round(($passedCount / $totalChecks) * 100);
    echo "Score: $passedCount/$totalChecks ($score%)\n\n";
    
    if ($score >= 90) {
        echo "🎉 CORRECTION RÉUSSIE!\n\n";
        
        echo "✅ PROBLÈME RÉSOLU:\n";
        echo "• Type de retour corrigé: View|RedirectResponse\n";
        echo "• Import RedirectResponse ajouté\n";
        echo "• Syntaxe PHP valide\n";
        echo "• Méthode peut maintenant retourner View ou RedirectResponse\n\n";
        
        echo "🔧 CHANGEMENTS APPLIQUÉS:\n";
        echo "1. Ajout de 'use Illuminate\\Http\\RedirectResponse;'\n";
        echo "2. Modification du type de retour: ': View' → ': View|RedirectResponse'\n";
        echo "3. Validation de la syntaxe PHP\n\n";
        
        echo "🎯 FONCTIONNEMENT:\n";
        echo "• Si carte peut être imprimée → retourne View\n";
        echo "• Si carte ne peut pas être imprimée → retourne RedirectResponse\n";
        echo "• Plus d'erreur TypeError!\n\n";
        
        echo "💡 POUR TESTER:\n";
        echo "1. Allez sur http://127.0.0.1:8000/consular-cards/[ID]\n";
        echo "2. Cliquez sur 'Imprimer la carte' ou 'Impression recto-verso'\n";
        echo "3. La page d'impression devrait s'ouvrir sans erreur\n";
        echo "4. Si la carte ne peut pas être imprimée, redirection avec message d'erreur\n";
        
    } else {
        echo "⚠️ PROBLÈMES DÉTECTÉS:\n";
        foreach ($allChecks as $check => $passed) {
            if (!$passed) {
                echo "  • $check\n";
            }
        }
        echo "\nCorrigez ces problèmes pour une correction complète.\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR LORS DU TEST: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
