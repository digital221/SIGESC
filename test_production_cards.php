<?php
/**
 * Test de génération des cartes consulaires de production
 */

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🏭 TEST DE GÉNÉRATION DES CARTES DE PRODUCTION\n";
echo str_repeat("=", 60) . "\n\n";

try {
    // 1. VÉRIFIER LES DÉPENDANCES
    echo "📦 1. VÉRIFICATION DES DÉPENDANCES\n";
    echo str_repeat("-", 40) . "\n";
    
    // Vérifier si Intervention Image est installé
    if (class_exists('Intervention\Image\Facades\Image')) {
        echo "✅ Intervention Image: Installé\n";
    } else {
        echo "❌ Intervention Image: Non installé\n";
        echo "💡 Installer avec: composer require intervention/image\n";
    }
    
    // Vérifier les répertoires
    $directories = [
        'public/assets/img/cards',
        'public/fonts',
        'storage/app/public/cards'
    ];
    
    foreach ($directories as $dir) {
        $fullPath = base_path($dir);
        if (is_dir($fullPath)) {
            echo "✅ Répertoire: {$dir}\n";
        } else {
            echo "⚠️  Répertoire manquant: {$dir}\n";
            mkdir($fullPath, 0755, true);
            echo "   → Créé automatiquement\n";
        }
    }
    
    // 2. CRÉER UN TEMPLATE PAR DÉFAUT
    echo "\n🎨 2. CRÉATION DU TEMPLATE PAR DÉFAUT\n";
    echo str_repeat("-", 40) . "\n";
    
    $defaultTemplate = App\Models\CardTemplate::firstOrCreate([
        'name' => 'Template Consulaire Standard'
    ], [
        'description' => 'Template officiel pour les cartes consulaires du Sénégal',
        'template_type' => 'consular',
        'colors' => [
            'primary' => '#1e3a8a',    // Bleu officiel
            'secondary' => '#dc2626',  // Rouge
            'accent' => '#f59e0b',     // Or
            'text' => '#1f2937',       // Gris foncé
            'background' => '#ffffff', // Blanc
            'border' => '#e5e7eb'      // Gris clair
        ],
        'fonts' => [
            'primary' => ['family' => 'Inter', 'weight' => '600', 'size' => '14px'],
            'secondary' => ['family' => 'Inter', 'weight' => '400', 'size' => '12px'],
            'title' => ['family' => 'Inter', 'weight' => '700', 'size' => '16px'],
            'small' => ['family' => 'Inter', 'weight' => '400', 'size' => '10px']
        ],
        'dimensions' => [
            'width' => 85.6,   // mm
            'height' => 53.98, // mm
            'dpi' => 300,
            'bleed' => 2       // mm
        ],
        'security_features' => [
            'watermark' => true,
            'hologram' => true,
            'microtext' => true,
            'security_strip' => true
        ],
        'is_active' => true,
        'version' => '1.0',
        'created_by' => 1
    ]);
    
    echo "✅ Template créé/trouvé: {$defaultTemplate->name}\n";
    echo "   ID: {$defaultTemplate->id}\n";
    echo "   Type: {$defaultTemplate->template_type}\n";
    echo "   Version: {$defaultTemplate->version}\n";
    
    // 3. TESTER LA GÉNÉRATION D'UNE CARTE
    echo "\n🎫 3. TEST DE GÉNÉRATION D'UNE CARTE\n";
    echo str_repeat("-", 40) . "\n";
    
    // Récupérer une carte approuvée
    $card = App\Models\ConsularCard::where('status', 'approved')->first();
    
    if (!$card) {
        echo "⚠️  Aucune carte approuvée trouvée. Création d'une carte de test...\n";
        
        $citizen = App\Models\Citizen::first();
        if (!$citizen) {
            throw new Exception("Aucun citoyen trouvé pour créer une carte de test");
        }
        
        $card = App\Models\ConsularCard::create([
            'citizen_id' => $citizen->id,
            'template_id' => $defaultTemplate->id,
            'card_number' => 'TEST/PROD/' . date('Y') . '/' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
            'serial_number' => 'SN' . date('Ymd') . rand(1000, 9999),
            'version' => '1.0',
            'card_type' => 'consular',
            'status' => 'approved',
            'issue_date' => now(),
            'expiry_date' => now()->addYears(5),
            'approved_at' => now(),
            'approved_by' => 1,
            'is_active' => true
        ]);
        
        echo "✅ Carte de test créée: {$card->card_number}\n";
    } else {
        // Assigner le template à la carte existante
        $card->update(['template_id' => $defaultTemplate->id]);
        echo "✅ Carte trouvée: {$card->card_number}\n";
    }
    
    echo "👤 Citoyen: {$card->citizen->full_name}\n";
    echo "📅 Émise: " . $card->issue_date?->format('d/m/Y') . "\n";
    echo "📅 Expire: " . $card->expiry_date?->format('d/m/Y') . "\n";
    
    // 4. GÉNÉRER LES DESIGNS HTML
    echo "\n🎨 4. GÉNÉRATION DES DESIGNS HTML\n";
    echo str_repeat("-", 40) . "\n";
    
    try {
        $cardDesignService = app(App\Services\CardDesignService::class);
        
        // Générer le design du recto
        echo "🔄 Génération du design recto...\n";
        $frontHtml = $cardDesignService->generateCardDesign($card, 'front');
        echo "✅ Design recto généré (" . strlen($frontHtml) . " caractères)\n";
        
        // Générer le design du verso
        echo "🔄 Génération du design verso...\n";
        $backHtml = $cardDesignService->generateCardDesign($card, 'back');
        echo "✅ Design verso généré (" . strlen($backHtml) . " caractères)\n";
        
        // Sauvegarder les designs pour inspection
        file_put_contents(public_path('test_card_front.html'), $frontHtml);
        file_put_contents(public_path('test_card_back.html'), $backHtml);
        echo "💾 Designs sauvegardés:\n";
        echo "   - http://127.0.0.1:8000/test_card_front.html\n";
        echo "   - http://127.0.0.1:8000/test_card_back.html\n";
        
    } catch (Exception $e) {
        echo "❌ Erreur génération HTML: " . $e->getMessage() . "\n";
    }
    
    // 5. GÉNÉRER LES IMAGES (si Intervention Image est disponible)
    echo "\n🖼️  5. GÉNÉRATION DES IMAGES\n";
    echo str_repeat("-", 40) . "\n";
    
    if (class_exists('Intervention\Image\Facades\Image')) {
        try {
            echo "🔄 Génération de l'image recto...\n";
            $frontImagePath = $cardDesignService->generateCardImage($card, 'front');
            echo "✅ Image recto générée: {$frontImagePath}\n";
            echo "   URL: " . asset($frontImagePath) . "\n";
            
            echo "🔄 Génération de l'image verso...\n";
            $backImagePath = $cardDesignService->generateCardImage($card, 'back');
            echo "✅ Image verso générée: {$backImagePath}\n";
            echo "   URL: " . asset($backImagePath) . "\n";
            
        } catch (Exception $e) {
            echo "❌ Erreur génération images: " . $e->getMessage() . "\n";
            echo "💡 Note: La génération d'images nécessite des polices et peut nécessiter des ajustements\n";
        }
    } else {
        echo "⚠️  Intervention Image non installé - génération d'images désactivée\n";
        echo "💡 Pour installer: composer require intervention/image\n";
    }
    
    // 6. TESTER L'API DE PRODUCTION
    echo "\n🌐 6. TEST DE L'API DE PRODUCTION\n";
    echo str_repeat("-", 40) . "\n";
    
    echo "📡 URLs de l'API de production:\n";
    echo "   - Interface: http://127.0.0.1:8000/production/cards\n";
    echo "   - Aperçu recto: http://127.0.0.1:8000/production/cards/{$card->id}/preview/front\n";
    echo "   - Aperçu verso: http://127.0.0.1:8000/production/cards/{$card->id}/preview/back\n";
    echo "   - Génération: POST http://127.0.0.1:8000/production/cards/{$card->id}/generate-all\n";
    
    // 7. STATISTIQUES FINALES
    echo "\n📊 7. STATISTIQUES\n";
    echo str_repeat("-", 40) . "\n";
    
    $stats = [
        'Templates actifs' => App\Models\CardTemplate::active()->count(),
        'Cartes approuvées' => App\Models\ConsularCard::where('status', 'approved')->count(),
        'Cartes avec template' => App\Models\ConsularCard::whereNotNull('template_id')->count(),
        'Citoyens total' => App\Models\Citizen::count()
    ];
    
    foreach ($stats as $label => $count) {
        echo "📈 {$label}: {$count}\n";
    }
    
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "🎉 TEST TERMINÉ AVEC SUCCÈS!\n";
    echo str_repeat("=", 60) . "\n";
    
    echo "\n💡 PROCHAINES ÉTAPES:\n";
    echo "1. Visitez http://127.0.0.1:8000/production/cards pour l'interface de production\n";
    echo "2. Consultez les designs HTML générés pour vérification\n";
    echo "3. Testez la génération d'images en lot\n";
    echo "4. Personnalisez les couleurs et polices selon vos besoins\n";
    echo "5. Configurez l'impression haute qualité\n";

} catch (Exception $e) {
    echo "\n❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    echo "📍 Fichier: " . $e->getFile() . " ligne " . $e->getLine() . "\n";
    echo "\n🔧 TRACE:\n" . $e->getTraceAsString() . "\n";
}

echo "\n🏁 FIN DU TEST\n";
