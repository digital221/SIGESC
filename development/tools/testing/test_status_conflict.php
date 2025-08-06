<?php

/**
 * Test du conflit de statuts résolu
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\ConsularCard;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔧 TEST DU CONFLIT DE STATUTS RÉSOLU\n";
echo "=" . str_repeat("=", 40) . "\n\n";

try {
    // 1. Authentification
    $user = User::find(1);
    Auth::login($user);
    echo "✅ Utilisateur connecté: {$user->name}\n";
    
    // 2. Récupérer la carte de test
    $card = ConsularCard::find(11);
    if (!$card) {
        echo "❌ Carte ID 11 non trouvée\n";
        exit(1);
    }
    
    echo "✅ Carte trouvée: ID {$card->id}\n";
    echo "📊 Statut initial: {$card->status}\n\n";
    
    // 3. Tests de changement de statut avec les actions rapides
    $statusTests = [
        [
            'name' => 'Test Validation (Actions Rapides)',
            'target_status' => 'validated',
            'notes' => 'Test validation via actions rapides'
        ],
        [
            'name' => 'Test Approbation (Actions Rapides)', 
            'target_status' => 'approved',
            'notes' => 'Test approbation via actions rapides'
        ],
        [
            'name' => 'Test Rejet (Actions Rapides)',
            'target_status' => 'rejected',
            'notes' => 'Test rejet via actions rapides',
            'rejection_reason' => 'Test de rejet depuis actions rapides'
        ],
        [
            'name' => 'Test Soumission (Modal Changer Statut)',
            'target_status' => 'submitted',
            'notes' => 'Test soumission via modal'
        ]
    ];
    
    foreach ($statusTests as $i => $test) {
        echo "🧪 TEST " . ($i + 1) . ": {$test['name']}\n";
        echo str_repeat("-", 50) . "\n";
        
        // Sauvegarder l'état avant test
        $statusBefore = $card->fresh()->status;
        echo "📋 Statut avant: $statusBefore\n";
        
        // Créer la requête
        $requestData = [
            'status' => $test['target_status'],
            'notes' => $test['notes']
        ];
        
        if (isset($test['rejection_reason'])) {
            $requestData['rejection_reason'] = $test['rejection_reason'];
        }
        
        $request = new Request();
        $request->merge($requestData);
        $request->headers->set('Accept', 'application/json');
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        
        echo "📤 Données envoyées: " . json_encode($requestData) . "\n";
        
        try {
            // Appeler le contrôleur
            $controller = new \App\Http\Controllers\ConsularCardController();
            $response = $controller->update($request, $card);
            
            if ($response instanceof \Illuminate\Http\JsonResponse) {
                $data = $response->getData(true);
                $statusCode = $response->getStatusCode();
                
                echo "📡 Status Code: $statusCode\n";
                
                if ($data['success']) {
                    $statusAfter = $card->fresh()->status;
                    echo "✅ Succès: {$data['message']}\n";
                    echo "📊 Statut après: $statusAfter\n";
                    
                    if ($statusAfter !== $statusBefore) {
                        echo "🎉 CHANGEMENT RÉUSSI: $statusBefore → $statusAfter\n";
                    } else {
                        echo "⚠️  STATUT INCHANGÉ: $statusBefore (possible règle métier)\n";
                    }
                    
                    if (isset($data['status_changed'])) {
                        echo "🔄 Status changed flag: " . ($data['status_changed'] ? 'true' : 'false') . "\n";
                    }
                } else {
                    echo "❌ Échec: {$data['message']}\n";
                    if (isset($data['errors'])) {
                        echo "🔍 Erreurs: " . json_encode($data['errors']) . "\n";
                    }
                }
            } else {
                echo "📄 Réponse non-JSON: " . get_class($response) . "\n";
            }
            
        } catch (\Exception $e) {
            echo "💥 Exception: " . $e->getMessage() . "\n";
            echo "📍 Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
        }
        
        echo "\n";
        
        // Pause entre les tests
        if ($i < count($statusTests) - 1) {
            echo "⏳ Pause 3 secondes...\n\n";
            sleep(3);
        }
    }
    
    // 4. État final
    $finalCard = $card->fresh();
    echo "📊 ÉTAT FINAL DE LA CARTE:\n";
    echo str_repeat("-", 25) . "\n";
    echo "ID: {$finalCard->id}\n";
    echo "Statut: {$finalCard->status}\n";
    echo "Notes: " . ($finalCard->notes ?? 'null') . "\n";
    echo "Mis à jour: {$finalCard->updated_at}\n";
    
    echo "\n🎯 RÉSUMÉ DES CORRECTIONS:\n";
    echo "✅ Suppression de la réinitialisation du statut\n";
    echo "✅ Gestion intelligente des prérequis de statut\n";
    echo "✅ Fallback en cas d'erreur des méthodes du modèle\n";
    echo "✅ Logs détaillés pour diagnostic\n";
    echo "✅ Support des deux variantes (validated/supervisor_validated)\n";
    
    echo "\n📊 Surveillez les logs en temps réel:\n";
    echo "tail -f storage/logs/laravel.log\n";
    
} catch (\Exception $e) {
    echo "💥 ERREUR FATALE:\n";
    echo "Type: " . get_class($e) . "\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
