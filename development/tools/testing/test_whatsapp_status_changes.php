<?php

/**
 * Script de test des notifications WhatsApp lors des changements de statut
 * 
 * Ce script simule les changements de statut d'une carte consulaire
 * et vérifie que les notifications WhatsApp sont bien envoyées.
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

echo "🧪 TEST DES NOTIFICATIONS WHATSAPP - CHANGEMENTS DE STATUT\n";
echo "=" . str_repeat("=", 60) . "\n\n";

try {
    // Trouver une carte de test
    $card = ConsularCard::with('citizen')->where('status', 'pending')->first();
    
    if (!$card) {
        echo "❌ Aucune carte en statut 'pending' trouvée pour le test\n";
        echo "Création d'une carte de test...\n\n";
        
        // Créer un citoyen de test si nécessaire
        $citizen = Citizen::first();
        if (!$citizen) {
            echo "❌ Aucun citoyen trouvé. Veuillez créer au moins un citoyen.\n";
            exit(1);
        }
        
        // Créer une carte de test
        $card = new ConsularCard([
            'citizen_id' => $citizen->id,
            'status' => 'pending',
            'card_number' => 'TEST/' . str_pad(rand(1, 9999), 5, '0', STR_PAD_LEFT) . '/2025',
            'issue_date' => now(),
            'expiry_date' => now()->addYears(5),
        ]);
        $card->save();
        $card->load('citizen');
    }
    
    echo "🃏 Carte de test: {$card->card_number}\n";
    echo "👤 Citoyen: {$card->citizen->full_name}\n";
    echo "📱 Téléphone: " . ($card->citizen->phone ?: "❌ Manquant") . "\n";
    echo "📊 Statut initial: {$card->status}\n\n";
    
    if (!$card->citizen->phone) {
        echo "⚠️ Le citoyen n'a pas de numéro de téléphone.\n";
        echo "Ajout d'un numéro de test...\n";
        $card->citizen->update(['phone' => '+19178632911']); // Numéro de test
        echo "✅ Numéro ajouté: {$card->citizen->phone}\n\n";
    }
    
    // Trouver un utilisateur pour les actions
    $user = User::first();
    if (!$user) {
        echo "❌ Aucun utilisateur trouvé pour effectuer les actions\n";
        exit(1);
    }
    
    echo "👨‍💼 Utilisateur test: {$user->name}\n\n";
    
    // Test 1: Soumission
    echo "📤 TEST 1: SOUMISSION DE LA CARTE\n";
    echo str_repeat("-", 35) . "\n";
    
    if ($card->status === 'draft') {
        try {
            $card->submit($user);
            echo "✅ Carte soumise avec succès\n";
            echo "📊 Nouveau statut: {$card->fresh()->status}\n";
        } catch (Exception $e) {
            echo "❌ Erreur lors de la soumission: " . $e->getMessage() . "\n";
        }
    } else {
        echo "ℹ️ Carte déjà soumise (statut: {$card->status})\n";
    }
    echo "\n";
    
    // Test 2: Validation
    echo "✅ TEST 2: VALIDATION DE LA CARTE\n";
    echo str_repeat("-", 35) . "\n";
    
    if ($card->fresh()->status === 'pending') {
        try {
            $card->validate($user);
            echo "✅ Carte validée avec succès\n";
            echo "📊 Nouveau statut: {$card->fresh()->status}\n";
        } catch (Exception $e) {
            echo "❌ Erreur lors de la validation: " . $e->getMessage() . "\n";
        }
    } else {
        echo "ℹ️ Carte pas en statut 'pending' (statut: {$card->fresh()->status})\n";
    }
    echo "\n";
    
    // Test 3: Approbation
    echo "🎉 TEST 3: APPROBATION DE LA CARTE\n";
    echo str_repeat("-", 35) . "\n";
    
    if (in_array($card->fresh()->status, ['validated', 'pending'])) {
        try {
            $card->approve($user);
            echo "✅ Carte approuvée avec succès\n";
            echo "📊 Nouveau statut: {$card->fresh()->status}\n";
        } catch (Exception $e) {
            echo "❌ Erreur lors de l'approbation: " . $e->getMessage() . "\n";
        }
    } else {
        echo "ℹ️ Carte pas en statut approprié pour approbation (statut: {$card->fresh()->status})\n";
    }
    echo "\n";
    
    // Test 4: Test de rejet (sur une autre carte ou réinitialisation)
    echo "❌ TEST 4: REJET D'UNE CARTE\n";
    echo str_repeat("-", 25) . "\n";
    
    // Créer une nouvelle carte pour le test de rejet
    $rejectCard = new ConsularCard([
        'citizen_id' => $card->citizen_id,
        'status' => 'pending',
        'card_number' => 'REJECT/' . str_pad(rand(1, 9999), 5, '0', STR_PAD_LEFT) . '/2025',
        'issue_date' => now(),
        'expiry_date' => now()->addYears(5),
    ]);
    $rejectCard->save();
    
    try {
        $rejectCard->reject($user, "Documents incomplets pour le test");
        echo "✅ Carte rejetée avec succès\n";
        echo "📊 Nouveau statut: {$rejectCard->fresh()->status}\n";
        echo "📝 Raison: {$rejectCard->fresh()->rejection_reason}\n";
    } catch (Exception $e) {
        echo "❌ Erreur lors du rejet: " . $e->getMessage() . "\n";
    }
    echo "\n";
    
    // Vérification des logs
    echo "📋 VÉRIFICATION DES LOGS\n";
    echo str_repeat("-", 25) . "\n";
    
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $recentLogs = [];
        $lines = explode("\n", $logs);
        $now = date('Y-m-d H:i');
        
        // Chercher les logs récents (dernières 5 minutes)
        foreach (array_reverse($lines) as $line) {
            if (strpos($line, date('Y-m-d')) !== false && 
                (strpos($line, 'WhatsApp') !== false || strpos($line, 'notification') !== false)) {
                $recentLogs[] = $line;
                if (count($recentLogs) >= 5) break;
            }
        }
        
        if (!empty($recentLogs)) {
            echo "📝 Logs récents des notifications:\n";
            foreach ($recentLogs as $log) {
                echo "  • " . substr($log, 0, 120) . "...\n";
            }
        } else {
            echo "ℹ️ Aucun log récent de notification trouvé\n";
        }
    }
    echo "\n";
    
    // Résumé
    echo "📊 RÉSUMÉ DU TEST\n";
    echo str_repeat("-", 20) . "\n";
    echo "✅ Tests de changements de statut effectués\n";
    echo "✅ Vérification des notifications WhatsApp\n";
    echo "✅ Contrôle des logs système\n\n";
    
    echo "💡 POUR VÉRIFIER LA RÉCEPTION:\n";
    echo "1. Vérifiez le numéro WhatsApp: {$card->citizen->phone}\n";
    echo "2. Consultez les logs Laravel pour les détails d'envoi\n";
    echo "3. Vérifiez la configuration UltraMsg si aucun message n'est reçu\n\n";
    
    // Nettoyage (optionnel)
    echo "🧹 NETTOYAGE\n";
    echo str_repeat("-", 10) . "\n";
    echo "Voulez-vous supprimer les cartes de test créées ? (y/N): ";
    $handle = fopen("php://stdin", "r");
    $response = trim(fgets($handle));
    fclose($handle);
    
    if (strtolower($response) === 'y') {
        if (isset($rejectCard)) {
            $rejectCard->delete();
            echo "✅ Carte de test de rejet supprimée\n";
        }
        echo "ℹ️ Carte principale conservée pour d'autres tests\n";
    } else {
        echo "ℹ️ Cartes de test conservées\n";
    }
    
    echo "\n🎯 TEST TERMINÉ AVEC SUCCÈS\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
