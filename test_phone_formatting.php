<?php
/**
 * Script de test pour le formatage des numéros de téléphone
 */

require_once __DIR__ . '/vendor/autoload.php';

// Charger l'application Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "📱 Test de Formatage des Numéros de Téléphone\n";
echo "============================================\n\n";

// Créer une instance du service WhatsApp
$whatsappService = new \App\Services\WhatsAppService();

// Utiliser la réflexion pour accéder à la méthode privée
$reflection = new ReflectionClass($whatsappService);
$formatMethod = $reflection->getMethod('formatPhoneNumber');
$formatMethod->setAccessible(true);

// Test 1: Différents formats de numéros sénégalais
echo "1️⃣  Test des formats sénégalais (+221)...\n";
$senegalNumbers = [
    '+221 70 123 45 67',
    '221701234567',
    '70 123 45 67',
    '701234567',
    '77-123-45-67',
    '(221) 70 123 45 67',
    '221 77 123 45 67',
    '70.123.45.67'
];

foreach ($senegalNumbers as $number) {
    $formatted = $formatMethod->invoke($whatsappService, $number);
    echo "   • '{$number}' → '{$formatted}'\n";
}

echo "\n";

// Test 2: Numéros internationaux
echo "2️⃣  Test des formats internationaux...\n";
$internationalNumbers = [
    '+33 1 23 45 67 89',
    '+1 555 123 4567',
    '+212 6 12 34 56 78',
    '+49 30 12345678',
    '+44 20 7123 4567'
];

foreach ($internationalNumbers as $number) {
    $formatted = $formatMethod->invoke($whatsappService, $number);
    echo "   • '{$number}' → '{$formatted}'\n";
}

echo "\n";

// Test 3: Cas particuliers
echo "3️⃣  Test des cas particuliers...\n";
$specialCases = [
    '',
    '123',
    'abc123def',
    '+221',
    '00221701234567',
    '221 70 123 45 67 89 12' // Trop long
];

foreach ($specialCases as $number) {
    try {
        $formatted = $formatMethod->invoke($whatsappService, $number);
        echo "   • '{$number}' → '{$formatted}'\n";
    } catch (Exception $e) {
        echo "   • '{$number}' → ERREUR: " . $e->getMessage() . "\n";
    }
}

echo "\n";

// Test 4: Vérification avec des citoyens existants
echo "4️⃣  Test avec des citoyens existants...\n";

try {
    $citizens = \App\Models\Citizen::whereNotNull('phone')->take(5)->get();
    
    if ($citizens->count() > 0) {
        echo "   📋 Citoyens avec numéros de téléphone:\n";
        foreach ($citizens as $citizen) {
            $originalPhone = $citizen->phone;
            $formattedPhone = $formatMethod->invoke($whatsappService, $originalPhone);
            echo "   • {$citizen->first_name} {$citizen->last_name}:\n";
            echo "     Original: '{$originalPhone}'\n";
            echo "     Formaté:  '{$formattedPhone}'\n";
        }
    } else {
        echo "   ⚠️  Aucun citoyen avec numéro de téléphone trouvé\n";
    }
} catch (Exception $e) {
    echo "   ❌ Erreur lors de la récupération des citoyens: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 5: Configuration actuelle
echo "5️⃣  Configuration actuelle...\n";
echo "   • Code pays par défaut: " . config('ultramsg.notifications.default_country_code', 'Non configuré') . "\n";
echo "   • Notifications activées: " . (config('ultramsg.notifications.enabled') ? 'Oui' : 'Non') . "\n";
echo "   • Instance ID: " . (config('ultramsg.instance_id') ? 'Configuré' : 'Non configuré') . "\n";
echo "   • Token: " . (config('ultramsg.token') ? 'Configuré' : 'Non configuré') . "\n";

echo "\n";

// Test 6: Recommandations
echo "6️⃣  Recommandations pour la saisie...\n";
echo "   ✅ Formats recommandés pour le Sénégal:\n";
echo "      • +221 70 123 45 67 (format international complet)\n";
echo "      • 221701234567 (format numérique complet)\n";
echo "      • 70 123 45 67 (format local - code pays ajouté automatiquement)\n";
echo "\n";
echo "   ✅ Formats recommandés pour l'international:\n";
echo "      • +33 1 23 45 67 89 (France)\n";
echo "      • +1 555 123 4567 (USA/Canada)\n";
echo "      • +212 6 12 34 56 78 (Maroc)\n";
echo "\n";
echo "   ⚠️  Formats à éviter:\n";
echo "      • Numéros trop courts (moins de 7 chiffres)\n";
echo "      • Numéros avec lettres non nettoyées\n";
echo "      • Formats ambigus sans code pays\n";

echo "\n";

// Test 7: Validation des templates
echo "7️⃣  Templates de messages disponibles...\n";
$templates = config('ultramsg.templates', []);

if (!empty($templates)) {
    echo "   📝 Templates configurés:\n";
    foreach ($templates as $key => $template) {
        $preview = substr($template, 0, 50) . (strlen($template) > 50 ? '...' : '');
        echo "      • {$key}: {$preview}\n";
    }
} else {
    echo "   ⚠️  Aucun template configuré\n";
}

echo "\n";

// Test 8: Résumé et conseils
echo "8️⃣  Résumé et conseils d'utilisation...\n";
echo "   🎯 Points clés:\n";
echo "      • Le formatage est automatique lors de l'envoi\n";
echo "      • Le code pays +221 est ajouté si manquant\n";
echo "      • Tous les caractères non numériques sont supprimés\n";
echo "      • Les numéros internationaux sont préservés\n";
echo "\n";
echo "   💡 Conseils pour les utilisateurs:\n";
echo "      • Saisir les numéros au format international (+221...)\n";
echo "      • Vérifier les numéros avant validation\n";
echo "      • Tester l'envoi avec php artisan ultramsg:test --send-test\n";
echo "      • Surveiller les logs en cas de problème\n";

echo "\n✅ Test de formatage terminé!\n";
echo "📖 Documentation complète: ./GESTION_NUMEROS_TELEPHONE.md\n";
