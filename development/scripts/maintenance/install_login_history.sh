#!/bin/bash

# Script d'installation de l'historique des connexions pour SENID
# Ce script va:
# 1. Créer un fichier de migration Laravel
# 2. Exécuter la migration
# 3. Ajouter des exemples d'historique de connexion

echo "🔒 Installation du système d'historique des connexions pour SENID"
echo "=============================================================="
echo ""

# Chemins MAMP Pro (ajustez selon votre installation)
MAMP_PHP_PATH="/Applications/MAMP/bin/php/php8.2.0/bin/php"

# Si le chemin par défaut ne fonctionne pas, essayer de trouver PHP
if [ ! -f "$MAMP_PHP_PATH" ]; then
    echo "🔍 Recherche du PHP de MAMP..."
    MAMP_PHP_PATH=$(find /Applications/MAMP -name "php" -type f -executable 2>/dev/null | grep -v "phpMyAdmin" | head -n 1)
    
    if [ -z "$MAMP_PHP_PATH" ]; then
        echo "❌ Impossible de trouver PHP dans MAMP. Utilisation du PHP système."
        MAMP_PHP_PATH="php"
    else
        echo "✅ PHP trouvé: $MAMP_PHP_PATH"
    fi
fi

# Chemin vers le projet Laravel
PROJECT_PATH=$(pwd)
MIGRATION_PATH="$PROJECT_PATH/database/migrations/2025_06_10_create_login_history_table.php"

echo "📂 Projet Laravel: $PROJECT_PATH"

# Vérifier si la migration existe déjà
if [ -f "$MIGRATION_PATH" ]; then
    echo "✅ La migration pour login_history existe déjà"
else
    echo "➕ Création de la migration pour login_history..."
    
    # Créer le fichier de migration manuellement
    cat > "$MIGRATION_PATH" << 'EOF'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_history');
    }
};
EOF

    echo "✅ Migration créée avec succès"
fi

# Exécuter la migration
echo ""
echo "🚀 Exécution de la migration..."
$MAMP_PHP_PATH artisan migrate --path=database/migrations/2025_06_10_create_login_history_table.php

# Si la migration a échoué, insérer directement le SQL
if [ $? -ne 0 ]; then
    echo ""
    echo "⚠️ La migration a échoué. Tentative d'insertion directe du SQL..."
    echo ""
    echo "Pour créer la table et les exemples, exécutez ce SQL dans phpMyAdmin:"
    echo "-----------------------------------------------------------"
    echo ""
    cat "$PROJECT_PATH/install_login_history.sql"
    echo ""
    echo "-----------------------------------------------------------"
else
    # Créer des exemples d'historique de connexion via Artisan Tinker
    echo ""
    echo "📝 Création d'exemples d'historique de connexion..."
    
    $MAMP_PHP_PATH artisan tinker --execute="
        try {
            \$user = \\App\\Models\\User::where('email', 'admin@senid.local')->first() ?? \\App\\Models\\User::first();
            if (\$user) {
                // Session active
                \\App\\Models\\LoginHistory::create([
                    'user_id' => \$user->id,
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                    'device_type' => 'desktop',
                    'browser' => 'Safari',
                    'platform' => 'macOS',
                    'location' => 'Dakar, SN',
                    'status' => 'success',
                    'is_current' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // Session terminée
                \\App\\Models\\LoginHistory::create([
                    'user_id' => \$user->id,
                    'ip_address' => '192.168.1.1',
                    'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X)',
                    'device_type' => 'mobile',
                    'browser' => 'Safari Mobile',
                    'platform' => 'iOS',
                    'location' => 'Paris, FR',
                    'status' => 'logout',
                    'is_current' => false,
                    'created_at' => now()->subDay(),
                    'updated_at' => now()->subDay()
                ]);

                // Tentative échouée
                \\App\\Models\\LoginHistory::create([
                    'user_id' => \$user->id,
                    'ip_address' => '203.0.113.1',
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                    'device_type' => 'desktop',
                    'browser' => 'Chrome',
                    'platform' => 'Windows',
                    'location' => 'New York, US',
                    'status' => 'failed',
                    'is_current' => false,
                    'created_at' => now()->subDays(2),
                    'updated_at' => now()->subDays(2)
                ]);
                
                echo 'Exemples d\'historique créés avec succès pour l\'utilisateur ' . \$user->email;
            } else {
                echo 'Aucun utilisateur trouvé.';
            }
        } catch (\\Exception \$e) {
            echo 'Erreur: ' . \$e->getMessage();
        }
    "
fi

# Nettoyer les caches
echo ""
echo "🧹 Nettoyage des caches..."
$MAMP_PHP_PATH artisan cache:clear
$MAMP_PHP_PATH artisan config:clear
$MAMP_PHP_PATH artisan view:clear

echo ""
echo "✅ Installation terminée!"
echo "Pour voir l'historique des connexions, déconnectez-vous puis"
echo "reconnectez-vous à l'application et consultez votre profil."
