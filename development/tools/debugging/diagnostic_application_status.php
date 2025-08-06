<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use App\Models\User;
use App\Models\ConsularCard;
use App\Models\CardTemplate;
use App\Models\Citizen;
use jeremykenedy\LaravelRoles\Models\Permission;
use jeremykenedy\LaravelRoles\Models\Role;

// Initialiser Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔍 DIAGNOSTIC COMPLET DE L'APPLICATION SENID\n";
echo "============================================\n\n";

$results = [];

/**
 * Fonction helper pour les vérifications
 */
function checkStatus($category, $item, $checkFunction) {
    global $results;
    
    echo "📋 {$category} - {$item}... ";
    
    try {
        $result = $checkFunction();
        if ($result['status']) {
            echo "✅ " . $result['message'] . "\n";
            $results[$category][$item] = ['status' => 'OK', 'details' => $result['message']];
        } else {
            echo "⚠️  " . $result['message'] . "\n";
            $results[$category][$item] = ['status' => 'WARNING', 'details' => $result['message']];
        }
    } catch (Exception $e) {
        echo "❌ ERREUR: " . $e->getMessage() . "\n";
        $results[$category][$item] = ['status' => 'ERROR', 'details' => $e->getMessage()];
    }
}

// 1. VÉRIFICATIONS BASE DE DONNÉES
echo "🗄️  BASE DE DONNÉES\n";
echo str_repeat("-", 30) . "\n";

checkStatus("Database", "Connexion", function() {
    try {
        \DB::connection()->getPdo();
        return ['status' => true, 'message' => 'Connexion active'];
    } catch (Exception $e) {
        return ['status' => false, 'message' => 'Connexion échouée'];
    }
});

checkStatus("Database", "Users", function() {
    $count = User::count();
    return ['status' => true, 'message' => "{$count} utilisateurs"];
});

checkStatus("Database", "Citizens", function() {
    $count = Citizen::count();
    $active = Citizen::where('is_active', true)->count();
    return ['status' => true, 'message' => "{$count} citoyens ({$active} actifs)"];
});

checkStatus("Database", "Consular Cards", function() {
    $count = ConsularCard::count();
    $pending = ConsularCard::where('status', 'submitted')->count();
    $approved = ConsularCard::where('status', 'approved')->count();
    return ['status' => true, 'message' => "{$count} cartes ({$pending} en attente, {$approved} approuvées)"];
});

checkStatus("Database", "Card Templates", function() {
    $count = CardTemplate::count();
    $active = CardTemplate::where('is_active', true)->count();
    return ['status' => true, 'message' => "{$count} templates ({$active} actifs)"];
});

// 2. VÉRIFICATIONS SYSTÈME DE RÔLES ET PERMISSIONS
echo "\n👥 RÔLES ET PERMISSIONS\n";
echo str_repeat("-", 30) . "\n";

checkStatus("Permissions", "Roles", function() {
    $count = Role::count();
    $roles = Role::pluck('name')->toArray();
    return ['status' => true, 'message' => "{$count} rôles: " . implode(', ', $roles)];
});

checkStatus("Permissions", "Permissions", function() {
    $count = Permission::count();
    return ['status' => true, 'message' => "{$count} permissions définies"];
});

// 3. VÉRIFICATIONS FONCTIONNALITÉS PRINCIPALES
echo "\n🚀 FONCTIONNALITÉS PRINCIPALES\n";
echo str_repeat("-", 30) . "\n";

checkStatus("Features", "Notifications WhatsApp", function() {
    $configExists = config('ultramsg.instance_id') !== null;
    $serviceExists = class_exists('App\Services\WhatsAppService');
    if ($configExists && $serviceExists) {
        return ['status' => true, 'message' => 'Configuration et service OK'];
    }
    return ['status' => false, 'message' => 'Configuration ou service manquant'];
});

checkStatus("Features", "Card Status Updates", function() {
    $controllerExists = class_exists('App\Http\Controllers\ConsularCardController');
    $hasUpdateMethod = method_exists('App\Http\Controllers\ConsularCardController', 'update');
    if ($controllerExists && $hasUpdateMethod) {
        return ['status' => true, 'message' => 'Contrôleur et méthodes OK'];
    }
    return ['status' => false, 'message' => 'Contrôleur ou méthodes manquants'];
});

checkStatus("Features", "File Upload System", function() {
    $requestExists = class_exists('App\Http\Requests\StoreCardTemplateRequest');
    $controllerExists = class_exists('App\Http\Controllers\CardTemplateController');
    if ($requestExists && $controllerExists) {
        return ['status' => true, 'message' => 'Système upload complet'];
    }
    return ['status' => false, 'message' => 'Composants upload manquants'];
});

checkStatus("Features", "Citizen Status Management", function() {
    $hasToggleMethod = method_exists('App\Http\Controllers\CitizenController', 'toggleStatus');
    if ($hasToggleMethod) {
        return ['status' => true, 'message' => 'Gestion statut citoyens OK'];
    }
    return ['status' => false, 'message' => 'Méthode toggleStatus manquante'];
});

// 4. VÉRIFICATIONS INTERFACE UTILISATEUR
echo "\n🎨 INTERFACE UTILISATEUR\n";
echo str_repeat("-", 30) . "\n";

checkStatus("UI", "Card Templates Views", function() {
    $views = ['index', 'create', 'show', 'edit'];
    $existing = 0;
    foreach ($views as $view) {
        if (file_exists(resource_path("views/card-templates/{$view}.blade.php"))) {
            $existing++;
        }
    }
    return ['status' => $existing === 4, 'message' => "{$existing}/4 vues templates"];
});

checkStatus("UI", "Consular Cards Views", function() {
    $showView = file_exists(resource_path('views/consular-cards/show.blade.php'));
    if ($showView) {
        $content = file_get_contents(resource_path('views/consular-cards/show.blade.php'));
        $hasModal = str_contains($content, 'modal') && str_contains($content, 'updatePageContent');
        return ['status' => $hasModal, 'message' => $hasModal ? 'Modal et JS dynamique OK' : 'Modal ou JS manquant'];
    }
    return ['status' => false, 'message' => 'Vue show manquante'];
});

// 5. VÉRIFICATIONS CONFIGURATION
echo "\n⚙️  CONFIGURATION\n";
echo str_repeat("-", 30) . "\n";

checkStatus("Config", "Storage", function() {
    $publicDisk = \Storage::disk('public');
    $templatesPath = $publicDisk->exists('templates');
    return ['status' => true, 'message' => 'Disque public OK' . ($templatesPath ? ', dossier templates existe' : ', dossier templates à créer')];
});

checkStatus("Config", "Environment", function() {
    $env = app()->environment();
    $debug = config('app.debug');
    return ['status' => true, 'message' => "Env: {$env}, Debug: " . ($debug ? 'ON' : 'OFF')];
});

checkStatus("Config", "Database Config", function() {
    $driver = config('database.default');
    $host = config('database.connections.' . $driver . '.host');
    $database = config('database.connections.' . $driver . '.database');
    return ['status' => true, 'message' => "Driver: {$driver}, Host: {$host}, DB: {$database}"];
});

// 6. VÉRIFICATIONS SÉCURITÉ
echo "\n🔒 SÉCURITÉ\n";
echo str_repeat("-", 30) . "\n";

checkStatus("Security", "CSRF Protection", function() {
    $csrfEnabled = config('session.driver') !== null;
    return ['status' => $csrfEnabled, 'message' => $csrfEnabled ? 'CSRF activé' : 'CSRF désactivé'];
});

checkStatus("Security", "File Upload Validation", function() {
    $request = new \App\Http\Requests\StoreCardTemplateRequest();
    $rules = $request->rules();
    $hasMaxRule = isset($rules['front_template']) && 
                  (is_array($rules['front_template']) ? in_array('max:2048', $rules['front_template']) : str_contains($rules['front_template'], 'max:2048'));
    return ['status' => $hasMaxRule, 'message' => $hasMaxRule ? 'Limite 2MB active' : 'Limite 2MB manquante'];
});

// 7. RÉSUMÉ FINAL
echo "\n" . str_repeat("=", 50) . "\n";
echo "📊 RÉSUMÉ DE L'ÉTAT DE L'APPLICATION\n";
echo str_repeat("=", 50) . "\n";

$totalChecks = 0;
$okChecks = 0;
$warningChecks = 0;
$errorChecks = 0;

foreach ($results as $category => $items) {
    echo "\n🔹 {$category}:\n";
    foreach ($items as $item => $result) {
        $totalChecks++;
        $icon = '✅';
        if ($result['status'] === 'OK') {
            $okChecks++;
        } elseif ($result['status'] === 'WARNING') {
            $warningChecks++;
            $icon = '⚠️ ';
        } else {
            $errorChecks++;
            $icon = '❌';
        }
        echo "  {$icon} {$item}: {$result['details']}\n";
    }
}

$percentage = $totalChecks > 0 ? round(($okChecks / $totalChecks) * 100, 1) : 0;

echo "\n" . str_repeat("-", 50) . "\n";
echo "🎯 SCORE GLOBAL: {$okChecks}/{$totalChecks} ({$percentage}%)\n";
echo "⚠️  Avertissements: {$warningChecks}\n";
echo "❌ Erreurs: {$errorChecks}\n";

if ($percentage >= 90) {
    echo "\n🚀 EXCELLENT! L'application est en très bon état.\n";
} elseif ($percentage >= 75) {
    echo "\n✅ BON! L'application fonctionne bien avec quelques points d'attention.\n";
} elseif ($percentage >= 50) {
    echo "\n⚠️  MOYEN. Certaines fonctionnalités nécessitent des corrections.\n";
} else {
    echo "\n❌ CRITIQUE. L'application nécessite des corrections importantes.\n";
}

echo "\n📋 PROCHAINES ACTIONS RECOMMANDÉES:\n";
if ($errorChecks > 0) {
    echo "1. Corriger les erreurs critiques identifiées\n";
}
if ($warningChecks > 0) {
    echo "2. Examiner et résoudre les avertissements\n";
}
echo "3. Tester les fonctionnalités principales dans le navigateur\n";
echo "4. Vérifier les logs d'erreurs Laravel\n";
echo "5. Effectuer des tests d'intégration complets\n";

echo "\n🌐 URLS PRINCIPALES À TESTER:\n";
echo "- http://127.0.0.1:8000/citizens (Gestion citoyens)\n";
echo "- http://127.0.0.1:8000/consular-cards (Cartes consulaires)\n";
echo "- http://127.0.0.1:8000/card-templates (Templates de cartes)\n";
echo "- http://127.0.0.1:8000/admin (Administration)\n";

echo "\n✨ Diagnostic terminé!\n";
