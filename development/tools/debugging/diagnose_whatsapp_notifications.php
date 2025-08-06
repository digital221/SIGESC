<?php

/**
 * Script de diagnostic des notifications WhatsApp
 * 
 * Ce script vérifie pourquoi les notifications WhatsApp ne sont pas envoyées
 * après les changements de statut des cartes consulaires.
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\ConsularCard;
use App\Models\Citizen;
use App\Services\WhatsAppService;
use App\Services\ConsularCardNotificationService;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔍 DIAGNOSTIC DES NOTIFICATIONS WHATSAPP SENID\n";
echo "=" . str_repeat("=", 50) . "\n\n";

try {
    // 1. Vérification de la configuration
    echo "⚙️ 1. VÉRIFICATION DE LA CONFIGURATION\n";
    echo str_repeat("-", 40) . "\n";
    
    $instanceId = config('ultramsg.instance_id');
    $token = config('ultramsg.token');
    $enabled = config('ultramsg.notifications.enabled');
    
    echo "Instance ID: " . ($instanceId ? "✅ Configuré" : "❌ Manquant") . "\n";
    echo "Token: " . ($token ? "✅ Configuré" : "❌ Manquant") . "\n";
    echo "Notifications activées: " . ($enabled ? "✅ Oui" : "❌ Non") . "\n\n";
    
    if (!$instanceId || !$token) {
        echo "⚠️ Configuration UltraMsg incomplète!\n";
        echo "Ajoutez dans votre .env:\n";
        echo "ULTRAMSG_INSTANCE_ID=votre_instance_id\n";
        echo "ULTRAMSG_TOKEN=votre_token\n";
        echo "ULTRAMSG_NOTIFICATIONS_ENABLED=true\n\n";
    }
    
    // 2. Test du service WhatsApp
    echo "📱 2. TEST DU SERVICE WHATSAPP\n";
    echo str_repeat("-", 35) . "\n";
    
    $whatsappService = app(WhatsAppService::class);
    $isEnabled = $whatsappService->isEnabled();
    
    echo "Service activé: " . ($isEnabled ? "✅ Oui" : "❌ Non") . "\n";
    
    if (!$isEnabled) {
        echo "❌ Le service WhatsApp n'est pas activé!\n";
        echo "Vérifiez la configuration dans config/ultramsg.php\n\n";
    }
    
    // 3. Vérification des templates
    echo "📝 3. VÉRIFICATION DES TEMPLATES\n";
    echo str_repeat("-", 35) . "\n";
    
    $templates = config('ultramsg.templates');
    $requiredTemplates = ['card_approved', 'card_rejected', 'card_delivered', 'card_validated', 'card_submitted'];
    
    foreach ($requiredTemplates as $template) {
        $exists = isset($templates[$template]);
        echo "Template '$template': " . ($exists ? "✅ Présent" : "❌ Manquant") . "\n";
    }
    echo "\n";
    
    // 4. Test avec une carte existante
    echo "🃏 4. TEST AVEC UNE CARTE EXISTANTE\n";
    echo str_repeat("-", 35) . "\n";
    
    $card = ConsularCard::with('citizen')->first();
    if (!$card) {
        echo "❌ Aucune carte trouvée pour le test\n\n";
    } else {
        echo "Carte trouvée: {$card->card_number}\n";
        echo "Citoyen: {$card->citizen->full_name}\n";
        echo "Téléphone citoyen: " . ($card->citizen->phone ?: "❌ Manquant") . "\n";
        
        if (!$card->citizen->phone) {
            echo "⚠️ Le citoyen n'a pas de numéro de téléphone!\n";
            echo "Ajoutez un numéro de téléphone au citoyen pour recevoir les notifications.\n\n";
        } else {
            echo "✅ Numéro de téléphone présent\n\n";
            
            // Test d'envoi si tout est configuré
            if ($isEnabled && $card->citizen->phone) {
                echo "🧪 5. TEST D'ENVOI DE NOTIFICATION\n";
                echo str_repeat("-", 35) . "\n";
                
                echo "Test d'envoi d'une notification d'approbation...\n";
                try {
                    $result = $whatsappService->notifyCardApproved($card->citizen, $card);
                    echo "Résultat: " . ($result ? "✅ Succès" : "❌ Échec") . "\n";
                } catch (Exception $e) {
                    echo "❌ Erreur: " . $e->getMessage() . "\n";
                }
                echo "\n";
            }
        }
    }
    
    // 5. Vérification du service de notifications
    echo "🔔 6. VÉRIFICATION DU SERVICE DE NOTIFICATIONS\n";
    echo str_repeat("-", 45) . "\n";
    
    try {
        $notificationService = app(ConsularCardNotificationService::class);
        echo "✅ Service de notifications accessible\n";
        
        // Vérifier les méthodes
        $methods = ['sendWhatsAppNotifications'];
        foreach ($methods as $method) {
            $exists = method_exists($notificationService, $method);
            echo "Méthode '$method': " . ($exists ? "✅ Présente" : "❌ Manquante") . "\n";
        }
    } catch (Exception $e) {
        echo "❌ Erreur avec le service: " . $e->getMessage() . "\n";
    }
    echo "\n";
    
    // 6. Vérification des logs récents
    echo "📋 7. VÉRIFICATION DES LOGS RÉCENTS\n";
    echo str_repeat("-", 35) . "\n";
    
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $whatsappLogs = substr_count($logs, 'WhatsApp');
        $notificationLogs = substr_count($logs, 'notification');
        
        echo "Mentions 'WhatsApp' dans les logs: $whatsappLogs\n";
        echo "Mentions 'notification' dans les logs: $notificationLogs\n";
        
        // Chercher les erreurs récentes
        $recentErrors = [];
        $lines = explode("\n", $logs);
        $today = date('Y-m-d');
        
        foreach (array_reverse($lines) as $line) {
            if (strpos($line, $today) !== false && 
                (strpos($line, 'WhatsApp') !== false || strpos($line, 'notification') !== false) &&
                (strpos($line, 'ERROR') !== false || strpos($line, 'Failed') !== false)) {
                $recentErrors[] = $line;
                if (count($recentErrors) >= 3) break;
            }
        }
        
        if (!empty($recentErrors)) {
            echo "\n🚨 Erreurs récentes:\n";
            foreach ($recentErrors as $error) {
                echo "  - " . substr($error, 0, 100) . "...\n";
            }
        }
    } else {
        echo "❌ Fichier de log non trouvé\n";
    }
    echo "\n";
    
    // 7. Recommandations
    echo "💡 8. RECOMMANDATIONS\n";
    echo str_repeat("-", 25) . "\n";
    
    $issues = [];
    
    if (!$instanceId || !$token) {
        $issues[] = "Configurer les identifiants UltraMsg dans .env";
    }
    
    if (!$enabled) {
        $issues[] = "Activer les notifications: ULTRAMSG_NOTIFICATIONS_ENABLED=true";
    }
    
    if ($card && !$card->citizen->phone) {
        $issues[] = "Ajouter des numéros de téléphone aux citoyens";
    }
    
    if (!isset($templates['card_rejected'])) {
        $issues[] = "Vérifier les templates de messages dans config/ultramsg.php";
    }
    
    if (empty($issues)) {
        echo "✅ Aucun problème détecté!\n";
        echo "Les notifications WhatsApp devraient fonctionner.\n";
        echo "\nPour tester:\n";
        echo "1. Changez le statut d'une carte dans l'interface\n";
        echo "2. Vérifiez les logs Laravel\n";
        echo "3. Vérifiez la réception du message WhatsApp\n";
    } else {
        echo "⚠️ Problèmes à corriger:\n";
        foreach ($issues as $i => $issue) {
            echo ($i + 1) . ". $issue\n";
        }
    }
    
    echo "\n🎯 DIAGNOSTIC TERMINÉ\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
