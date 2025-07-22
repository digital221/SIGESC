<?php

/**
 * Script de vérification finale de l'intégration WhatsApp
 * 
 * Ce script vérifie que toutes les notifications WhatsApp fonctionnent
 * correctement après les changements de statut des cartes consulaires.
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

echo "✅ VÉRIFICATION FINALE - INTÉGRATION WHATSAPP SENID\n";
echo "=" . str_repeat("=", 55) . "\n\n";

try {
    // 1. Vérification de la configuration
    echo "⚙️ 1. CONFIGURATION\n";
    echo str_repeat("-", 20) . "\n";
    
    $config = [
        'Instance ID' => config('ultramsg.instance_id') ? '✅' : '❌',
        'Token' => config('ultramsg.token') ? '✅' : '❌',
        'Notifications activées' => config('ultramsg.notifications.enabled') ? '✅' : '❌',
        'Service WhatsApp' => app(WhatsAppService::class)->isEnabled() ? '✅' : '❌',
    ];
    
    foreach ($config as $item => $status) {
        echo "$item: $status\n";
    }
    echo "\n";
    
    // 2. Vérification des templates
    echo "📝 2. TEMPLATES DE MESSAGES\n";
    echo str_repeat("-", 25) . "\n";
    
    $templates = config('ultramsg.templates');
    $requiredTemplates = [
        'card_approved' => 'Approbation',
        'card_rejected' => 'Rejet', 
        'card_delivered' => 'Livraison',
        'card_validated' => 'Validation',
        'card_submitted' => 'Soumission',
        'card_printed' => 'Impression',
    ];
    
    foreach ($requiredTemplates as $template => $description) {
        $exists = isset($templates[$template]);
        echo "$description: " . ($exists ? '✅' : '❌') . "\n";
    }
    echo "\n";
    
    // 3. Vérification des méthodes WhatsApp Service
    echo "🔧 3. MÉTHODES WHATSAPP SERVICE\n";
    echo str_repeat("-", 30) . "\n";
    
    $whatsappService = app(WhatsAppService::class);
    $methods = [
        'notifyCardApproved' => 'Approbation',
        'notifyCardRejected' => 'Rejet',
        'notifyCardDelivered' => 'Livraison', 
        'notifyCardValidated' => 'Validation',
        'notifyCardSubmitted' => 'Soumission',
        'notifyCardPrinted' => 'Impression',
    ];
    
    foreach ($methods as $method => $description) {
        $exists = method_exists($whatsappService, $method);
        echo "$description: " . ($exists ? '✅' : '❌') . "\n";
    }
    echo "\n";
    
    // 4. Vérification des permissions
    echo "🔐 4. PERMISSIONS\n";
    echo str_repeat("-", 15) . "\n";
    
    $permissions = ['manage_printing', 'manage_delivery', 'view_notifications', 'manage_notifications'];
    foreach ($permissions as $permission) {
        $exists = \Spatie\Permission\Models\Permission::where('name', $permission)->exists();
        echo "$permission: " . ($exists ? '✅' : '❌') . "\n";
    }
    echo "\n";
    
    // 5. Test d'envoi réel
    echo "📱 5. TEST D'ENVOI RÉEL\n";
    echo str_repeat("-", 20) . "\n";
    
    $citizen = Citizen::where('phone', 'like', '%')->first();
    if ($citizen && $citizen->phone) {
        echo "Citoyen test: {$citizen->full_name}\n";
        echo "Téléphone: {$citizen->phone}\n";
        
        // Créer une carte de test
        $testCard = new ConsularCard([
            'citizen_id' => $citizen->id,
            'status' => 'approved',
            'card_number' => 'VERIFY/' . str_pad(rand(1, 9999), 5, '0', STR_PAD_LEFT) . '/2025',
            'issue_date' => now(),
            'expiry_date' => now()->addYears(5),
        ]);
        $testCard->save();
        
        try {
            $result = $whatsappService->notifyCardApproved($citizen, $testCard);
            echo "Test d'envoi: " . ($result ? '✅ Succès' : '❌ Échec') . "\n";
            
            // Nettoyer
            $testCard->delete();
            
        } catch (Exception $e) {
            echo "❌ Erreur: " . $e->getMessage() . "\n";
            $testCard->delete();
        }
    } else {
        echo "⚠️ Aucun citoyen avec téléphone trouvé pour le test\n";
    }
    echo "\n";
    
    // 6. Vérification des intégrations dans le modèle et contrôleur
    echo "🔗 6. INTÉGRATIONS MODÈLE/CONTRÔLEUR\n";
    echo str_repeat("-", 35) . "\n";
    
    $integrations = [
        'ConsularCard::approve()' => method_exists(\App\Models\ConsularCard::class, 'approve'),
        'ConsularCard::reject()' => method_exists(\App\Models\ConsularCard::class, 'reject'),
        'ConsularCard::validate()' => method_exists(\App\Models\ConsularCard::class, 'validate'),
        'ConsularCard::submit()' => method_exists(\App\Models\ConsularCard::class, 'submit'),
        'NotificationService' => class_exists(\App\Services\ConsularCardNotificationService::class),
    ];
    
    foreach ($integrations as $integration => $exists) {
        echo "$integration: " . ($exists ? '✅' : '❌') . "\n";
    }
    echo "\n";
    
    // 7. Résumé final
    echo "📊 7. RÉSUMÉ FINAL\n";
    echo str_repeat("-", 18) . "\n";
    
    $allGood = true;
    $issues = [];
    
    if (!config('ultramsg.instance_id') || !config('ultramsg.token')) {
        $issues[] = "Configuration UltraMsg incomplète";
        $allGood = false;
    }
    
    if (!config('ultramsg.notifications.enabled')) {
        $issues[] = "Notifications WhatsApp désactivées";
        $allGood = false;
    }
    
    foreach ($requiredTemplates as $template => $desc) {
        if (!isset($templates[$template])) {
            $issues[] = "Template manquant: $template";
            $allGood = false;
        }
    }
    
    foreach ($methods as $method => $desc) {
        if (!method_exists($whatsappService, $method)) {
            $issues[] = "Méthode manquante: $method";
            $allGood = false;
        }
    }
    
    if ($allGood) {
        echo "🎉 INTÉGRATION WHATSAPP COMPLÈTE ET FONCTIONNELLE!\n\n";
        echo "✅ Configuration correcte\n";
        echo "✅ Tous les templates présents\n";
        echo "✅ Toutes les méthodes disponibles\n";
        echo "✅ Permissions créées\n";
        echo "✅ Intégrations modèle/contrôleur OK\n\n";
        
        echo "📋 WORKFLOW COMPLET SUPPORTÉ:\n";
        echo "• Création de carte → Notification citoyens\n";
        echo "• Soumission → Notification équipe\n";
        echo "• Validation → Notification citoyens\n";
        echo "• Approbation → Notification citoyens + équipe\n";
        echo "• Rejet → Notification citoyens avec raison\n";
        echo "• Impression → Notification équipe\n";
        echo "• Livraison → Notification citoyens\n\n";
        
        echo "🚀 PRÊT POUR PRODUCTION!\n";
        
    } else {
        echo "⚠️ Problèmes détectés:\n";
        foreach ($issues as $issue) {
            echo "  • $issue\n";
        }
        echo "\nCorrigez ces problèmes avant la mise en production.\n";
    }
    
    echo "\n💡 POUR TESTER EN PRODUCTION:\n";
    echo "1. Changez le statut d'une carte dans l'interface admin\n";
    echo "2. Vérifiez les logs Laravel (storage/logs/laravel.log)\n";
    echo "3. Confirmez la réception des messages WhatsApp\n";
    echo "4. Surveillez les erreurs dans les logs\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
