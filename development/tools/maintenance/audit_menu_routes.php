<?php

/**
 * Script d'audit des routes du menu SIGESC
 * Vérifie la cohérence entre verticalMenu.json et les routes Laravel
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Route;

// Charger le fichier de menu
$menuPath = __DIR__ . '/resources/menu/verticalMenu.json';
$menuContent = file_get_contents($menuPath);
$menuData = json_decode($menuContent, true);

if (!$menuData || !isset($menuData['menu'])) {
    die("❌ Erreur: Impossible de charger le fichier menu\n");
}

echo "🔍 AUDIT DES ROUTES DU MENU SIGESC\n";
echo "==================================\n\n";

// Obtenir toutes les routes Laravel (simulation basée sur l'output précédent)
$laravelRoutes = [
    // Dashboard
    'dashboard' => '/dashboard',
    
    // Citizens
    'citizens.index' => '/citizens',
    'citizens.create' => '/citizens/create',
    'citizens.show' => '/citizens/{citizen}',
    'citizens.edit' => '/citizens/{citizen}/edit',
    'citizens.expired-passports' => '/citizens/expired-passports',
    
    // Consular Cards
    'consular-cards.index' => '/consular-cards',
    'consular-cards.create' => '/consular-cards/create',
    'consular-cards.dashboard' => '/consular-cards/dashboard',
    'consular-cards.pending' => '/consular-cards/status/pending',
    'card-templates.index' => '/card-templates',
    
    // Passports
    'passports.index' => '/passports',
    'passports.create' => '/passports/create',
    'passports.dashboard' => '/passports/dashboard',
    'passports.passport' => '/passports/type/passport',
    'passports.national_id' => '/passports/type/national_id',
    
    // Civil Status
    'civil-status.dashboard' => '/civil-status/dashboard',
    'civil-status.births' => '/civil-status/births',
    'civil-status.marriages' => '/civil-status/marriages',
    'civil-status.deaths' => '/civil-status/deaths',
    'civil-status.recognitions' => '/civil-status/recognitions',
    'civil-status.corrections' => '/civil-status/corrections',
    'civil-status.late-declarations' => '/civil-status/late-declarations',
    'civil-status.transcriptions' => '/civil-status/transcriptions',
    'civil-status.extracts' => '/civil-status/extracts',
    
    // Visas
    'visas.index' => '/visas',
    'visas.create' => '/visas/create',
    'visas.dashboard' => '/visas/dashboard',
    'visas.pending' => '/visas/pending',
    
    // Legalizations
    'legalizations.index' => '/legalizations',
    'legalizations.create' => '/legalizations/create',
    'legalizations.dashboard' => '/legalizations/dashboard',
    'notarial-acts.index' => '/notarial-acts',
    
    // Consular Certificates
    'consular-certificates.index' => '/consular-certificates',
    'consular-certificates.create' => '/consular-certificates/create',
    'consular-certificates.dashboard' => '/consular-certificates/dashboard',
    'consular-certificates.residence' => '/consular-certificates/type/residence',
    'consular-certificates.life' => '/consular-certificates/type/life',
    'consular-certificates.celibacy' => '/consular-certificates/type/celibacy',
    'consular-certificates.nationality' => '/consular-certificates/type/nationality',
    'consular-certificates.custom' => '/consular-certificates/type/custom',
    
    // Elections
    'elections.index' => '/elections',
    'elections.dashboard' => '/elections/dashboard',
    'elections.voters' => '/elections/voters',
    'elections.stations' => '/elections/stations',
    'elections.candidates' => '/elections/candidates',
    'elections.results' => '/elections/results',
    'elections.observers' => '/elections/observers',
    
    // Social Affairs
    'social-affairs.index' => '/social-affairs',
    'social-affairs.create' => '/social-affairs/create',
    'social-affairs.dashboard' => '/social-affairs/dashboard',
    
    // Appointments
    'appointments.index' => '/appointments',
    'appointments.create' => '/appointments/create',
    'appointments.dashboard' => '/appointments/dashboard',
    
    // Document Management
    'document-management.index' => '/document-management',
    'document-management.create' => '/document-management/create',
    'document-management.dashboard' => '/document-management/dashboard',
    'document-management.upload' => '/document-management/upload',
    'document-management.categories' => '/document-management/categories',
    'document-management.archives' => '/document-management/archives',
    'document-management.shared' => '/document-management/shared',
    
    // Reports
    'reports.index' => '/reports',
    'reports.dashboard' => '/reports/dashboard',
    'reports.citizens' => '/reports/citizens',
    'reports.cards' => '/reports/cards',
    
    // Notifications
    'notifications.index' => '/notifications',
    'notifications.dashboard' => '/notifications/dashboard',
    
    // Printing
    'printing.jobs' => '/printing/jobs',
    'printing.printers' => '/printing/printers',
    
    // Users
    'users.index' => '/users',
    'users.create' => '/users/create',
    
    // Settings
    'settings.index' => '/settings',
    
    // Profile
    'profile.edit' => '/profile',
];

$errors = [];
$warnings = [];
$success = [];

function auditMenuItem($item, $laravelRoutes, &$errors, &$warnings, &$success, $parentName = '') {
    if (isset($item['menuHeader'])) {
        return; // Skip headers
    }
    
    $name = $parentName ? "$parentName > {$item['name']}" : $item['name'];
    
    if (isset($item['url']) && isset($item['slug'])) {
        $menuUrl = $item['url'];
        $menuSlug = $item['slug'];
        
        // Skip external URLs
        if (strpos($menuUrl, 'http') === 0) {
            $success[] = "✅ $name: URL externe ($menuUrl)";
            return;
        }
        
        // Check if slug exists in Laravel routes
        if (isset($laravelRoutes[$menuSlug])) {
            $expectedUrl = $laravelRoutes[$menuSlug];
            if ($menuUrl === $expectedUrl) {
                $success[] = "✅ $name: URL correcte ($menuUrl)";
            } else {
                $errors[] = "❌ $name: URL incorrecte. Menu: '$menuUrl', Attendue: '$expectedUrl', Slug: '$menuSlug'";
            }
        } else {
            $warnings[] = "⚠️  $name: Slug '$menuSlug' non trouvé dans les routes Laravel (URL: $menuUrl)";
        }
    }
    
    // Process submenu
    if (isset($item['submenu'])) {
        foreach ($item['submenu'] as $subitem) {
            auditMenuItem($subitem, $laravelRoutes, $errors, $warnings, $success, $name);
        }
    }
}

// Audit all menu items
foreach ($menuData['menu'] as $menuItem) {
    auditMenuItem($menuItem, $laravelRoutes, $errors, $warnings, $success);
}

// Display results
echo "📊 RÉSULTATS DE L'AUDIT\n";
echo "======================\n\n";

if (!empty($errors)) {
    echo "🚨 ERREURS CRITIQUES (" . count($errors) . "):\n";
    foreach ($errors as $error) {
        echo "$error\n";
    }
    echo "\n";
}

if (!empty($warnings)) {
    echo "⚠️  AVERTISSEMENTS (" . count($warnings) . "):\n";
    foreach ($warnings as $warning) {
        echo "$warning\n";
    }
    echo "\n";
}

echo "✅ ROUTES CORRECTES (" . count($success) . "):\n";
foreach ($success as $successMsg) {
    echo "$successMsg\n";
}

echo "\n📈 STATISTIQUES:\n";
echo "- Total vérifié: " . (count($errors) + count($warnings) + count($success)) . "\n";
echo "- Erreurs: " . count($errors) . "\n";
echo "- Avertissements: " . count($warnings) . "\n";
echo "- Succès: " . count($success) . "\n";

if (count($errors) > 0) {
    echo "\n🔧 CORRECTIONS NÉCESSAIRES:\n";
    echo "Les erreurs critiques doivent être corrigées dans resources/menu/verticalMenu.json\n";
}

echo "\n✅ Audit terminé!\n";
