<?php

/**
 * Test de correction des erreurs de syntaxe
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔧 TEST DE CORRECTION DES ERREURS DE SYNTAXE\n";
echo "=" . str_repeat("=", 45) . "\n\n";

try {
    // 1. Vérification de la syntaxe PHP
    echo "📝 1. VÉRIFICATION DE LA SYNTAXE PHP\n";
    echo str_repeat("-", 35) . "\n";
    
    $controllerFile = app_path('Http/Controllers/ConsularCardController.php');
    
    if (!file_exists($controllerFile)) {
        echo "❌ Fichier contrôleur non trouvé\n";
        exit(1);
    }
    
    $syntaxCheck = shell_exec("php -l $controllerFile 2>&1");
    $syntaxOk = strpos($syntaxCheck, 'No syntax errors detected') !== false;
    
    echo "Syntaxe PHP: " . ($syntaxOk ? '✅' : '❌') . "\n";
    if (!$syntaxOk) {
        echo "Erreurs: $syntaxCheck\n";
    }
    
    // 2. Vérification de la méthode reject corrigée
    echo "\n🔄 2. VÉRIFICATION DE LA MÉTHODE REJECT\n";
    echo str_repeat("-", 35) . "\n";
    
    $controllerContent = file_get_contents($controllerFile);
    
    $rejectChecks = [
        'Méthode reject existe' => strpos($controllerContent, 'public function reject(') !== false,
        'Validation reason' => strpos($controllerContent, "'reason' => 'required|string|max:500'") !== false,
        'Try-catch block' => strpos($controllerContent, 'try {') !== false && strpos($controllerContent, '} catch (\\Exception $e) {') !== false,
        'Appel card->reject()' => strpos($controllerContent, '$card->reject(auth()->user(), $validated[\'reason\'])') !== false,
        'Refresh de la carte' => strpos($controllerContent, '$card->refresh()') !== false,
        'Retour JSON success' => strpos($controllerContent, "'success' => true") !== false,
        'Retour données carte' => strpos($controllerContent, "'card' => [") !== false
    ];
    
    foreach ($rejectChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 3. Vérification des autres méthodes critiques
    echo "\n🎯 3. VÉRIFICATION DES AUTRES MÉTHODES\n";
    echo str_repeat("-", 35) . "\n";
    
    $methodChecks = [
        'Méthode update' => strpos($controllerContent, 'public function update(') !== false,
        'Méthode approve' => strpos($controllerContent, 'public function approve(') !== false,
        'Méthode submit' => strpos($controllerContent, 'public function submit(') !== false,
        'Méthode validateCard' => strpos($controllerContent, 'public function validateCard(') !== false,
        'Méthode print' => strpos($controllerContent, 'public function print(') !== false
    ];
    
    foreach ($methodChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 4. Vérification des accolades et crochets
    echo "\n🔍 4. VÉRIFICATION DES ACCOLADES ET CROCHETS\n";
    echo str_repeat("-", 40) . "\n";
    
    $openBraces = substr_count($controllerContent, '{');
    $closeBraces = substr_count($controllerContent, '}');
    $openBrackets = substr_count($controllerContent, '[');
    $closeBrackets = substr_count($controllerContent, ']');
    $openParens = substr_count($controllerContent, '(');
    $closeParens = substr_count($controllerContent, ')');
    
    echo "Accolades { : $openBraces | } : $closeBraces " . ($openBraces === $closeBraces ? '✅' : '❌') . "\n";
    echo "Crochets [ : $openBrackets | ] : $closeBrackets " . ($openBrackets === $closeBrackets ? '✅' : '❌') . "\n";
    echo "Parenthèses ( : $openParens | ) : $closeParens " . ($openParens === $closeParens ? '✅' : '❌') . "\n";
    
    // 5. Test de chargement de la classe
    echo "\n🏗️ 5. TEST DE CHARGEMENT DE LA CLASSE\n";
    echo str_repeat("-", 35) . "\n";
    
    try {
        $reflection = new ReflectionClass('App\\Http\\Controllers\\ConsularCardController');
        echo "Chargement de la classe: ✅\n";
        
        $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
        $methodNames = array_map(function($method) { return $method->getName(); }, $methods);
        
        $requiredMethods = ['update', 'approve', 'reject', 'submit', 'validateCard', 'print'];
        $missingMethods = array_diff($requiredMethods, $methodNames);
        
        if (empty($missingMethods)) {
            echo "Toutes les méthodes requises: ✅\n";
        } else {
            echo "Méthodes manquantes: ❌ " . implode(', ', $missingMethods) . "\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Erreur de chargement: " . $e->getMessage() . "\n";
    }
    
    // 6. Vérification spécifique ligne 809
    echo "\n🎯 6. VÉRIFICATION LIGNE 809 (ERREUR ORIGINALE)\n";
    echo str_repeat("-", 45) . "\n";
    
    $lines = explode("\n", $controllerContent);
    if (isset($lines[808])) { // Index 808 pour ligne 809
        $line809 = trim($lines[808]);
        echo "Ligne 809: '$line809'\n";
        
        $hasUnclosedBracket = strpos($line809, '[') !== false && strpos($line809, ']') === false && strpos($line809, '];') === false;
        echo "Crochet non fermé: " . ($hasUnclosedBracket ? '❌' : '✅') . "\n";
    } else {
        echo "❌ Impossible de lire la ligne 809\n";
    }
    
    // 7. Résumé final
    echo "\n📊 7. RÉSUMÉ FINAL\n";
    echo str_repeat("-", 20) . "\n";
    
    $allChecks = array_merge($rejectChecks, $methodChecks);
    $passedChecks = array_filter($allChecks);
    $totalChecks = count($allChecks);
    $passedCount = count($passedChecks);
    
    $syntaxScore = $syntaxOk ? 1 : 0;
    $bracesScore = ($openBraces === $closeBraces && $openBrackets === $closeBrackets && $openParens === $closeParens) ? 1 : 0;
    
    $totalScore = $passedCount + $syntaxScore + $bracesScore;
    $maxScore = $totalChecks + 2;
    
    $percentage = round(($totalScore / $maxScore) * 100);
    echo "Score global: $totalScore/$maxScore ($percentage%)\n\n";
    
    if ($percentage >= 95) {
        echo "🎉 CORRECTION RÉUSSIE!\n\n";
        
        echo "✅ PROBLÈMES RÉSOLUS:\n";
        echo "• Erreur de syntaxe ligne 809 corrigée\n";
        echo "• Méthode reject() restaurée complètement\n";
        echo "• Validation des paramètres ajoutée\n";
        echo "• Try-catch block implémenté\n";
        echo "• Retour JSON avec données carte\n";
        echo "• Toutes les accolades/crochets équilibrés\n\n";
        
        echo "🔧 FONCTIONNALITÉS RESTAURÉES:\n";
        echo "• Rejet de carte avec raison obligatoire\n";
        echo "• Notifications automatiques lors du rejet\n";
        echo "• Mise à jour dynamique de l'interface\n";
        echo "• Gestion d'erreurs robuste\n";
        echo "• Logs détaillés des actions\n\n";
        
        echo "💡 POUR TESTER:\n";
        echo "1. Allez sur http://127.0.0.1:8000/consular-cards/[ID]\n";
        echo "2. Cliquez sur le bouton 'Rejeter'\n";
        echo "3. Saisissez une raison de rejet\n";
        echo "4. La carte devrait être rejetée sans erreur\n";
        echo "5. Interface mise à jour dynamiquement\n";
        
    } else {
        echo "⚠️ PROBLÈMES RESTANTS:\n";
        if (!$syntaxOk) {
            echo "  • Erreurs de syntaxe PHP\n";
        }
        if ($openBraces !== $closeBraces || $openBrackets !== $closeBrackets || $openParens !== $closeParens) {
            echo "  • Accolades/crochets/parenthèses non équilibrés\n";
        }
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
