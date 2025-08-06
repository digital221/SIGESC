<?php

/**
 * Test réel de mise à jour de statut
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\ConsularCard;
use App\Models\User;
use App\Http\Requests\UpdateConsularCardRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🧪 TEST RÉEL DE MISE À JOUR DE STATUT\n";
echo "=" . str_repeat("=", 40) . "\n\n";

try {
    // 1. Préparer les données de test
    echo "📋 1. PRÉPARATION DES DONNÉES\n";
    echo str_repeat("-", 30) . "\n";
    
    $card = ConsularCard::find(3);
    $user = User::find(1);
    
    if (!$card || !$user) {
        echo "❌ Données de test manquantes\n";
        exit(1);
    }
    
    // Simuler l'authentification
    Auth::login($user);
    
    echo "✅ Carte: ID {$card->id}, Statut: {$card->status}\n";
    echo "✅ Utilisateur: {$user->name}\n";
    echo "✅ Authentification simulée\n";
    
    // 2. Test de mise à jour simple
    echo "\n🔄 2. TEST DE MISE À JOUR SIMPLE\n";
    echo str_repeat("-", 35) . "\n";
    
    $originalStatus = $card->status;
    $newStatus = ($originalStatus === 'delivered') ? 'approved' : 'validated';
    
    echo "Changement testé: $originalStatus → $newStatus\n";
    
    try {
        // Simuler les données de la requête
        $requestData = [
            'status' => $newStatus,
            'notes' => 'Test de mise à jour automatique'
        ];
        
        // Créer une instance du contrôleur
        $controller = new \App\Http\Controllers\ConsularCardController();
        
        // Créer une requête simulée
        $request = new \Illuminate\Http\Request();
        $request->merge($requestData);
        $request->headers->set('Accept', 'application/json');
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        
        echo "Données requête: " . json_encode($requestData) . "\n";
        
        // Appeler la méthode update
        $response = $controller->update($request, $card);
        
        if ($response instanceof \Illuminate\Http\JsonResponse) {
            $responseData = $response->getData(true);
            echo "✅ Réponse JSON reçue\n";
            echo "Success: " . ($responseData['success'] ? 'true' : 'false') . "\n";
            echo "Message: " . ($responseData['message'] ?? 'N/A') . "\n";
            
            if (isset($responseData['card'])) {
                echo "Nouveau statut: " . $responseData['card']['status'] . "\n";
            }
        } else {
            echo "❌ Réponse non-JSON reçue\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Erreur lors de la mise à jour: " . $e->getMessage() . "\n";
        echo "Trace: " . $e->getTraceAsString() . "\n";
    }
    
    // 3. Test avec validation des données
    echo "\n📝 3. TEST AVEC VALIDATION\n";
    echo str_repeat("-", 25) . "\n";
    
    try {
        // Tester différents statuts
        $statusTests = [
            'draft' => 'submitted',
            'submitted' => 'validated',
            'validated' => 'approved',
            'approved' => 'printed',
            'printed' => 'delivered'
        ];
        
        foreach ($statusTests as $from => $to) {
            echo "Test $from → $to: ";
            
            // Simuler la validation
            $testData = ['status' => $to];
            
            // Vérifier si le statut est valide
            $validStatuses = ['draft', 'pending', 'submitted', 'validated', 'approved', 'rejected', 'printed', 'delivered', 'expired', 'cancelled', 'renewed'];
            
            if (in_array($to, $validStatuses)) {
                echo "✅ Statut valide\n";
            } else {
                echo "❌ Statut invalide\n";
            }
        }
        
    } catch (Exception $e) {
        echo "❌ Erreur validation: " . $e->getMessage() . "\n";
    }
    
    // 4. Test des notifications
    echo "\n📢 4. TEST DES NOTIFICATIONS\n";
    echo str_repeat("-", 30) . "\n";
    
    try {
        // Vérifier si les services de notification sont disponibles
        $whatsappService = app()->make(\App\Services\WhatsAppService::class);
        $notificationService = app()->make(\App\Services\ConsularCardNotificationService::class);
        
        echo "✅ WhatsAppService disponible\n";
        echo "✅ ConsularCardNotificationService disponible\n";
        
        // Tester une notification simple
        $notificationService->notifyStatusChanged($card, $originalStatus, $newStatus);
        echo "✅ Notification de test envoyée\n";
        
    } catch (Exception $e) {
        echo "⚠️ Erreur notifications: " . $e->getMessage() . "\n";
    }
    
    // 5. Test JavaScript côté client
    echo "\n🌐 5. GÉNÉRATION DE TEST JAVASCRIPT\n";
    echo str_repeat("-", 35) . "\n";
    
    $jsTest = "
// Test JavaScript pour la console du navigateur
console.log('🧪 Test de mise à jour de statut');

// Données de test
const testData = {
    status: '$newStatus',
    notes: 'Test depuis la console',
    _token: document.querySelector('meta[name=\"csrf-token\"]')?.getAttribute('content')
};

console.log('Données à envoyer:', testData);

// Test de la requête AJAX
fetch('/consular-cards/{$card->id}', {
    method: 'PUT',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': testData._token
    },
    body: JSON.stringify(testData)
})
.then(response => {
    console.log('Status:', response.status);
    return response.json();
})
.then(data => {
    console.log('✅ Réponse:', data);
    if (data.success) {
        console.log('✅ Mise à jour réussie!');
    } else {
        console.log('❌ Erreur:', data.message);
    }
})
.catch(error => {
    console.log('❌ Erreur réseau:', error);
});
";
    
    echo "✅ Code JavaScript généré pour test navigateur\n";
    echo "Copiez ce code dans la console du navigateur (F12):\n\n";
    echo $jsTest . "\n";
    
    // 6. Recommandations finales
    echo "\n💡 6. RECOMMANDATIONS POUR DÉBOGUER\n";
    echo str_repeat("-", 35) . "\n";
    
    echo "1. Ouvrez la page: http://127.0.0.1:8000/consular-cards/{$card->id}\n";
    echo "2. Ouvrez la console du navigateur (F12)\n";
    echo "3. Collez le code JavaScript ci-dessus\n";
    echo "4. Observez les erreurs dans la console\n";
    echo "5. Vérifiez l'onglet Network pour voir la requête\n";
    echo "6. Surveillez les logs Laravel: tail -f storage/logs/laravel.log\n\n";
    
    echo "🔍 POINTS À VÉRIFIER:\n";
    echo "• Token CSRF présent et valide\n";
    echo "• Headers de requête corrects\n";
    echo "• Données JSON bien formatées\n";
    echo "• Réponse du serveur\n";
    echo "• Erreurs JavaScript dans la console\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR GÉNÉRALE: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
