<?php
/**
 * Script d'installation du système d'historique des connexions
 * pour l'application SENID
 */

require __DIR__.'/vendor/autoload.php';
require __DIR__.'/bootstrap/app.php';

use App\Models\LoginHistory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Console\Output\ConsoleOutput;

$output = new ConsoleOutput();
$output->writeln("\n🔒 Installation du système d'historique des connexions pour SENID\n");
$output->writeln("=======================================================\n");

// Vérifier si la table login_history existe déjà
$output->writeln("1. Vérification de la structure de la base de données...");

try {
    if (!Schema::hasTable('login_history')) {
        $output->writeln("   ➡️ Création de la table login_history...");

        Schema::create('login_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('device_type')->nullable(); // 'desktop', 'mobile', 'tablet'
            $table->string('browser')->nullable();
            $table->string('platform')->nullable();
            $table->string('location')->nullable();
            $table->string('status')->default('success'); // 'success', 'failed', 'logout'
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });

        $output->writeln("   ✅ Table login_history créée avec succès.");
    } else {
        $output->writeln("   ✅ Table login_history existe déjà.");
        
        // Vérifier si la structure de la table est correcte
        if (!Schema::hasColumn('login_history', 'ip_address') || !Schema::hasColumn('login_history', 'user_agent')) {
            $output->writeln("   ⚠️ La structure de la table login_history semble incorrecte. Recréation nécessaire.");
            $output->writeln("   ➡️ Suppression de la table login_history existante...");
            
            Schema::dropIfExists('login_history');
            
            $output->writeln("   ➡️ Recréation de la table login_history...");
            Schema::create('login_history', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent')->nullable();
                $table->string('device_type')->nullable();
                $table->string('browser')->nullable();
                $table->string('platform')->nullable();
                $table->string('location')->nullable();
                $table->string('status')->default('success');
                $table->boolean('is_current')->default(false);
                $table->timestamps();
            });
            
            $output->writeln("   ✅ Table login_history recréée avec succès.");
        }
    }
} catch (\Exception $e) {
    $output->writeln("   ❌ Erreur lors de la création de la table: " . $e->getMessage());
    exit(1);
}

// Vérifier l'installation de la dépendance jenssegers/agent
$output->writeln("\n2. Vérification de la dépendance jenssegers/agent...");

try {
    $composerJson = json_decode(file_get_contents(__DIR__ . '/composer.json'), true);
    $hasAgent = false;
    
    if (isset($composerJson['require']) && isset($composerJson['require']['jenssegers/agent'])) {
        $hasAgent = true;
        $output->writeln("   ✅ jenssegers/agent est déjà installé dans composer.json.");
    } else {
        $output->writeln("   ⚠️ jenssegers/agent n'est pas présent dans composer.json.");
        $output->writeln("   ⚠️ Veuillez l'installer manuellement avec la commande:");
        $output->writeln("   composer require jenssegers/agent");
    }
} catch (\Exception $e) {
    $output->writeln("   ❌ Erreur lors de la vérification des dépendances: " . $e->getMessage());
}

// Vérification des fichiers du système
$output->writeln("\n3. Vérification des fichiers nécessaires...");
$allFilesExist = true;

$files = [
    'app/Models/LoginHistory.php' => 'Modèle LoginHistory',
    'app/Services/UserLoginService.php' => 'Service UserLoginService',
    'app/Listeners/LogSuccessfulLogin.php' => 'Listener LogSuccessfulLogin',
    'app/Listeners/LogSuccessfulLogout.php' => 'Listener LogSuccessfulLogout',
    'app/Listeners/LogFailedLogin.php' => 'Listener LogFailedLogin',
];

foreach ($files as $file => $description) {
    if (file_exists(__DIR__ . '/' . $file)) {
        $output->writeln("   ✅ {$description} existe.");
    } else {
        $output->writeln("   ❌ {$description} est manquant.");
        $allFilesExist = false;
    }
}

if (!$allFilesExist) {
    $output->writeln("\n   ⚠️ Certains fichiers sont manquants. Veuillez consulter la documentation.");
}

// Vérifier l'enregistrement des événements dans EventServiceProvider
$output->writeln("\n4. Vérification de l'EventServiceProvider...");

try {
    $eventServiceProviderPath = __DIR__ . '/app/Providers/EventServiceProvider.php';
    $content = file_get_contents($eventServiceProviderPath);
    
    if (strpos($content, 'LogSuccessfulLogin') !== false && 
        strpos($content, 'LogSuccessfulLogout') !== false && 
        strpos($content, 'LogFailedLogin') !== false) {
        $output->writeln("   ✅ Les listeners sont correctement enregistrés dans EventServiceProvider.");
    } else {
        $output->writeln("   ⚠️ Les listeners ne semblent pas être correctement enregistrés dans EventServiceProvider.");
        $output->writeln("   ⚠️ Veuillez vérifier manuellement le fichier app/Providers/EventServiceProvider.php");
    }
} catch (\Exception $e) {
    $output->writeln("   ❌ Erreur lors de la vérification de EventServiceProvider: " . $e->getMessage());
}

// Vider les caches
$output->writeln("\n5. Nettoyage des caches...");
try {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    $output->writeln("   ✅ Les caches ont été vidés avec succès.");
} catch (\Exception $e) {
    $output->writeln("   ⚠️ Erreur lors du vidage des caches: " . $e->getMessage());
    $output->writeln("   ⚠️ Exécutez manuellement les commandes suivantes:");
    $output->writeln("   php artisan cache:clear");
    $output->writeln("   php artisan config:clear");
    $output->writeln("   php artisan view:clear");
}

// Créer une entrée d'historique pour l'utilisateur actuel
$output->writeln("\n6. Création d'un exemple d'historique de connexion...");
try {
    // Récupérer l'utilisateur admin
    $user = DB::table('users')->where('email', 'admin@senid.local')->first();

    if ($user) {
        // Créer un exemple d'entrée d'historique
        DB::table('login_history')->insert([
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko)',
            'device_type' => 'desktop',
            'browser' => 'Safari',
            'platform' => 'macOS',
            'location' => 'Dakar, SN',
            'status' => 'success',
            'is_current' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Créer une seconde entrée d'historique (terminée)
        DB::table('login_history')->insert([
            'user_id' => $user->id,
            'ip_address' => '192.168.1.1',
            'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X)',
            'device_type' => 'mobile',
            'browser' => 'Safari Mobile',
            'platform' => 'iOS',
            'location' => 'Paris, FR',
            'status' => 'logout',
            'is_current' => false,
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1)
        ]);

        $output->writeln("   ✅ Exemples d'historique de connexion créés pour l'utilisateur admin.");
    } else {
        $output->writeln("   ⚠️ Utilisateur admin non trouvé. Impossible de créer des exemples d'historique.");
    }
} catch (\Exception $e) {
    $output->writeln("   ❌ Erreur lors de la création des exemples d'historique: " . $e->getMessage());
}

// Résumé final
$output->writeln("\n✅ Installation du système d'historique des connexions terminée.\n");
$output->writeln("Pour voir l'historique des connexions, déconnectez-vous puis");
$output->writeln("reconnectez-vous à l'application et consultez votre profil.\n");
$output->writeln("Remarque: Pour obtenir des localisations précises basées sur l'IP,");
$output->writeln("vérifiez que votre application a accès à l'API ipinfo.io.\n");
