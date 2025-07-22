<?php

/**
 * Diagnostic de la mise à jour de statut des cartes consulaires
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\ConsularCard;
use App\Models\User;
use Illuminate\Support\Facades\Log;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔍 DIAGNOSTIC DE LA MISE À JOUR DE STATUT\n";
echo "=" . str_repeat("=", 45) . "\n\n";

try {
    // 1. Vérifier qu'on a une carte de test
    echo "📋 1. VÉRIFICATION DES DONNÉES DE TEST\n";
    echo str_repeat("-", 35) . "\n";
    
    $card = ConsularCard::find(3);
    if (!$card) {
        echo "❌ Carte ID 3 non trouvée\n";
        exit(1);
    }
    
    echo "✅ Carte trouvée: ID {$card->id}, Statut actuel: {$card->status}\n";
    
    $user = User::find(1);
    if (!$user) {
        echo "❌ Utilisateur admin non trouvé\n";
        exit(1);
    }
    
    echo "✅ Utilisateur admin trouvé: {$user->name}\n";
    
    // 2. Tester la méthode update du contrôleur
    echo "\n🎮 2. TEST DE LA MÉTHODE UPDATE\n";
    echo str_repeat("-", 30) . "\n";
    
    // Simuler une requête de mise à jour
    $originalStatus = $card->status;
    $newStatus = ($originalStatus === 'delivered') ? 'approved' : 'validated';
    
    echo "Test changement: $originalStatus → $newStatus\n";
    
    // Vérifier que la méthode update existe
    $controllerFile = app_path('Http/Controllers/ConsularCardController.php');
    $controllerContent = file_get_contents($controllerFile);
    
    $updateMethodExists = strpos($controllerContent, 'public function update(') !== false;
    echo "Méthode update existe: " . ($updateMethodExists ? '✅' : '❌') . "\n";
    
    // 3. Vérifier les validations
    echo "\n📝 3. VÉRIFICATION DES VALIDATIONS\n";
    echo str_repeat("-", 35) . "\n";
    
    $validationChecks = [
        'UpdateConsularCardRequest' => strpos($controllerContent, 'UpdateConsularCardRequest') !== false,
        'Validation status' => strpos($controllerContent, 'validated()') !== false,
        'Gestion erreurs' => strpos($controllerContent, 'try {') !== false && strpos($controllerContent, 'catch') !== false
    ];
    
    foreach ($validationChecks as $check => $passed) {
        echo "$check: " . ($passed ? '✅' : '❌') . "\n";
    }
    
    // 4. Vérifier les méthodes du modèle
    echo "\n🏗️ 4. VÉRIFICATION DU MODÈLE CONSULAR CARD\n";
    echo str_repeat("-", 40) . "\n";
    
    $modelFile = app_path('Models/ConsularCard.php');
    if (file_exists($modelFile)) {
        $modelContent = file_get_contents($modelFile);
        
        $modelChecks = [
            'Méthode submit' => strpos($modelContent, 'function submit') !== false,
            'Méthode validate' => strpos($modelContent, 'function validate') !== false,
            'Méthode approve' => strpos($modelContent, 'function approve') !== false,
            'Méthode reject' => strpos($modelContent, 'function reject') !== false,
            'Trait Notifiable' => strpos($modelContent, 'use Notifiable') !== false || strpos($modelContent, 'Notifiable') !== false
        ];
        
        foreach ($modelChecks as $check => $passed) {
            echo "$check: " . ($passed ? '✅' : '❌') . "\n";
        }
    } else {
        echo "❌ Modèle ConsularCard non trouvé\n";
    }
    
    // 5. Test de mise à jour directe
    echo "\n🧪 5. TEST DE MISE À JOUR DIRECTE\n";
    echo str_repeat("-", 35) . "\n";
    
    try {
        // Sauvegarder l'état original
        $originalData = [
            'status' => $card->status,
            'updated_at' => $card->updated_at
        ];
        
        echo "État original: {$originalData['status']}\n";
        
        // Tenter une mise à jour simple
        $card->status = $newStatus;
        $card->save();
        
        echo "✅ Mise à jour directe réussie: {$card->status}\n";
        
        // Restaurer l'état original
        $card->status = $originalData['status'];
        $card->save();
        
        echo "✅ État restauré: {$card->status}\n";
        
    } catch (Exception $e) {
        echo "❌ Erreur mise à jour directe: " . $e->getMessage() . "\n";
    }
    
    // 6. Vérifier les services de notification
    echo "\n📢 6. VÉRIFICATION DES SERVICES DE NOTIFICATION\n";
    echo str_repeat("-", 45) . "\n";
    
    $serviceChecks = [
        'WhatsAppService' => class_exists('App\\Services\\WhatsAppService'),
        'ConsularCardNotificationService' => class_exists('App\\Services\\ConsularCardNotificationService'),
        'PrintService' => class_exists('App\\Services\\PrintService')
    ];
    
    foreach ($serviceChecks as $service => $exists) {
        echo "$service: " . ($exists ? '✅' : '❌') . "\n";
    }
    
    // 7. Vérifier les événements et listeners
    echo "\n🎯 7. VÉRIFICATION DES ÉVÉNEMENTS\n";
    echo str_repeat("-", 35) . "\n";
    
    $eventChecks = [
        'ConsularCardStatusChanged' => class_exists('App\\Events\\ConsularCardStatusChanged'),
        'ConsularCardNotification' => class_exists('App\\Notifications\\ConsularCardNotification')
    ];
    
    foreach ($eventChecks as $event => $exists) {
        echo "$event: " . ($exists ? '✅' : '❌') . "\n";
    }
    
    // 8. Test de simulation AJAX
    echo "\n🌐 8. SIMULATION REQUÊTE AJAX\n";
    echo str_repeat("-", 30) . "\n";
    
    try {
        // Simuler les données d'une requête AJAX
        $requestData = [
            'status' => $newStatus,
            'notes' => 'Test de mise à jour via diagnostic'
        ];
        
        echo "Données simulées: " . json_encode($requestData) . "\n";
        
        // Vérifier que les champs sont autorisés dans le modèle
        $fillableFields = $card->getFillable();
        $statusAllowed = in_array('status', $fillableFields);
        $notesAllowed = in_array('notes', $fillableFields);
        
        echo "Champ 'status' autorisé: " . ($statusAllowed ? '✅' : '❌') . "\n";
        echo "Champ 'notes' autorisé: " . ($notesAllowed ? '✅' : '❌') . "\n";
        
    } catch (Exception $e) {
        echo "❌ Erreur simulation AJAX: " . $e->getMessage() . "\n";
    }
    
    // 9. Vérifier les permissions
    echo "\n🔐 9. VÉRIFICATION DES PERMISSIONS\n";
    echo str_repeat("-", 35) . "\n";
    
    try {
        // Vérifier si l'utilisateur a les permissions nécessaires
        $permissions = [
            'edit_cards' => $user->can('edit_cards'),
            'manage_cards' => $user->can('manage_cards'),
            'update_card_status' => $user->can('update_card_status')
        ];
        
        foreach ($permissions as $permission => $hasPermission) {
            echo "$permission: " . ($hasPermission ? '✅' : '❌') . "\n";
        }
        
    } catch (Exception $e) {
        echo "⚠️ Système de permissions non configuré ou erreur: " . $e->getMessage() . "\n";
    }
    
    // 10. Résumé et recommandations
    echo "\n📊 10. RÉSUMÉ ET RECOMMANDATIONS\n";
    echo str_repeat("-", 35) . "\n";
    
    $allChecks = array_merge($validationChecks, $modelChecks ?? [], $serviceChecks, $eventChecks);
    $passedChecks = array_filter($allChecks);
    $totalChecks = count($allChecks);
    $passedCount = count($passedChecks);
    
    $score = round(($passedCount / $totalChecks) * 100);
    echo "Score global: $passedCount/$totalChecks ($score%)\n\n";
    
    if ($score >= 80) {
        echo "✅ SYSTÈME GLOBALEMENT FONCTIONNEL\n\n";
        
        echo "🔍 CAUSES POSSIBLES DE L'ERREUR:\n";
        echo "1. Problème de validation des données côté client\n";
        echo "2. Conflit JavaScript dans l'interface\n";
        echo "3. Problème de session ou CSRF token\n";
        echo "4. Erreur temporaire de base de données\n";
        echo "5. Problème de permissions utilisateur\n\n";
        
        echo "💡 ACTIONS RECOMMANDÉES:\n";
        echo "1. Vérifier la console du navigateur pour erreurs JS\n";
        echo "2. Vérifier les logs Laravel en temps réel:\n";
        echo "   tail -f storage/logs/laravel.log\n";
        echo "3. Tester avec un autre navigateur/session\n";
        echo "4. Vérifier le token CSRF dans le formulaire\n";
        echo "5. Tester la mise à jour avec des données minimales\n";
        
    } else {
        echo "⚠️ PROBLÈMES DÉTECTÉS:\n";
        foreach ($allChecks as $check => $passed) {
            if (!$passed) {
                echo "  • $check\n";
            }
        }
        echo "\nCorrigez ces problèmes avant de continuer.\n";
    }
    
    echo "\n🎯 POUR DÉBOGUER EN TEMPS RÉEL:\n";
    echo "1. Ouvrez la console du navigateur (F12)\n";
    echo "2. Allez sur la page de la carte\n";
    echo "3. Tentez la mise à jour de statut\n";
    echo "4. Observez les erreurs dans la console\n";
    echo "5. Vérifiez l'onglet Network pour voir la requête AJAX\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR LORS DU DIAGNOSTIC: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
