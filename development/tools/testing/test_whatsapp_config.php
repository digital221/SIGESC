<?php
/**
 * Script de test pour vérifier la configuration UltraMsg complète
 */

require_once __DIR__ . '/vendor/autoload.php';

// Charger l'application Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🧪 Test de la Configuration UltraMsg Complète\n";
echo "=============================================\n\n";

// Test 1: Vérifier tous les paramètres de configuration
echo "1️⃣  Vérification des paramètres de configuration...\n";
$config_params = [
    'instance_id' => config('ultramsg.instance_id'),
    'token' => config('ultramsg.token'),
    'base_url' => config('ultramsg.base_url'),
    'timeout' => config('ultramsg.timeout'),
    'priority' => config('ultramsg.priority'),
    'debug_mode' => config('ultramsg.debug_mode'),
    'notifications_enabled' => config('ultramsg.notifications.enabled'),
    'default_country_code' => config('ultramsg.notifications.default_country_code'),
];

foreach ($config_params as $param => $value) {
    $status = $value ? '✅' : '❌';
    $display_value = $value ?: 'Non défini';
    
    // Masquer le token pour la sécurité
    if ($param === 'token' && $value) {
        $display_value = str_repeat('*', 8);
    }
    
    echo "   {$status} {$param}: {$display_value}\n";
}

echo "\n";

// Test 2: Vérifier la structure des templates
echo "2️⃣  Vérification des templates de messages...\n";
$templates = config('ultramsg.templates');
$required_templates = [
    'card_created',
    'card_approved', 
    'card_printed',
    'card_delivered',
    'card_expiring',
    'passport_expiring'
];

foreach ($required_templates as $template) {
    $exists = isset($templates[$template]) && !empty($templates[$template]);
    $status = $exists ? '✅' : '❌';
    echo "   {$status} Template '{$template}': " . ($exists ? 'Configuré' : 'Manquant') . "\n";
}

echo "\n";

// Test 3: Vérifier les variables d'environnement
echo "3️⃣  Vérification des variables d'environnement...\n";
$env_vars = [
    'ULTRAMSG_INSTANCE_ID',
    'ULTRAMSG_TOKEN',
    'ULTRAMSG_BASE_URL',
    'ULTRAMSG_TIMEOUT',
    'ULTRAMSG_PRIORITY',
    'ULTRAMSG_DEBUG_MODE',
    'ULTRAMSG_NOTIFICATIONS_ENABLED',
    'ULTRAMSG_DEFAULT_COUNTRY_CODE'
];

foreach ($env_vars as $var) {
    $value = env($var);
    $status = $value ? '✅' : '❌';
    $display_value = $value ?: 'Non défini';
    
    // Masquer le token
    if ($var === 'ULTRAMSG_TOKEN' && $value) {
        $display_value = str_repeat('*', 8);
    }
    
    echo "   {$status} {$var}: {$display_value}\n";
}

echo "\n";

// Test 4: Test de validation des paramètres
echo "4️⃣  Test de validation des paramètres...\n";

// Vérifier l'URL de base
$base_url = config('ultramsg.base_url');
if (filter_var($base_url, FILTER_VALIDATE_URL) && strpos($base_url, 'ultramsg.com') !== false) {
    echo "   ✅ URL de base valide: {$base_url}\n";
} else {
    echo "   ❌ URL de base invalide: {$base_url}\n";
}

// Vérifier le timeout
$timeout = config('ultramsg.timeout');
if (is_numeric($timeout) && $timeout >= 10 && $timeout <= 120) {
    echo "   ✅ Timeout valide: {$timeout} secondes\n";
} else {
    echo "   ❌ Timeout invalide: {$timeout} (doit être entre 10 et 120)\n";
}

// Vérifier la priorité
$priority = config('ultramsg.priority');
if (is_numeric($priority) && $priority >= 1 && $priority <= 5) {
    echo "   ✅ Priorité valide: {$priority}/5\n";
} else {
    echo "   ❌ Priorité invalide: {$priority} (doit être entre 1 et 5)\n";
}

// Vérifier le code pays
$country_code = config('ultramsg.notifications.default_country_code');
if (preg_match('/^\+\d{1,4}$/', $country_code)) {
    echo "   ✅ Code pays valide: {$country_code}\n";
} else {
    echo "   ❌ Code pays invalide: {$country_code}\n";
}

echo "\n";

// Test 5: Résumé final
echo "5️⃣  Résumé de la configuration...\n";

$required_params = ['instance_id', 'token'];
$all_required_set = true;

foreach ($required_params as $param) {
    if (empty(config("ultramsg.{$param}"))) {
        $all_required_set = false;
        break;
    }
}

if ($all_required_set) {
    echo "   🎉 Configuration COMPLÈTE! Tous les paramètres requis sont configurés.\n";
    echo "   🌐 Interface web: http://localhost:8000/settings/whatsapp\n";
    echo "   🧪 Test de connexion: php artisan ultramsg:test\n";
} else {
    echo "   ⚠️  Configuration INCOMPLÈTE! Veuillez configurer l'Instance ID et le Token.\n";
    echo "   🌐 Interface web: http://localhost:8000/settings/whatsapp\n";
}

echo "\n";
echo "✅ Test terminé!\n";
