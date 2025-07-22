<?php
/**
 * Script de validation finale de l'intégration WhatsApp et cartes consulaires
 */

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🚀 VALIDATION FINALE - INTÉGRATION WHATSAPP & CARTES CONSULAIRES\n";
echo str_repeat("=", 70) . "\n\n";

$errors = [];
$warnings = [];
$success = [];

try {
    // 1. VALIDATION BASE DE DONNÉES
    echo "📊 1. VALIDATION BASE DE DONNÉES\n";
    echo str_repeat("-", 40) . "\n";
    
    $citizensCount = App\Models\Citizen::count();
    $cardsCount = App\Models\ConsularCard::count();
    $messagesCount = App\Models\WhatsAppMessage::count();
    
    echo "👥 Citoyens: {$citizensCount}\n";
    echo "🎫 Cartes consulaires: {$cardsCount}\n";
    echo "💬 Messages WhatsApp: {$messagesCount}\n";
    
    if ($citizensCount > 0) {
        $success[] = "Base de données opérationnelle";
    } else {
        $warnings[] = "Aucun citoyen en base de données";
    }
    
    // 2. VALIDATION MODÈLES
    echo "\n🏗️  2. VALIDATION MODÈLES\n";
    echo str_repeat("-", 40) . "\n";
    
    $citizen = App\Models\Citizen::first();
    if ($citizen) {
        // Test accesseur full_name
        $fullName = $citizen->full_name;
        echo "✅ Accesseur full_name: '{$fullName}'\n";
        
        // Test relation cartes
        $cardsCount = $citizen->consularCards->count();
        echo "✅ Relation cartes: {$cardsCount} carte(s)\n";
        
        // Test numéro de téléphone
        $phone = $citizen->phone;
        echo "📱 Téléphone: " . ($phone ?: 'Non renseigné') . "\n";
        
        $success[] = "Modèles et relations fonctionnels";
    } else {
        $errors[] = "Aucun citoyen trouvé pour les tests";
    }
    
    // 3. VALIDATION ROUTES
    echo "\n🛣️  3. VALIDATION ROUTES\n";
    echo str_repeat("-", 40) . "\n";
    
    $routes = [
        'citizens.send-whatsapp-message',
        'citizens.send-document-request', 
        'citizens.send-quick-message',
        'citizens.whatsapp-messages',
        'citizens.whatsapp-history',
        'settings.whatsapp.test-message'
    ];
    
    foreach ($routes as $routeName) {
        try {
            $url = route($routeName, ['citizen' => 1]);
            echo "✅ Route '{$routeName}': {$url}\n";
        } catch (Exception $e) {
            echo "❌ Route '{$routeName}': ERREUR\n";
            $errors[] = "Route manquante: {$routeName}";
        }
    }
    
    if (count($errors) === 0) {
        $success[] = "Toutes les routes WhatsApp sont configurées";
    }
    
    // 4. VALIDATION FICHIERS VUES
    echo "\n📄 4. VALIDATION FICHIERS VUES\n";
    echo str_repeat("-", 40) . "\n";
    
    $views = [
        'resources/views/citizens/show.blade.php',
        'resources/views/citizens/whatsapp-history.blade.php',
        'resources/views/settings/whatsapp.blade.php',
        'resources/views/printing/cards/print-form.blade.php'
    ];
    
    foreach ($views as $view) {
        $path = base_path($view);
        if (file_exists($path)) {
            echo "✅ Vue: {$view}\n";
        } else {
            echo "❌ Vue: {$view} - MANQUANTE\n";
            $errors[] = "Vue manquante: {$view}";
        }
    }
    
    if (count($errors) === 0) {
        $success[] = "Toutes les vues sont présentes";
    }
    
    // 5. VALIDATION IMAGES CARTES
    echo "\n🖼️  5. VALIDATION IMAGES CARTES\n";
    echo str_repeat("-", 40) . "\n";
    
    $cardIds = App\Models\ConsularCard::pluck('id')->toArray();
    $missingImages = [];
    
    foreach ($cardIds as $cardId) {
        $frontPath = public_path("assets/img/cards/{$cardId}_front.png");
        $backPath = public_path("assets/img/cards/{$cardId}_back.png");
        
        $frontExists = file_exists($frontPath);
        $backExists = file_exists($backPath);
        
        echo "🎫 Carte {$cardId}: ";
        echo ($frontExists ? "✅ Recto " : "❌ Recto ");
        echo ($backExists ? "✅ Verso" : "❌ Verso");
        echo "\n";
        
        if (!$frontExists || !$backExists) {
            $missingImages[] = "Carte {$cardId}";
        }
    }
    
    if (empty($missingImages)) {
        $success[] = "Toutes les images de cartes sont présentes";
    } else {
        $warnings[] = "Images manquantes pour: " . implode(', ', $missingImages);
    }
    
    // 6. VALIDATION CONFIGURATION WHATSAPP
    echo "\n📱 6. VALIDATION CONFIGURATION WHATSAPP\n";
    echo str_repeat("-", 40) . "\n";
    
    $whatsappConfig = [
        'ULTRAMSG_INSTANCE_ID' => config('ultramsg.instance_id'),
        'ULTRAMSG_TOKEN' => config('ultramsg.token') ? '***CONFIGURÉ***' : null,
        'ULTRAMSG_BASE_URL' => config('ultramsg.base_url'),
        'ULTRAMSG_DEFAULT_COUNTRY_CODE' => config('ultramsg.notifications.default_country_code')
    ];
    
    foreach ($whatsappConfig as $key => $value) {
        echo "{$key}: " . ($value ?: 'NON CONFIGURÉ') . "\n";
        if (!$value) {
            $warnings[] = "Configuration manquante: {$key}";
        }
    }
    
    // 7. TEST API APERÇU CARTES
    echo "\n🔍 7. TEST API APERÇU CARTES\n";
    echo str_repeat("-", 40) . "\n";
    
    if (!empty($cardIds)) {
        $testCardId = $cardIds[0];
        try {
            $controller = app(App\Http\Controllers\ConsularCardPrintController::class);
            $card = App\Models\ConsularCard::find($testCardId);
            $response = $controller->preview($card);
            $data = json_decode($response->getContent(), true);
            
            if ($data['success']) {
                echo "✅ API aperçu fonctionnelle pour carte {$testCardId}\n";
                echo "   - Recto: {$data['frontImage']}\n";
                echo "   - Verso: {$data['backImage']}\n";
                $success[] = "API d'aperçu des cartes fonctionnelle";
            } else {
                echo "❌ API aperçu échoue: " . ($data['message'] ?? 'Erreur inconnue') . "\n";
                $errors[] = "API d'aperçu non fonctionnelle";
            }
        } catch (Exception $e) {
            echo "❌ Erreur test API: " . $e->getMessage() . "\n";
            $errors[] = "Erreur API d'aperçu: " . $e->getMessage();
        }
    }
    
    // 8. VALIDATION JAVASCRIPT
    echo "\n🔧 8. VALIDATION FICHIERS JAVASCRIPT\n";
    echo str_repeat("-", 40) . "\n";
    
    $jsFiles = [
        'public/debug-card-preview.js'
    ];
    
    foreach ($jsFiles as $jsFile) {
        $path = base_path($jsFile);
        if (file_exists($path)) {
            echo "✅ Script: {$jsFile}\n";
        } else {
            echo "❌ Script: {$jsFile} - MANQUANT\n";
            $warnings[] = "Script JS manquant: {$jsFile}";
        }
    }
    
    // RÉSUMÉ FINAL
    echo "\n" . str_repeat("=", 70) . "\n";
    echo "📋 RÉSUMÉ DE LA VALIDATION\n";
    echo str_repeat("=", 70) . "\n";
    
    echo "\n✅ SUCCÈS (" . count($success) . "):\n";
    foreach ($success as $item) {
        echo "   • {$item}\n";
    }
    
    if (!empty($warnings)) {
        echo "\n⚠️  AVERTISSEMENTS (" . count($warnings) . "):\n";
        foreach ($warnings as $item) {
            echo "   • {$item}\n";
        }
    }
    
    if (!empty($errors)) {
        echo "\n❌ ERREURS (" . count($errors) . "):\n";
        foreach ($errors as $item) {
            echo "   • {$item}\n";
        }
    }
    
    // SCORE FINAL
    $totalTests = count($success) + count($warnings) + count($errors);
    $successRate = $totalTests > 0 ? round((count($success) / $totalTests) * 100, 1) : 0;
    
    echo "\n🎯 SCORE GLOBAL: {$successRate}%\n";
    
    if ($successRate >= 90) {
        echo "🎉 EXCELLENT! L'intégration est prête pour la production.\n";
    } elseif ($successRate >= 75) {
        echo "👍 BIEN! Quelques ajustements mineurs recommandés.\n";
    } elseif ($successRate >= 50) {
        echo "⚠️  MOYEN! Des corrections sont nécessaires.\n";
    } else {
        echo "❌ CRITIQUE! Des problèmes majeurs doivent être résolus.\n";
    }
    
    echo "\n📚 DOCUMENTATION COMPLÈTE: INTEGRATION_WHATSAPP_CARTES_COMPLETE.md\n";
    echo "🌐 URL DE TEST: http://127.0.0.1:8000/citizens/1\n";

} catch (Exception $e) {
    echo "\n❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    echo "📍 Fichier: " . $e->getFile() . " ligne " . $e->getLine() . "\n";
}

echo "\n" . str_repeat("=", 70) . "\n";
echo "🏁 VALIDATION TERMINÉE\n";
echo str_repeat("=", 70) . "\n";
