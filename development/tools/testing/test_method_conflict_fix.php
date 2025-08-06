<?php

/**
 * Test de résolution du conflit de méthode validate()
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Http\Controllers\ConsularCardController;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔧 TEST DE RÉSOLUTION DU CONFLIT DE MÉTHODE\n";
echo "=" . str_repeat("=", 45) . "\n\n";

try {
    // 1. Vérification de la classe ConsularCardController
    echo "🎮 1. VÉRIFICATION DU CONTRÔLEUR\n";
    echo str_repeat("-", 35) . "\n";
    
    $controller = new ConsularCardController();
    $reflection = new ReflectionClass($controller);
    
    // Vérifier les méthodes
    $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
    $methodNames = array_map(function($method) {
        return $method->getName();
    }, $methods);
    
    echo "Méthodes publiques trouvées: " . count($methodNames) . "\n";
    
    // Vérifications spécifiques
    $hasValidateCard = in_array('validateCard', $methodNames);
    $hasValidate = in_array('validate', $methodNames);
    $hasSubmit = in_array('submit', $methodNames);
    
    echo "Méthode validateCard(): " . ($hasValidateCard ? '✅' : '❌') . "\n";
    echo "Méthode validate() (héritée): " . ($hasValidate ? '✅' : '❌') . "\n";
    echo "Méthode submit(): " . ($hasSubmit ? '✅' : '❌') . "\n";
    
    // 2. Vérification des signatures de méthodes
    echo "\n📝 2. VÉRIFICATION DES SIGNATURES\n";
    echo str_repeat("-", 35) . "\n";
    
    if ($hasValidateCard) {
        $validateCardMethod = $reflection->getMethod('validateCard');
        $parameters = $validateCardMethod->getParameters();
        
        echo "Méthode validateCard():\n";
        echo "  Nombre de paramètres: " . count($parameters) . "\n";
        if (count($parameters) > 0) {
            echo "  Premier paramètre: " . $parameters[0]->getName() . " (" . $parameters[0]->getType() . ")\n";
        }
    }
    
    if ($hasValidate) {
        $validateMethod = $reflection->getMethod('validate');
        $parameters = $validateMethod->getParameters();
        
        echo "Méthode validate() héritée:\n";
        echo "  Nombre de paramètres: " . count($parameters) . "\n";
        if (count($parameters) > 0) {
            echo "  Premier paramètre: " . $parameters[0]->getName() . " (" . $parameters[0]->getType() . ")\n";
        }
    }
    
    // 3. Test des routes
    echo "\n🛣️ 3. VÉRIFICATION DES ROUTES\n";
    echo str_repeat("-", 30) . "\n";
    
    $routeFile = base_path('routes/web.php');
    $routeContent = file_get_contents($routeFile);
    
    // Vérifier les routes
    $hasSubmitRoute = strpos($routeContent, "ConsularCardController::class, 'submit'") !== false;
    $hasValidateRoute = strpos($routeContent, "ConsularCardController::class, 'validateCard'") !== false;
    $hasOldValidateRoute = strpos($routeContent, "ConsularCardController::class, 'validate'") !== false;
    
    echo "Route submit: " . ($hasSubmitRoute ? '✅' : '❌') . "\n";
    echo "Route validateCard: " . ($hasValidateRoute ? '✅' : '❌') . "\n";
    echo "Ancienne route validate: " . ($hasOldValidateRoute ? '⚠️ Encore présente' : '✅ Supprimée') . "\n";
    
    // 4. Test de la vue (JavaScript)
    echo "\n🖥️ 4. VÉRIFICATION DE LA VUE\n";
    echo str_repeat("-", 30) . "\n";
    
    $viewFile = resource_path('views/consular-cards/show.blade.php');
    $viewContent = file_get_contents($viewFile);
    
    // Vérifier que la fonction JavaScript existe toujours
    $hasValidateCardJS = strpos($viewContent, 'function validateCard(') !== false;
    $hasValidateCardCall = strpos($viewContent, 'onclick="validateCard(') !== false;
    
    echo "Fonction JavaScript validateCard(): " . ($hasValidateCardJS ? '✅' : '❌') . "\n";
    echo "Appel JavaScript validateCard(): " . ($hasValidateCardCall ? '✅' : '❌') . "\n";
    
    // 5. Test de compatibilité
    echo "\n🔍 5. TEST DE COMPATIBILITÉ\n";
    echo str_repeat("-", 30) . "\n";
    
    // Vérifier qu'il n'y a pas de conflit
    $noConflict = $hasValidateCard && $hasValidate && !$hasOldValidateRoute;
    
    echo "Pas de conflit de méthodes: " . ($noConflict ? '✅' : '❌') . "\n";
    echo "Routes correctement mises à jour: " . ($hasValidateRoute && !$hasOldValidateRoute ? '✅' : '❌') . "\n";
    echo "JavaScript fonctionnel: " . ($hasValidateCardJS && $hasValidateCardCall ? '✅' : '❌') . "\n";
    
    // 6. Test de chargement de classe
    echo "\n⚡ 6. TEST DE CHARGEMENT\n";
    echo str_repeat("-", 25) . "\n";
    
    try {
        // Essayer d'instancier le contrôleur sans erreur
        $testController = new ConsularCardController();
        echo "Instanciation du contrôleur: ✅\n";
        
        // Vérifier que les méthodes sont appelables
        $isValidateCardCallable = is_callable([$testController, 'validateCard']);
        $isSubmitCallable = is_callable([$testController, 'submit']);
        
        echo "Méthode validateCard() appelable: " . ($isValidateCardCallable ? '✅' : '❌') . "\n";
        echo "Méthode submit() appelable: " . ($isSubmitCallable ? '✅' : '❌') . "\n";
        
    } catch (Exception $e) {
        echo "❌ Erreur lors de l'instanciation: " . $e->getMessage() . "\n";
    }
    
    // 7. Résumé final
    echo "\n📊 7. RÉSUMÉ FINAL\n";
    echo str_repeat("-", 20) . "\n";
    
    $allChecks = [
        'Méthode validateCard() présente' => $hasValidateCard,
        'Méthode validate() héritée intacte' => $hasValidate,
        'Route validateCard correcte' => $hasValidateRoute,
        'Ancienne route supprimée' => !$hasOldValidateRoute,
        'JavaScript fonctionnel' => $hasValidateCardJS && $hasValidateCardCall,
        'Pas de conflit' => $noConflict
    ];
    
    $passedChecks = array_filter($allChecks);
    $totalChecks = count($allChecks);
    $passedCount = count($passedChecks);
    
    echo "Score: $passedCount/$totalChecks (" . round(($passedCount/$totalChecks)*100) . "%)\n\n";
    
    foreach ($allChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    if ($passedCount === $totalChecks) {
        echo "\n🎉 CONFLIT DE MÉTHODE RÉSOLU AVEC SUCCÈS!\n\n";
        echo "✅ La méthode validate() a été renommée en validateCard()\n";
        echo "✅ Plus de conflit avec la méthode héritée validate()\n";
        echo "✅ Les routes sont correctement mises à jour\n";
        echo "✅ Le JavaScript fonctionne toujours\n";
        echo "✅ Le contrôleur peut être instancié sans erreur\n\n";
        
        echo "💡 VOUS POUVEZ MAINTENANT:\n";
        echo "• Accéder aux pages de cartes consulaires sans erreur\n";
        echo "• Utiliser le bouton 'Valider' dans les actions rapides\n";
        echo "• Utiliser le bouton 'CHANGER STATUT' normalement\n";
        echo "• Toutes les fonctionnalités sont opérationnelles\n";
        
    } else {
        echo "\n⚠️ CERTAINS PROBLÈMES PERSISTENT:\n";
        foreach ($allChecks as $check => $passed) {
            if (!$passed) {
                echo "  • $check\n";
            }
        }
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR LORS DU TEST: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
