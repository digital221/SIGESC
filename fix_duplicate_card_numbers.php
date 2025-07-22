<?php

/**
 * Script pour corriger les doublons de numéros de cartes consulaires
 * 
 * Ce script identifie et corrige les numéros de cartes en double
 * en assignant des suffixes uniques aux cartes dupliquées.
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

echo "🔧 CORRECTION DES DOUBLONS DE NUMÉROS DE CARTES CONSULAIRES\n";
echo "=" . str_repeat("=", 60) . "\n\n";

try {
    // 1. Identifier les doublons
    echo "🔍 1. IDENTIFICATION DES DOUBLONS\n";
    echo str_repeat("-", 40) . "\n";
    
    $duplicates = \DB::select("
        SELECT card_number, COUNT(*) as count 
        FROM consular_cards 
        WHERE card_number IS NOT NULL 
        AND deleted_at IS NULL
        GROUP BY card_number 
        HAVING COUNT(*) > 1
        ORDER BY count DESC
    ");
    
    echo "Doublons trouvés: " . count($duplicates) . "\n\n";
    
    if (empty($duplicates)) {
        echo "✅ Aucun doublon trouvé! La base de données est propre.\n";
        exit(0);
    }
    
    foreach ($duplicates as $duplicate) {
        echo "- {$duplicate->card_number}: {$duplicate->count} occurrences\n";
    }
    echo "\n";
    
    // 2. Corriger les doublons
    echo "🛠️ 2. CORRECTION DES DOUBLONS\n";
    echo str_repeat("-", 40) . "\n";
    
    $fixedCount = 0;
    
    foreach ($duplicates as $duplicate) {
        echo "Correction du numéro: {$duplicate->card_number}\n";
        
        // Récupérer toutes les cartes avec ce numéro
        $cards = ConsularCard::where('card_number', $duplicate->card_number)
            ->orderBy('created_at')
            ->get();
        
        // Garder la première carte avec le numéro original
        $firstCard = $cards->first();
        echo "  - Carte #{$firstCard->id} garde le numéro original\n";
        
        // Renommer les autres avec des suffixes
        $suffix = 1;
        foreach ($cards->skip(1) as $card) {
            $newNumber = $duplicate->card_number . '-' . str_pad($suffix, 2, '0', STR_PAD_LEFT);
            
            // Vérifier que le nouveau numéro n'existe pas déjà
            while (ConsularCard::where('card_number', $newNumber)->exists()) {
                $suffix++;
                $newNumber = $duplicate->card_number . '-' . str_pad($suffix, 2, '0', STR_PAD_LEFT);
            }
            
            $card->update(['card_number' => $newNumber]);
            
            // Mettre à jour le numéro d'enregistrement du citoyen si nécessaire
            if ($card->citizen && $card->citizen->registration_number === $duplicate->card_number) {
                $card->citizen->update(['registration_number' => $newNumber]);
            }
            
            echo "  - Carte #{$card->id} renommée en: {$newNumber}\n";
            $fixedCount++;
            $suffix++;
        }
        echo "\n";
    }
    
    // 3. Vérification finale
    echo "✅ 3. VÉRIFICATION FINALE\n";
    echo str_repeat("-", 40) . "\n";
    
    $remainingDuplicates = \DB::select("
        SELECT card_number, COUNT(*) as count 
        FROM consular_cards 
        WHERE card_number IS NOT NULL 
        AND deleted_at IS NULL
        GROUP BY card_number 
        HAVING COUNT(*) > 1
    ");
    
    if (empty($remainingDuplicates)) {
        echo "✅ Tous les doublons ont été corrigés!\n";
        echo "📊 Statistiques:\n";
        echo "   - Doublons initiaux: " . count($duplicates) . "\n";
        echo "   - Cartes renommées: $fixedCount\n";
        echo "   - Doublons restants: 0\n\n";
    } else {
        echo "⚠️ Il reste " . count($remainingDuplicates) . " doublons:\n";
        foreach ($remainingDuplicates as $remaining) {
            echo "   - {$remaining->card_number}: {$remaining->count} occurrences\n";
        }
    }
    
    // 4. Recommandations
    echo "📋 4. RECOMMANDATIONS\n";
    echo str_repeat("-", 40) . "\n";
    echo "1. Vérifiez que l'application fonctionne correctement\n";
    echo "2. Testez la création/modification de cartes\n";
    echo "3. Surveillez les logs pour d'éventuelles erreurs\n";
    echo "4. Considérez ajouter une contrainte unique en base si pas déjà fait\n\n";
    
    // 5. Script SQL pour ajouter la contrainte unique si nécessaire
    echo "🔒 5. SCRIPT SQL POUR CONTRAINTE UNIQUE\n";
    echo str_repeat("-", 40) . "\n";
    echo "Si la contrainte unique n'existe pas encore, exécutez:\n\n";
    echo "ALTER TABLE consular_cards ADD CONSTRAINT consular_cards_card_number_unique UNIQUE (card_number);\n\n";
    
    echo "🎉 CORRECTION TERMINÉE AVEC SUCCÈS!\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}
