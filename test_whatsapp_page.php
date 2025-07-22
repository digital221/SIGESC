<?php
/**
 * Script de test pour vérifier que la page WhatsApp fonctionne correctement
 */

require_once __DIR__ . '/vendor/autoload.php';

// Charger l'application Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🌐 Test de la Page WhatsApp Settings\n";
echo "===================================\n\n";

// Test 1: Vérifier que les routes existent
echo "1️⃣  Vérification des routes...\n";

try {
    $routes = \Route::getRoutes();
    $whatsapp_routes = [];
    
    foreach ($routes as $route) {
        if (str_contains($route->uri(), 'whatsapp')) {
            $whatsapp_routes[] = [
                'method' => implode('|', $route->methods()),
                'uri' => $route->uri(),
                'name' => $route->getName(),
                'action' => $route->getActionName()
            ];
        }
    }
    
    if (count($whatsapp_routes) > 0) {
        echo "   ✅ Routes WhatsApp trouvées (" . count($whatsapp_routes) . "):\n";
        foreach ($whatsapp_routes as $route) {
            echo "      - {$route['method']} /{$route['uri']} -> {$route['action']}\n";
        }
    } else {
        echo "   ❌ Aucune route WhatsApp trouvée\n";
    }
} catch (Exception $e) {
    echo "   ❌ Erreur lors de la vérification des routes: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 2: Vérifier que le contrôleur existe et a les bonnes méthodes
echo "2️⃣  Vérification du contrôleur...\n";

try {
    $controller_class = 'App\Http\Controllers\SettingController';
    
    if (class_exists($controller_class)) {
        echo "   ✅ Contrôleur SettingController existe\n";
        
        $methods = ['whatsapp', 'updateWhatsApp', 'testWhatsApp'];
        foreach ($methods as $method) {
            if (method_exists($controller_class, $method)) {
                echo "   ✅ Méthode {$method} existe\n";
            } else {
                echo "   ❌ Méthode {$method} manquante\n";
            }
        }
    } else {
        echo "   ❌ Contrôleur SettingController n'existe pas\n";
    }
} catch (Exception $e) {
    echo "   ❌ Erreur lors de la vérification du contrôleur: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 3: Vérifier que la vue existe
echo "3️⃣  Vérification de la vue...\n";

$view_path = resource_path('views/settings/whatsapp.blade.php');
if (file_exists($view_path)) {
    echo "   ✅ Vue whatsapp.blade.php existe\n";
    
    // Vérifier le contenu de la vue
    $view_content = file_get_contents($view_path);
    
    $required_elements = [
        'instance_id' => 'name="instance_id"',
        'token' => 'name="token"',
        'base_url' => 'name="base_url"',
        'timeout' => 'name="timeout"',
        'priority' => 'name="priority"',
        'notifications_enabled' => 'name="notifications_enabled"',
        'debug_mode' => 'name="debug_mode"'
    ];
    
    foreach ($required_elements as $element => $search) {
        if (strpos($view_content, $search) !== false) {
            echo "   ✅ Champ {$element} présent dans la vue\n";
        } else {
            echo "   ❌ Champ {$element} manquant dans la vue\n";
        }
    }
} else {
    echo "   ❌ Vue whatsapp.blade.php n'existe pas\n";
}

echo "\n";

// Test 4: Vérifier la configuration
echo "4️⃣  Test de configuration final...\n";

$config_ok = true;
$required_configs = [
    'ultramsg.instance_id',
    'ultramsg.token',
    'ultramsg.base_url',
    'ultramsg.timeout',
    'ultramsg.priority'
];

foreach ($required_configs as $config_key) {
    $value = config($config_key);
    if ($value) {
        echo "   ✅ {$config_key}: configuré\n";
    } else {
        echo "   ❌ {$config_key}: non configuré\n";
        $config_ok = false;
    }
}

echo "\n";

// Test 5: Résumé
echo "5️⃣  Résumé...\n";

if ($config_ok) {
    echo "   🎉 La page WhatsApp est PRÊTE!\n";
    echo "   🌐 URL: http://localhost:8000/settings/whatsapp\n";
    echo "   📝 Note: Vous devez être connecté pour accéder à la page\n";
} else {
    echo "   ⚠️  La page WhatsApp a des problèmes de configuration\n";
}

echo "\n";

// Test 6: Test de rendu de la vue (simulation)
echo "6️⃣  Test de rendu de la vue...\n";

try {
    // Simuler les données que la vue recevrait
    $view_data = [
        'title' => 'Configuration WhatsApp',
        'config' => config('ultramsg')
    ];
    
    // Essayer de compiler la vue
    $view = view('settings.whatsapp', $view_data);
    echo "   ✅ Vue compilée avec succès\n";
    
    // Vérifier que la vue contient les éléments essentiels
    $rendered = $view->render();
    
    if (strpos($rendered, 'Configuration UltraMsg') !== false) {
        echo "   ✅ Titre de la page présent\n";
    } else {
        echo "   ❌ Titre de la page manquant\n";
    }
    
    if (strpos($rendered, 'form') !== false) {
        echo "   ✅ Formulaire présent\n";
    } else {
        echo "   ❌ Formulaire manquant\n";
    }
    
} catch (Exception $e) {
    echo "   ❌ Erreur lors du rendu de la vue: " . $e->getMessage() . "\n";
}

echo "\n✅ Test de la page terminé!\n";
