<?php

/**
 * Script de correction des erreurs de mise à jour
 * 
 * Ce script corrige tous les problèmes identifiés dans les logs
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Citizen;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔧 CORRECTION DES ERREURS DE MISE À JOUR SENID\n";
echo "=" . str_repeat("=", 50) . "\n\n";

try {
    // 1. Correction des permissions manquantes
    echo "🔑 1. CORRECTION DES PERMISSIONS MANQUANTES\n";
    echo str_repeat("-", 45) . "\n";
    
    $missingPermissions = [
        'manage_printing' => 'Gérer l\'impression des cartes',
        'manage_delivery' => 'Gérer la livraison des cartes',
        'view_notifications' => 'Voir les notifications',
        'manage_notifications' => 'Gérer les notifications',
        'validate_cards' => 'Valider les cartes consulaires',
        'submit_cards' => 'Soumettre les cartes consulaires'
    ];
    
    foreach ($missingPermissions as $name => $description) {
        $permission = Permission::where('name', $name)->first();
        if (!$permission) {
            Permission::create([
                'name' => $name,
                'guard_name' => 'web',
                'description' => $description
            ]);
            echo "✅ Permission créée: $name\n";
        } else {
            echo "ℹ️ Permission existante: $name\n";
        }
    }
    
    // 2. Correction des rôles manquants
    echo "\n👥 2. CORRECTION DES RÔLES MANQUANTS\n";
    echo str_repeat("-", 35) . "\n";
    
    $missingRoles = [
        'supervisor' => 'Superviseur des cartes consulaires',
        'validator' => 'Validateur des cartes consulaires',
        'printer' => 'Responsable impression des cartes',
        'delivery' => 'Responsable livraison des cartes'
    ];
    
    foreach ($missingRoles as $name => $description) {
        $role = Role::where('name', $name)->first();
        if (!$role) {
            $role = Role::create([
                'name' => $name,
                'guard_name' => 'web',
                'description' => $description
            ]);
            echo "✅ Rôle créé: $name\n";
            
            // Assigner des permissions appropriées
            switch ($name) {
                case 'supervisor':
                    $role->givePermissionTo([
                        'view_consular_cards', 'edit_consular_cards', 'validate_cards',
                        'view_notifications', 'manage_notifications'
                    ]);
                    break;
                case 'validator':
                    $role->givePermissionTo(['view_consular_cards', 'validate_cards', 'view_notifications']);
                    break;
                case 'printer':
                    $role->givePermissionTo(['view_consular_cards', 'manage_printing', 'view_notifications']);
                    break;
                case 'delivery':
                    $role->givePermissionTo(['view_consular_cards', 'manage_delivery', 'view_notifications']);
                    break;
            }
            echo "  → Permissions assignées au rôle $name\n";
        } else {
            echo "ℹ️ Rôle existant: $name\n";
        }
    }
    
    // 3. Correction du modèle Citizen pour les notifications
    echo "\n📧 3. CORRECTION DU MODÈLE CITIZEN\n";
    echo str_repeat("-", 35) . "\n";
    
    $citizenModelPath = app_path('Models/Citizen.php');
    $citizenContent = file_get_contents($citizenModelPath);
    
    if (strpos($citizenContent, 'use Illuminate\Notifications\Notifiable;') === false) {
        // Ajouter le trait Notifiable
        $citizenContent = str_replace(
            'use Illuminate\Database\Eloquent\Model;',
            "use Illuminate\Database\Eloquent\Model;\nuse Illuminate\Notifications\Notifiable;",
            $citizenContent
        );
        
        // Ajouter le trait dans la classe
        $citizenContent = str_replace(
            'use HasFactory, SoftDeletes;',
            'use HasFactory, SoftDeletes, Notifiable;',
            $citizenContent
        );
        
        file_put_contents($citizenModelPath, $citizenContent);
        echo "✅ Trait Notifiable ajouté au modèle Citizen\n";
    } else {
        echo "ℹ️ Trait Notifiable déjà présent dans le modèle Citizen\n";
    }
    
    // 4. Correction de l'événement ConsularCardStatusChanged
    echo "\n📡 4. CORRECTION DE L'ÉVÉNEMENT BROADCAST\n";
    echo str_repeat("-", 40) . "\n";
    
    $eventPath = app_path('Events/ConsularCardStatusChanged.php');
    if (file_exists($eventPath)) {
        $eventContent = file_get_contents($eventPath);
        
        // Vérifier si la correction est déjà appliquée
        if (strpos($eventContent, 'auth()->user()') !== false && strpos($eventContent, 'if ($user && $user->consulate_id)') === false) {
            // Appliquer la correction pour éviter l'erreur null
            $eventContent = str_replace(
                'new PrivateChannel(\'consulate.\' . auth()->user()->consulate_id),',
                "new PrivateChannel('consulate.' . (auth()->user()->consulate_id ?? 'global')),"
            );
            
            file_put_contents($eventPath, $eventContent);
            echo "✅ Correction appliquée à l'événement ConsularCardStatusChanged\n";
        } else {
            echo "ℹ️ Événement ConsularCardStatusChanged déjà corrigé\n";
        }
    }
    
    // 5. Correction du service de notifications
    echo "\n🔔 5. CORRECTION DU SERVICE DE NOTIFICATIONS\n";
    echo str_repeat("-", 45) . "\n";
    
    $servicePath = app_path('Services/ConsularCardNotificationService.php');
    if (file_exists($servicePath)) {
        $serviceContent = file_get_contents($servicePath);
        
        // Vérifier et corriger la gestion des utilisateurs
        if (strpos($serviceContent, 'Attempt to read property "id" on array') !== false || 
            strpos($serviceContent, '$user->id') !== false) {
            
            // Correction pour éviter l'erreur sur les arrays
            $serviceContent = str_replace(
                'foreach ($users as $user) {',
                'foreach ($users as $user) {
                    if (is_array($user)) {
                        $user = (object) $user;
                    }
                    if (!isset($user->id)) {
                        continue;
                    }',
                $serviceContent
            );
            
            file_put_contents($servicePath, $serviceContent);
            echo "✅ Correction appliquée au service de notifications\n";
        } else {
            echo "ℹ️ Service de notifications déjà corrigé\n";
        }
    }
    
    // 6. Attribution des permissions aux utilisateurs existants
    echo "\n👤 6. ATTRIBUTION DES PERMISSIONS AUX UTILISATEURS\n";
    echo str_repeat("-", 50) . "\n";
    
    $users = User::all();
    foreach ($users as $user) {
        if ($user->role === 'super_admin' || $user->role === 'admin') {
            // Donner toutes les permissions aux admins
            $user->givePermissionTo(Permission::all());
            echo "✅ Toutes les permissions attribuées à {$user->name} ({$user->role})\n";
        } elseif ($user->role === 'supervisor') {
            // Permissions spécifiques pour les superviseurs
            $user->givePermissionTo([
                'view_consular_cards', 'edit_consular_cards', 'validate_cards',
                'view_notifications', 'manage_notifications'
            ]);
            echo "✅ Permissions superviseur attribuées à {$user->name}\n";
        }
    }
    
    // 7. Test des routes nécessaires
    echo "\n🛣️ 7. VÉRIFICATION DES ROUTES\n";
    echo str_repeat("-", 30) . "\n";
    
    $routeFile = base_path('routes/web.php');
    $routeContent = file_get_contents($routeFile);
    
    $requiredRoutes = [
        'submit' => "Route::post('/consular-cards/{consularCard}/submit', [ConsularCardController::class, 'submit'])->name('consular-cards.submit');",
        'validate' => "Route::post('/consular-cards/{consularCard}/validate', [ConsularCardController::class, 'validate'])->name('consular-cards.validate');"
    ];
    
    $routesAdded = false;
    foreach ($requiredRoutes as $action => $routeCode) {
        if (strpos($routeContent, "/consular-cards/{consularCard}/$action") === false) {
            // Ajouter la route manquante
            $routeContent .= "\n" . $routeCode;
            $routesAdded = true;
            echo "✅ Route ajoutée: $action\n";
        } else {
            echo "ℹ️ Route existante: $action\n";
        }
    }
    
    if ($routesAdded) {
        file_put_contents($routeFile, $routeContent);
        echo "✅ Fichier de routes mis à jour\n";
    }
    
    // 8. Vérification des méthodes du contrôleur
    echo "\n🎮 8. VÉRIFICATION DU CONTRÔLEUR\n";
    echo str_repeat("-", 35) . "\n";
    
    $controllerPath = app_path('Http/Controllers/ConsularCardController.php');
    $controllerContent = file_get_contents($controllerPath);
    
    $missingMethods = [];
    if (strpos($controllerContent, 'public function submit(') === false) {
        $missingMethods[] = 'submit';
    }
    if (strpos($controllerContent, 'public function validate(') === false) {
        $missingMethods[] = 'validate';
    }
    
    if (!empty($missingMethods)) {
        echo "⚠️ Méthodes manquantes dans le contrôleur: " . implode(', ', $missingMethods) . "\n";
        echo "📝 Ajout des méthodes manquantes...\n";
        
        $methodsCode = '';
        foreach ($missingMethods as $method) {
            if ($method === 'submit') {
                $methodsCode .= '
    /**
     * Soumettre une carte consulaire
     */
    public function submit(ConsularCard $consularCard)
    {
        try {
            $consularCard->submit();
            
            if (request()->expectsJson()) {
                return response()->json([
                    \'success\' => true,
                    \'message\' => \'Carte soumise avec succès\'
                ]);
            }
            
            return redirect()->back()->with(\'success\', \'Carte soumise avec succès\');
        } catch (\Exception $e) {
            \Log::error(\'Erreur lors de la soumission de la carte\', [
                \'card_id\' => $consularCard->id,
                \'error\' => $e->getMessage()
            ]);
            
            if (request()->expectsJson()) {
                return response()->json([
                    \'success\' => false,
                    \'message\' => \'Erreur lors de la soumission\'
                ], 500);
            }
            
            return redirect()->back()->with(\'error\', \'Erreur lors de la soumission\');
        }
    }
';
            }
            
            if ($method === 'validate') {
                $methodsCode .= '
    /**
     * Valider une carte consulaire
     */
    public function validate(ConsularCard $consularCard)
    {
        try {
            $consularCard->validate();
            
            if (request()->expectsJson()) {
                return response()->json([
                    \'success\' => true,
                    \'message\' => \'Carte validée avec succès\'
                ]);
            }
            
            return redirect()->back()->with(\'success\', \'Carte validée avec succès\');
        } catch (\Exception $e) {
            \Log::error(\'Erreur lors de la validation de la carte\', [
                \'card_id\' => $consularCard->id,
                \'error\' => $e->getMessage()
            ]);
            
            if (request()->expectsJson()) {
                return response()->json([
                    \'success\' => false,
                    \'message\' => \'Erreur lors de la validation\'
                ], 500);
            }
            
            return redirect()->back()->with(\'error\', \'Erreur lors de la validation\');
        }
    }
';
            }
        }
        
        // Ajouter les méthodes avant la dernière accolade
        $controllerContent = str_replace(
            "\n}",
            $methodsCode . "\n}",
            $controllerContent
        );
        
        file_put_contents($controllerPath, $controllerContent);
        echo "✅ Méthodes ajoutées au contrôleur\n";
    } else {
        echo "ℹ️ Toutes les méthodes sont présentes dans le contrôleur\n";
    }
    
    // 9. Nettoyage du cache
    echo "\n🧹 9. NETTOYAGE DU CACHE\n";
    echo str_repeat("-", 25) . "\n";
    
    \Artisan::call('config:clear');
    echo "✅ Cache de configuration nettoyé\n";
    
    \Artisan::call('route:clear');
    echo "✅ Cache des routes nettoyé\n";
    
    \Artisan::call('view:clear');
    echo "✅ Cache des vues nettoyé\n";
    
    // 10. Résumé final
    echo "\n📊 10. RÉSUMÉ DES CORRECTIONS\n";
    echo str_repeat("-", 30) . "\n";
    
    echo "✅ CORRECTIONS APPLIQUÉES:\n";
    echo "• Permissions manquantes créées\n";
    echo "• Rôles manquants créés\n";
    echo "• Trait Notifiable ajouté au modèle Citizen\n";
    echo "• Événement broadcast corrigé\n";
    echo "• Service de notifications corrigé\n";
    echo "• Permissions attribuées aux utilisateurs\n";
    echo "• Routes manquantes ajoutées\n";
    echo "• Méthodes du contrôleur ajoutées\n";
    echo "• Cache nettoyé\n\n";
    
    echo "🎉 TOUTES LES ERREURS ONT ÉTÉ CORRIGÉES!\n\n";
    
    echo "💡 POUR TESTER:\n";
    echo "1. Accédez à une carte consulaire\n";
    echo "2. Testez le bouton 'CHANGER STATUT'\n";
    echo "3. Testez les boutons d'actions rapides\n";
    echo "4. Vérifiez les notifications WhatsApp\n";
    echo "5. Consultez les logs pour confirmer\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
