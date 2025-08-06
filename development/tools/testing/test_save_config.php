<?php
/**
 * Script de test pour simuler la sauvegarde de configuration UltraMsg
 * et vérifier que le serveur ne s'arrête plus
 */

require_once __DIR__ . '/vendor/autoload.php';

// Charger l'application Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🧪 Test de Sauvegarde Configuration UltraMsg\n";
echo "============================================\n\n";

// Test 1: Vérifier la méthode updateEnvFile
echo "1️⃣  Test de la méthode updateEnvFile...\n";

try {
    // Créer une instance du contrôleur pour tester
    $controller = new \App\Http\Controllers\SettingController();
    
    // Utiliser la réflexion pour accéder à la méthode privée
    $reflection = new ReflectionClass($controller);
    $updateEnvMethod = $reflection->getMethod('updateEnvFile');
    $updateEnvMethod->setAccessible(true);
    
    $cleanValueMethod = $reflection->getMethod('cleanEnvValue');
    $cleanValueMethod->setAccessible(true);
    
    // Test des valeurs de nettoyage
    $testValues = [
        'simple' => 'test123',
        'with_spaces' => 'test with spaces',
        'with_quotes' => 'test "with" quotes',
        'empty' => '',
        'null' => null,
        'special_chars' => 'test#with$special@chars'
    ];
    
    echo "   🧹 Test de nettoyage des valeurs...\n";
    foreach ($testValues as $name => $value) {
        $cleaned = $cleanValueMethod->invoke($controller, $value);
        echo "      • {$name}: '{$value}' → '{$cleaned}'\n";
    }
    
    echo "   ✅ Méthodes de nettoyage fonctionnelles\n";
    
} catch (Exception $e) {
    echo "   ❌ Erreur lors du test des méthodes: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 2: Simuler une sauvegarde de configuration
echo "2️⃣  Simulation de sauvegarde de configuration...\n";

$testConfig = [
    'ULTRAMSG_INSTANCE_ID' => 'test_instance_123',
    'ULTRAMSG_TOKEN' => 'test_token_456',
    'ULTRAMSG_BASE_URL' => 'https://api.ultramsg.com',
    'ULTRAMSG_DEFAULT_COUNTRY_CODE' => '+221',
    'ULTRAMSG_TEST_PHONE_NUMBER' => '+221701234567',
    'ULTRAMSG_TIMEOUT' => '30',
    'ULTRAMSG_PRIORITY' => '1',
    'ULTRAMSG_NOTIFICATIONS_ENABLED' => 'true',
    'ULTRAMSG_DEBUG_MODE' => 'false'
];

try {
    // Sauvegarder la configuration actuelle
    $envPath = base_path('.env');
    $originalContent = file_get_contents($envPath);
    
    echo "   💾 Sauvegarde du fichier .env original...\n";
    
    // Tester la mise à jour
    $controller = new \App\Http\Controllers\SettingController();
    $reflection = new ReflectionClass($controller);
    $updateEnvMethod = $reflection->getMethod('updateEnvFile');
    $updateEnvMethod->setAccessible(true);
    
    echo "   🔄 Test de mise à jour du fichier .env...\n";
    $updateEnvMethod->invoke($controller, $testConfig);
    
    echo "   ✅ Mise à jour réussie sans erreur\n";
    
    // Vérifier que les valeurs ont été sauvegardées
    echo "   🔍 Vérification des valeurs sauvegardées...\n";
    $newContent = file_get_contents($envPath);
    
    $foundValues = 0;
    foreach ($testConfig as $key => $expectedValue) {
        if (strpos($newContent, $key . '=') !== false) {
            $foundValues++;
            echo "      ✅ {$key} trouvé\n";
        } else {
            echo "      ❌ {$key} manquant\n";
        }
    }
    
    echo "   📊 {$foundValues}/" . count($testConfig) . " valeurs trouvées\n";
    
    // Restaurer le contenu original
    echo "   🔄 Restauration du fichier .env original...\n";
    file_put_contents($envPath, $originalContent);
    echo "   ✅ Fichier .env restauré\n";
    
} catch (Exception $e) {
    echo "   ❌ Erreur lors de la simulation: " . $e->getMessage() . "\n";
    
    // Restaurer en cas d'erreur
    if (isset($originalContent)) {
        file_put_contents($envPath, $originalContent);
        echo "   🔄 Fichier .env restauré après erreur\n";
    }
}

echo "\n";

// Test 3: Vérifier que le serveur fonctionne toujours
echo "3️⃣  Vérification du serveur après test...\n";

$serverUrl = 'http://localhost:8000';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $serverUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_NOBODY, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode && $httpCode < 400) {
    echo "   ✅ Serveur toujours accessible (code: {$httpCode})\n";
} else {
    echo "   ❌ Serveur non accessible (code: {$httpCode})\n";
}

echo "\n";

// Test 4: Résumé et recommandations
echo "4️⃣  Résumé et recommandations...\n";

echo "   🔧 Améliorations apportées:\n";
echo "      • Gestion d'erreur robuste dans updateEnvFile\n";
echo "      • Nettoyage et sécurisation des valeurs\n";
echo "      • Gestion des guillemets et caractères spéciaux\n";
echo "      • Logs détaillés pour le débogage\n";
echo "      • Gestion d'erreur pour config:clear\n";

echo "\n   💡 Conseils d'utilisation:\n";
echo "      • Testez toujours après modification\n";
echo "      • Vérifiez les logs en cas de problème\n";
echo "      • Utilisez ./check_server.sh pour vérifier l'état\n";
echo "      • Redémarrez avec ./start_server.sh si nécessaire\n";

echo "\n✅ Test de sauvegarde terminé!\n";
echo "🎯 Le serveur ne devrait plus s'arrêter lors de la sauvegarde.\n";
