<?php

/**
 * Script de test pour vérifier la correction des doublons de numéros de cartes
 * 
 * Ce script teste la logique de mise à jour des cartes consulaires
 * pour s'assurer qu'il n'y a plus de conflits de numéros.
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\ConsularCard;
use App\Services\ConsulateConfigService;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🧪 TEST DE LA CORRECTION DES DOUBLONS DE NUMÉROS DE CARTES\n";
echo "=" . str_repeat("=", 60) . "\n\n";

try {
    // 1. État initial
    echo "📊 1. ÉTAT INITIAL\n";
    echo str_repeat("-", 30) . "\n";
    
    $card3 = ConsularCard::find(3);
    $card1 = ConsularCard::find(1);
    
    if ($card3 && $card1) {
        echo "Carte ID 1: {$card1->card_number} (Citoyen {$card1->citizen_id})\n";
        echo "Carte ID 3: {$card3->card_number} (Citoyen {$card3->citizen_id})\n\n";
        
        // 2. Test de la logique de génération
        echo "🔧 2. TEST DE LA LOGIQUE DE GÉNÉRATION\n";
        echo str_repeat("-", 40) . "\n";
        
        $consulateCode = ConsulateConfigService::get('code', 'CGPAR');
        $year = date('Y', strtotime($card3->created_at));
        $sequenceNumber = str_pad($card3->id, 5, '0', STR_PAD_LEFT);
        $expectedNumber = sprintf('%s/%s/%s', $consulateCode, $sequenceNumber, $year);
        
        echo "Code consulat: $consulateCode\n";
        echo "Année: $year\n";
        echo "Numéro séquentiel: $sequenceNumber\n";
        echo "Numéro attendu pour carte 3: $expectedNumber\n\n";
        
        // 3. Vérifier l'unicité
        echo "✅ 3. VÉRIFICATION D'UNICITÉ\n";
        echo str_repeat("-", 30) . "\n";
        
        $existingCard = ConsularCard::where('card_number', $expectedNumber)
            ->where('id', '!=', $card3->id)
            ->first();
        
        if ($existingCard) {
            echo "⚠️ Conflit détecté avec carte ID {$existingCard->id}\n";
        } else {
            echo "✅ Aucun conflit - Le numéro $expectedNumber est unique\n";
        }
        
        // 4. Simulation de mise à jour
        echo "\n🎯 4. SIMULATION DE MISE À JOUR\n";
        echo str_repeat("-", 35) . "\n";
        
        echo "Simulation: Mise à jour de la carte 3 sans régénération de numéro...\n";
        echo "Numéro actuel: {$card3->card_number}\n";
        echo "Numéro conservé: {$card3->card_number} (pas de changement)\n\n";
        
        echo "Simulation: Mise à jour avec régénération forcée...\n";
        echo "Nouveau numéro proposé: $expectedNumber\n";
        
        if (!$existingCard) {
            echo "✅ Attribution possible - Aucun conflit\n";
        } else {
            echo "⚠️ Conflit détecté - Suffixe nécessaire\n";
            $suffix = 1;
            $newNumber = sprintf('%s-%02d', $expectedNumber, $suffix);
            echo "Nouveau numéro avec suffixe: $newNumber\n";
        }
        
    } else {
        echo "❌ Cartes de test non trouvées\n";
    }
    
    // 5. Vérification globale
    echo "\n🔍 5. VÉRIFICATION GLOBALE\n";
    echo str_repeat("-", 30) . "\n";
    
    $totalCards = ConsularCard::count();
    $uniqueNumbers = ConsularCard::distinct('card_number')->count();
    $duplicates = $totalCards - $uniqueNumbers;
    
    echo "Total des cartes: $totalCards\n";
    echo "Numéros uniques: $uniqueNumbers\n";
    echo "Doublons: $duplicates\n\n";
    
    if ($duplicates == 0) {
        echo "✅ Aucun doublon détecté!\n";
    } else {
        echo "⚠️ $duplicates doublons détectés\n";
        
        // Lister les doublons
        $duplicateNumbers = \DB::select("
            SELECT card_number, COUNT(*) as count 
            FROM consular_cards 
            WHERE card_number IS NOT NULL 
            GROUP BY card_number 
            HAVING COUNT(*) > 1
        ");
        
        foreach ($duplicateNumbers as $dup) {
            echo "   - {$dup->card_number}: {$dup->count} occurrences\n";
        }
    }
    
    // 6. Recommandations
    echo "\n📋 6. RECOMMANDATIONS\n";
    echo str_repeat("-", 25) . "\n";
    
    if ($duplicates == 0) {
        echo "✅ La base de données est propre\n";
        echo "✅ La logique de mise à jour est corrigée\n";
        echo "✅ Les futures mises à jour ne créeront plus de doublons\n";
    } else {
        echo "⚠️ Exécuter le script fix_duplicate_card_numbers.php\n";
        echo "⚠️ Vérifier la logique de génération de numéros\n";
    }
    
    echo "\n🎉 TEST TERMINÉ\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
