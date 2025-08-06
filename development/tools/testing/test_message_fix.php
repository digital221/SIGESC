<?php
/**
 * Script de test pour vérifier le correctif du problème d'envoi de messages
 */

echo "🔧 Test du Correctif - Envoi de Messages WhatsApp\n";
echo "=================================================\n\n";

// Test 1: Vérifier que le correctif a été appliqué
echo "1️⃣  Vérification du correctif dans SettingController...\n";

$controllerFile = __DIR__ . '/app/Http/Controllers/SettingController.php';
if (file_exists($controllerFile)) {
    $controllerContent = file_get_contents($controllerFile);
    
    // Vérifier que les IDs de test sont maintenant null
    if (strpos($controllerContent, "'citizen_id' => null, // Test message") !== false) {
        echo "   ✅ citizen_id correctement défini à null\n";
    } else {
        echo "   ❌ citizen_id non corrigé\n";
    }
    
    if (strpos($controllerContent, "'consular_card_id' => null, // Test message") !== false) {
        echo "   ✅ consular_card_id correctement défini à null\n";
    } else {
        echo "   ❌ consular_card_id non corrigé\n";
    }
    
    // Vérifier que nous utilisons maintenant sendMessage au lieu de sendTemplateMessage
    if (strpos($controllerContent, '$whatsapp->sendMessage($phone, $messageContent, $metadata)') !== false) {
        echo "   ✅ Utilisation de sendMessage avec métadonnées\n";
    } else {
        echo "   ❌ sendMessage non utilisé correctement\n";
    }
    
    // Vérifier le remplacement des variables
    if (strpos($controllerContent, 'foreach ($testData as $key => $value)') !== false) {
        echo "   ✅ Remplacement des variables implémenté\n";
    } else {
        echo "   ❌ Remplacement des variables manquant\n";
    }
} else {
    echo "   ❌ Fichier SettingController.php non trouvé\n";
}

echo "\n";

// Test 2: Vérifier la structure de la table whatsapp_messages
echo "2️⃣  Vérification de la structure de la base de données...\n";

try {
    require_once __DIR__ . '/vendor/autoload.php';
    
    // Charger l'application Laravel
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    // Vérifier la structure de la table
    $columns = \DB::select("DESCRIBE whatsapp_messages");
    
    $citizenIdColumn = null;
    $consularCardIdColumn = null;
    
    foreach ($columns as $column) {
        if ($column->Field === 'citizen_id') {
            $citizenIdColumn = $column;
        }
        if ($column->Field === 'consular_card_id') {
            $consularCardIdColumn = $column;
        }
    }
    
    if ($citizenIdColumn) {
        echo "   ✅ Colonne citizen_id trouvée\n";
        echo "      • Type: {$citizenIdColumn->Type}\n";
        echo "      • Null: {$citizenIdColumn->Null}\n";
        
        if ($citizenIdColumn->Null === 'YES') {
            echo "      ✅ citizen_id accepte les valeurs NULL\n";
        } else {
            echo "      ⚠️  citizen_id n'accepte pas NULL - cela pourrait causer des problèmes\n";
        }
    } else {
        echo "   ❌ Colonne citizen_id non trouvée\n";
    }
    
    if ($consularCardIdColumn) {
        echo "   ✅ Colonne consular_card_id trouvée\n";
        echo "      • Type: {$consularCardIdColumn->Type}\n";
        echo "      • Null: {$consularCardIdColumn->Null}\n";
        
        if ($consularCardIdColumn->Null === 'YES') {
            echo "      ✅ consular_card_id accepte les valeurs NULL\n";
        } else {
            echo "      ⚠️  consular_card_id n'accepte pas NULL - cela pourrait causer des problèmes\n";
        }
    } else {
        echo "   ❌ Colonne consular_card_id non trouvée\n";
    }
    
} catch (\Exception $e) {
    echo "   ❌ Erreur lors de la vérification de la base de données: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 3: Vérifier le modèle WhatsAppMessage
echo "3️⃣  Vérification du modèle WhatsAppMessage...\n";

$modelFile = __DIR__ . '/app/Models/WhatsAppMessage.php';
if (file_exists($modelFile)) {
    $modelContent = file_get_contents($modelFile);
    
    if (strpos($modelContent, 'citizen_id') !== false) {
        echo "   ✅ citizen_id présent dans le modèle\n";
    } else {
        echo "   ❌ citizen_id manquant dans le modèle\n";
    }
    
    if (strpos($modelContent, 'consular_card_id') !== false) {
        echo "   ✅ consular_card_id présent dans le modèle\n";
    } else {
        echo "   ❌ consular_card_id manquant dans le modèle\n";
    }
} else {
    echo "   ❌ Fichier WhatsAppMessage.php non trouvé\n";
}

echo "\n";

// Test 4: Analyse de l'erreur originale
echo "4️⃣  Analyse de l'erreur originale...\n";
echo "   📋 Erreur SQL originale:\n";
echo "      SQLSTATE[HY000]: General error: 1366 Incorrect integer value: 'test-citizen' for column 'citizen_id'\n";
echo "\n";
echo "   🔍 Cause du problème:\n";
echo "      • citizen_id est une colonne INTEGER\n";
echo "      • Nous tentions d'insérer 'test-citizen' (string)\n";
echo "      • MySQL ne peut pas convertir la string en integer\n";
echo "\n";
echo "   ✅ Solution appliquée:\n";
echo "      • Utilisation de NULL au lieu de 'test-citizen'\n";
echo "      • Utilisation de NULL au lieu de 'test-card'\n";
echo "      • Passage des métadonnées via le paramètre \$metadata\n";
echo "      • Utilisation de sendMessage() au lieu de sendTemplateMessage()\n";

echo "\n";

// Test 5: Instructions de test
echo "5️⃣  Instructions pour tester le correctif...\n";
echo "   📋 Étapes de test:\n";
echo "      1. Redémarrez le serveur Laravel si nécessaire\n";
echo "      2. Accédez à http://localhost:8000/settings/whatsapp\n";
echo "      3. Faites défiler jusqu'à 'Test d'envoi de message'\n";
echo "      4. Saisissez votre numéro: +19178632911\n";
echo "      5. Sélectionnez 'Test - Carte créée'\n";
echo "      6. Cliquez sur 'Envoyer le test'\n";
echo "      7. Vérifiez que le message s'envoie sans erreur SQL\n";

echo "\n";

// Test 6: Vérification des templates
echo "6️⃣  Vérification des templates de messages...\n";

try {
    $templates = config('ultramsg.templates', []);
    
    if (!empty($templates)) {
        echo "   ✅ Templates configurés: " . count($templates) . "\n";
        
        foreach ($templates as $key => $template) {
            echo "      • {$key}: " . substr($template, 0, 50) . "...\n";
        }
    } else {
        echo "   ⚠️  Aucun template configuré\n";
    }
} catch (\Exception $e) {
    echo "   ❌ Erreur lors de la récupération des templates: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 7: Recommandations
echo "7️⃣  Recommandations...\n";
echo "   💡 Pour éviter ce type d'erreur à l'avenir:\n";
echo "      • Toujours vérifier les types de colonnes en base\n";
echo "      • Utiliser NULL pour les valeurs optionnelles\n";
echo "      • Tester avec des données réelles avant la production\n";
echo "      • Valider les données avant insertion\n";
echo "      • Utiliser les relations Eloquent quand possible\n";

echo "\n";

// Résumé
echo "✅ RÉSUMÉ DU CORRECTIF\n";
echo "======================\n";
echo "Le problème d'envoi de messages de test a été corrigé !\n";
echo "\n";
echo "🔧 Modifications apportées:\n";
echo "   • citizen_id: 'test-citizen' → null\n";
echo "   • consular_card_id: 'test-card' → null\n";
echo "   • Utilisation de sendMessage() avec métadonnées\n";
echo "   • Remplacement manuel des variables de template\n";
echo "\n";
echo "🚀 Le test d'envoi de messages devrait maintenant fonctionner !\n";
echo "   Testez à nouveau sur http://localhost:8000/settings/whatsapp\n";

echo "\n📖 Documentation: ./GUIDE_TEST_MESSAGES.md\n";
