<?php

echo "🔍 SENID - Vérification des erreurs de l'application\n";
echo "=" . str_repeat("=", 50) . "\n\n";

// 1. Vérification des contrôleurs manquants
echo "1. 📁 Vérification des contrôleurs...\n";
$controllers = [
    'CitizenController',
    'ConsularCardController',
    'DashboardController',
    'DocumentController',
    'NotificationController',
    'PrintJobController',
    'ReportController',
    'SettingController',
    'UserController',
    'ActivityLogController',
    'CardTemplateController',
    'PrinterController',
    'PrintJobItemController',
    'LanguageController',
    'TranslationController'
];

foreach ($controllers as $controller) {
    $path = "app/Http/Controllers/{$controller}.php";
    if (file_exists($path)) {
        echo "   ✅ {$controller}\n";
    } else {
        echo "   ❌ {$controller} - MANQUANT\n";
    }
}

// 2. Vérification des modèles
echo "\n2. 📊 Vérification des modèles...\n";
$models = [
    'User',
    'Citizen',
    'ConsularCard',
    'Document',
    'Notification',
    'PrintJob',
    'ActivityLog'
];

foreach ($models as $model) {
    $path = "app/Models/{$model}.php";
    if (file_exists($path)) {
        echo "   ✅ {$model}\n";
    } else {
        echo "   ❌ {$model} - MANQUANT\n";
    }
}

// 3. Vérification des vues principales
echo "\n3. 🎨 Vérification des vues principales...\n";
$views = [
    'dashboard.blade.php',
    'citizens/index.blade.php',
    'citizens/create.blade.php',
    'consular-cards/index.blade.php',
    'reports/index.blade.php',
    'settings/index.blade.php',
    'profile/edit.blade.php'
];

foreach ($views as $view) {
    $path = "resources/views/{$view}";
    if (file_exists($path)) {
        echo "   ✅ {$view}\n";
    } else {
        echo "   ❌ {$view} - MANQUANT\n";
    }
}

// 4. Vérification des migrations
echo "\n4. 🗄️ Vérification des migrations...\n";
$migrations = glob('database/migrations/*.php');
echo "   📊 " . count($migrations) . " migrations trouvées\n";

// 5. Vérification de la base de données
echo "\n5. 💾 Vérification de la base de données...\n";
if (file_exists('database/database.sqlite')) {
    echo "   ✅ Base de données SQLite trouvée\n";

    // Vérification des tables
    try {
        $pdo = new PDO('sqlite:database/database.sqlite');
        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
        echo "   📊 " . count($tables) . " tables trouvées: " . implode(', ', $tables) . "\n";
    } catch (Exception $e) {
        echo "   ❌ Erreur de connexion à la base de données: " . $e->getMessage() . "\n";
    }
} else {
    echo "   ❌ Base de données SQLite non trouvée\n";
}

// 6. Vérification des assets
echo "\n6. 🎯 Vérification des assets...\n";
$assets = [
    'public/assets/img/logosn.png',
    'public/assets/vendor/libs/select2/select2.css',
    'public/assets/vendor/libs/jquery/jquery.js',
    'public/assets/css/demo.css'
];

foreach ($assets as $asset) {
    if (file_exists($asset)) {
        echo "   ✅ " . basename($asset) . "\n";
    } else {
        echo "   ❌ " . basename($asset) . " - MANQUANT\n";
    }
}

// 7. Vérification des logs d'erreurs
echo "\n7. 📋 Vérification des logs récents...\n";
if (file_exists('storage/logs/laravel.log')) {
    $logContent = file_get_contents('storage/logs/laravel.log');
    $errorCount = substr_count($logContent, '[ERROR]');
    $criticalCount = substr_count($logContent, '[CRITICAL]');

    echo "   📊 Erreurs trouvées: {$errorCount} ERROR, {$criticalCount} CRITICAL\n";

    if ($errorCount > 0 || $criticalCount > 0) {
        echo "   ⚠️  Vérifiez storage/logs/laravel.log pour plus de détails\n";
    }
} else {
    echo "   ✅ Aucun fichier de log trouvé\n";
}

// 8. Vérification des permissions
echo "\n8. 🔐 Vérification des permissions...\n";
$directories = [
    'storage/app',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs'
];

foreach ($directories as $dir) {
    if (is_writable($dir)) {
        echo "   ✅ {$dir} - Écriture autorisée\n";
    } else {
        echo "   ❌ {$dir} - Pas d'écriture\n";
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "✅ Vérification terminée !\n";
echo "💡 Pour corriger les erreurs, consultez la documentation Laravel.\n";
