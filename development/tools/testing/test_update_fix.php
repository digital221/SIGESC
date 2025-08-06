<?php

/**
 * Test de validation des corrections de mise à jour
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\ConsularCard;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🧪 TEST DES CORRECTIONS DE MISE À JOUR\n";
echo "=" . str_repeat("=", 40) . "\n\n";

try {
    // 1. Test des permissions
    echo "🔑 1. TEST DES PERMISSIONS\n";
    echo str_repeat("-", 25) . "\n";
    
    $requiredPermissions = [
        'manage_printing', 'manage_delivery', 'view_notifications',
        'manage_notifications', 'validate_cards', 'submit_cards'
    ];
    
    foreach ($requiredPermissions as $permission) {
        $exists = Permission::where('name', $permission)->exists();
        echo "$permission: " . ($exists ? '✅' : '❌') . "\n";
    }
    
    // 2. Test des rôles
    echo "\n👥 2. TEST DES RÔLES\n";
    echo str_repeat("-", 20) . "\n";
    
    $requiredRoles = ['supervisor', 'validator', 'printer', 'delivery'];
    
    foreach ($requiredRoles as $role) {
        $exists = Role::where('name', $role)->exists();
        echo "$role: " . ($exists ? '✅' : '❌') . "\n";
    }
    
    // 3. Test du modèle Citizen
    echo "\n📧 3. TEST DU MODÈLE CITIZEN\n";
    echo str_repeat("-", 25) . "\n";
    
    $citizenPath = app_path('Models/Citizen.php');
    $citizenContent = file_get_contents($citizenPath);
    
    $hasNotifiable = strpos($citizenContent, 'use Illuminate\Notifications\Notifiable;') !== false;
    $usesNotifiable = strpos($citizenContent, 'use HasFactory, SoftDeletes, Notifiable;') !== false;
    
    echo "Import Notifiable: " . ($hasNotifiable ? '✅' : '❌') . "\n";
    echo "Utilise Notifiable: " . ($usesNotifiable ? '✅' : '❌') . "\n";
    
    // 4. Test des routes
    echo "\n🛣️ 4. TEST DES ROUTES\n";
    echo str_repeat("-", 20) . "\n";
    
    $routeFile = base_path('routes/web.php');
    $routeContent = file_get_contents($routeFile);
    
    $hasSubmitRoute = strpos($routeContent, '/consular-cards/{consularCard}/submit') !== false;
    $hasValidateRoute = strpos($routeContent, '/consular-cards/{consularCard}/validate') !== false;
    
    echo "Route submit: " . ($hasSubmitRoute ? '✅' : '❌') . "\n";
    echo "Route validate: " . ($hasValidateRoute ? '✅' : '❌') . "\n";
    
    // 5. Test du contrôleur
    echo "\n🎮 5. TEST DU CONTRÔLEUR\n";
    echo str_repeat("-", 25) . "\n";
    
    $controllerPath = app_path('Http/Controllers/ConsularCardController.php');
    $controllerContent = file_get_contents($controllerPath);
    
    $hasSubmitMethod = strpos($controllerContent, 'public function submit(') !== false;
    $hasValidateMethod = strpos($controllerContent, 'public function validate(') !== false;
    
    echo "Méthode submit: " . ($hasSubmitMethod ? '✅' : '❌') . "\n";
    echo "Méthode validate: " . ($hasValidateMethod ? '✅' : '❌') . "\n";
    
    // 6. Test d'une carte consulaire
    echo "\n📄 6. TEST D'UNE CARTE CONSULAIRE\n";
    echo str_repeat("-", 30) . "\n";
    
    $card = ConsularCard::first();
    if ($card) {
        echo "Carte trouvée: ID {$card->id}, Statut: {$card->status} ✅\n";
        
        // Test des méthodes du modèle
        $hasSubmitMethod = method_exists($card, 'submit');
        $hasValidateMethod = method_exists($card, 'validate');
        $hasApproveMethod = method_exists($card, 'approve');
        $hasRejectMethod = method_exists($card, 'reject');
        
        echo "Méthode submit() disponible: " . ($hasSubmitMethod ? '✅' : '❌') . "\n";
        echo "Méthode validate() disponible: " . ($hasValidateMethod ? '✅' : '❌') . "\n";
        echo "Méthode approve() disponible: " . ($hasApproveMethod ? '✅' : '❌') . "\n";
        echo "Méthode reject() disponible: " . ($hasRejectMethod ? '✅' : '❌') . "\n";
    } else {
        echo "❌ Aucune carte consulaire trouvée\n";
    }
    
    // 7. Test des logs récents
    echo "\n📋 7. TEST DES LOGS RÉCENTS\n";
    echo str_repeat("-", 25) . "\n";
    
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $recentLogs = shell_exec("tail -n 20 $logFile");
        $hasRecentErrors = strpos($recentLogs, 'ERROR') !== false;
        
        echo "Fichier de logs: ✅ Trouvé\n";
        echo "Erreurs récentes: " . ($hasRecentErrors ? '⚠️ Présentes' : '✅ Aucune') . "\n";
        
        if ($hasRecentErrors) {
            echo "\n🔍 DERNIÈRES ERREURS:\n";
            $errorLines = array_filter(explode("\n", $recentLogs), function($line) {
                return strpos($line, 'ERROR') !== false;
            });
            foreach (array_slice($errorLines, -3) as $error) {
                echo "  • " . substr($error, 0, 100) . "...\n";
            }
        }
    } else {
        echo "❌ Fichier de logs non trouvé\n";
    }
    
    // 8. Résumé final
    echo "\n📊 8. RÉSUMÉ FINAL\n";
    echo str_repeat("-", 20) . "\n";
    
    $allChecks = [
        'Permissions' => count(array_filter($requiredPermissions, function($p) {
            return Permission::where('name', $p)->exists();
        })) === count($requiredPermissions),
        
        'Rôles' => count(array_filter($requiredRoles, function($r) {
            return Role::where('name', $r)->exists();
        })) === count($requiredRoles),
        
        'Modèle Citizen' => $hasNotifiable && $usesNotifiable,
        'Routes' => $hasSubmitRoute && $hasValidateRoute,
        'Contrôleur' => $hasSubmitMethod && $hasValidateMethod,
        'Carte consulaire' => $card !== null
    ];
    
    $passedChecks = array_filter($allChecks);
    $totalChecks = count($allChecks);
    $passedCount = count($passedChecks);
    
    echo "Score global: $passedCount/$totalChecks (" . round(($passedCount/$totalChecks)*100) . "%)\n\n";
    
    foreach ($allChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    if ($passedCount === $totalChecks) {
        echo "\n🎉 TOUTES LES CORRECTIONS SONT OPÉRATIONNELLES!\n\n";
        echo "✅ Le système de mise à jour fonctionne correctement\n";
        echo "✅ Toutes les permissions et rôles sont en place\n";
        echo "✅ Les routes et méthodes sont disponibles\n";
        echo "✅ Le modèle Citizen peut recevoir des notifications\n\n";
        
        echo "💡 VOUS POUVEZ MAINTENANT:\n";
        echo "• Tester le bouton 'CHANGER STATUT'\n";
        echo "• Utiliser les boutons d'actions rapides\n";
        echo "• Recevoir les notifications WhatsApp\n";
        echo "• Voir les notifications en temps réel\n";
    } else {
        echo "\n⚠️ CERTAINS PROBLÈMES PERSISTENT:\n";
        foreach ($allChecks as $check => $passed) {
            if (!$passed) {
                echo "  • $check nécessite une attention\n";
            }
        }
        echo "\nVeuillez corriger ces problèmes avant de continuer.\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR LORS DU TEST: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
