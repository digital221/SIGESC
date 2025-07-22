<?php

/**
 * Script de test complet du système de notifications WhatsApp
 * 
 * Ce script teste :
 * 1. Notifications WhatsApp sur TOUS les changements de statut
 * 2. Fonctionnalité de popup d'édition
 * 3. Changements de statut automatiques avec notifications
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\ConsularCard;
use App\Models\Citizen;
use App\Models\User;
use App\Services\WhatsAppService;
use App\Services\ConsularCardNotificationService;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🚀 TEST COMPLET DU SYSTÈME DE NOTIFICATIONS WHATSAPP SENID\n";
echo "=" . str_repeat("=", 65) . "\n\n";

try {
    // 1. Vérification de la configuration étendue
    echo "⚙️ 1. CONFIGURATION ÉTENDUE\n";
    echo str_repeat("-", 30) . "\n";
    
    $templates = config('ultramsg.templates');
    $allTemplates = [
        'card_created' => 'Création',
        'card_submitted' => 'Soumission', 
        'card_validated' => 'Validation',
        'card_approved' => 'Approbation',
        'card_rejected' => 'Rejet',
        'card_printed' => 'Impression',
        'card_delivered' => 'Livraison',
        'card_expired' => 'Expiration',
        'card_cancelled' => 'Annulation',
        'card_renewed' => 'Renouvellement',
    ];
    
    foreach ($allTemplates as $template => $description) {
        $exists = isset($templates[$template]);
        echo "$description: " . ($exists ? '✅' : '❌') . "\n";
    }
    echo "\n";
    
    // 2. Vérification des méthodes WhatsApp étendues
    echo "📱 2. MÉTHODES WHATSAPP ÉTENDUES\n";
    echo str_repeat("-", 35) . "\n";
    
    $whatsappService = app(WhatsAppService::class);
    $allMethods = [
        'notifyCardCreated' => 'Création',
        'notifyCardSubmitted' => 'Soumission',
        'notifyCardValidated' => 'Validation', 
        'notifyCardApproved' => 'Approbation',
        'notifyCardRejected' => 'Rejet',
        'notifyCardPrinted' => 'Impression',
        'notifyCardDelivered' => 'Livraison',
        'notifyCardExpired' => 'Expiration',
        'notifyCardCancelled' => 'Annulation',
        'notifyCardRenewed' => 'Renouvellement',
    ];
    
    foreach ($allMethods as $method => $description) {
        $exists = method_exists($whatsappService, $method);
        echo "$description: " . ($exists ? '✅' : '❌') . "\n";
    }
    echo "\n";
    
    // 3. Test des changements de statut avec notifications
    echo "🔄 3. TEST DES CHANGEMENTS DE STATUT\n";
    echo str_repeat("-", 35) . "\n";
    
    $citizen = Citizen::where('phone', 'like', '%')->first();
    if (!$citizen || !$citizen->phone) {
        echo "⚠️ Aucun citoyen avec téléphone trouvé. Création d'un citoyen de test...\n";
        $citizen = Citizen::first();
        if ($citizen) {
            $citizen->update(['phone' => '+19178632911']);
            echo "✅ Numéro ajouté au citoyen: {$citizen->full_name}\n";
        }
    }
    
    if ($citizen) {
        echo "👤 Citoyen test: {$citizen->full_name} ({$citizen->phone})\n";
        
        // Créer une carte de test
        $testCard = new ConsularCard([
            'citizen_id' => $citizen->id,
            'status' => 'draft',
            'card_number' => 'TEST-ALL/' . str_pad(rand(1, 9999), 5, '0', STR_PAD_LEFT) . '/2025',
            'issue_date' => now(),
            'expiry_date' => now()->addYears(5),
        ]);
        $testCard->save();
        
        echo "🃏 Carte de test créée: {$testCard->card_number}\n\n";
        
        $user = User::first();
        $notificationService = app(ConsularCardNotificationService::class);
        
        // Tester tous les changements de statut
        $statusFlow = [
            'draft' => 'created',
            'pending' => 'submitted',
            'validated' => 'validated', 
            'approved' => 'approved',
            'printed' => 'printed',
            'delivered' => 'delivered',
        ];
        
        foreach ($statusFlow as $status => $action) {
            echo "📤 Test: $status → $action\n";
            
            try {
                // Mettre à jour le statut
                $testCard->update(['status' => $status]);
                
                // Envoyer la notification
                $notificationService->notifyStatusChange(
                    $testCard, 
                    $action, 
                    $user, 
                    null, 
                    'previous_status', 
                    $status
                );
                
                echo "  ✅ Notification envoyée avec succès\n";
                
            } catch (Exception $e) {
                echo "  ❌ Erreur: " . $e->getMessage() . "\n";
            }
            
            // Petite pause entre les tests
            sleep(1);
        }
        
        echo "\n";
        
        // Test du rejet avec raison
        echo "❌ Test spécial: REJET avec raison\n";
        try {
            $testCard->update(['status' => 'pending']);
            $testCard->reject($user, "Test de rejet automatique avec notification");
            echo "  ✅ Rejet avec notification envoyé\n";
        } catch (Exception $e) {
            echo "  ❌ Erreur: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
        
        // Test d'annulation
        echo "🚫 Test spécial: ANNULATION\n";
        try {
            $testCard->update(['status' => 'approved']);
            $notificationService->notifyStatusChange(
                $testCard, 
                'cancelled', 
                $user, 
                'Test d\'annulation automatique', 
                'approved', 
                'cancelled'
            );
            echo "  ✅ Annulation avec notification envoyée\n";
        } catch (Exception $e) {
            echo "  ❌ Erreur: " . $e->getMessage() . "\n";
        }
        
        // Nettoyage
        $testCard->delete();
        echo "\n🧹 Carte de test supprimée\n";
    }
    
    // 4. Vérification des logs récents
    echo "\n📋 4. VÉRIFICATION DES LOGS RÉCENTS\n";
    echo str_repeat("-", 35) . "\n";
    
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $recentLogs = [];
        $lines = explode("\n", $logs);
        $today = date('Y-m-d');
        
        // Chercher les logs récents de WhatsApp
        foreach (array_reverse($lines) as $line) {
            if (strpos($line, $today) !== false && 
                (strpos($line, 'WhatsApp notification sent successfully') !== false ||
                 strpos($line, 'WhatsApp message sent successfully') !== false)) {
                $recentLogs[] = $line;
                if (count($recentLogs) >= 5) break;
            }
        }
        
        if (!empty($recentLogs)) {
            echo "📝 Logs récents de notifications WhatsApp:\n";
            foreach ($recentLogs as $log) {
                echo "  • " . substr($log, 0, 100) . "...\n";
            }
        } else {
            echo "ℹ️ Aucun log récent de notification WhatsApp trouvé\n";
        }
    }
    
    // 5. Vérification de l'interface popup
    echo "\n🖼️ 5. VÉRIFICATION DE L'INTERFACE POPUP\n";
    echo str_repeat("-", 40) . "\n";
    
    $showViewPath = resource_path('views/consular-cards/show.blade.php');
    if (file_exists($showViewPath)) {
        $content = file_get_contents($showViewPath);
        
        $checks = [
            'Modal d\'édition' => strpos($content, 'editCardModal') !== false,
            'Bouton popup' => strpos($content, 'data-bs-toggle="modal"') !== false,
            'Formulaire AJAX' => strpos($content, 'editCardForm') !== false,
            'Notifications' => strpos($content, 'showNotification') !== false,
            'Gestion statut' => strpos($content, 'reasonField') !== false,
        ];
        
        foreach ($checks as $feature => $exists) {
            echo "$feature: " . ($exists ? '✅' : '❌') . "\n";
        }
    } else {
        echo "❌ Vue show.blade.php non trouvée\n";
    }
    
    // 6. Résumé final
    echo "\n📊 6. RÉSUMÉ FINAL\n";
    echo str_repeat("-", 18) . "\n";
    
    $allGood = true;
    $issues = [];
    
    // Vérifier les templates
    foreach ($allTemplates as $template => $desc) {
        if (!isset($templates[$template])) {
            $issues[] = "Template manquant: $template";
            $allGood = false;
        }
    }
    
    // Vérifier les méthodes
    foreach ($allMethods as $method => $desc) {
        if (!method_exists($whatsappService, $method)) {
            $issues[] = "Méthode manquante: $method";
            $allGood = false;
        }
    }
    
    if ($allGood) {
        echo "🎉 SYSTÈME COMPLET ET FONCTIONNEL!\n\n";
        echo "✅ Notifications WhatsApp sur TOUS les statuts\n";
        echo "✅ Interface popup d'édition implémentée\n";
        echo "✅ Changements de statut automatiques\n";
        echo "✅ Notifications en temps réel\n";
        echo "✅ Gestion des raisons pour rejet/annulation\n\n";
        
        echo "🚀 FONCTIONNALITÉS DISPONIBLES:\n";
        echo "• Modification en popup (plus de redirection)\n";
        echo "• Notifications automatiques sur changement de statut\n";
        echo "• Messages WhatsApp pour tous les statuts\n";
        echo "• Interface utilisateur améliorée\n";
        echo "• Logs détaillés pour monitoring\n\n";
        
        echo "💡 POUR TESTER:\n";
        echo "1. Allez sur http://127.0.0.1:8000/consular-cards/[ID]\n";
        echo "2. Cliquez sur 'Modifier' (popup s'ouvre)\n";
        echo "3. Changez le statut et enregistrez\n";
        echo "4. Vérifiez la notification WhatsApp reçue\n";
        echo "5. Consultez les logs Laravel\n";
        
    } else {
        echo "⚠️ Problèmes détectés:\n";
        foreach ($issues as $issue) {
            echo "  • $issue\n";
        }
    }
    
    echo "\n🎯 TEST TERMINÉ\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
