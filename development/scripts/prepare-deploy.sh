#!/bin/bash
# Script de préparation au déploiement pour SENID
# Ce script prépare les fichiers nécessaires pour le déploiement sur un serveur web

echo "🇸🇳 Préparation du déploiement SENID..."

# Vérifier que nous sommes dans le bon répertoire
if [ ! -f "composer.json" ] || [ ! -f "artisan" ]; then
    echo "⛔ Erreur: Vous n'êtes pas dans le répertoire racine de l'application SENID"
    exit 1
fi

# Créer le répertoire de déploiement
DEPLOY_DIR="senid-deploy"
echo "🗂️ Création du répertoire de déploiement: $DEPLOY_DIR"
rm -rf $DEPLOY_DIR
mkdir -p $DEPLOY_DIR

# Optimiser l'application pour la production
echo "⚙️ Optimisation de l'application Laravel pour la production..."
composer install --no-dev --optimize-autoloader
php artisan config:clear
php artisan route:clear
php artisan view:clear
npm install
npm run build

# Copier les fichiers nécessaires
echo "📋 Copie des fichiers vers le répertoire de déploiement..."
rsync -av --exclude-from='.gitignore' \
    --exclude='.git' \
    --exclude='node_modules' \
    --exclude='storage/logs/*' \
    --exclude='storage/framework/cache/*' \
    --exclude='storage/framework/sessions/*' \
    --exclude='storage/framework/views/*' \
    --exclude=$DEPLOY_DIR \
    --exclude='*.log' \
    --exclude='.env' \
    --exclude='.env.*' \
    . $DEPLOY_DIR/

# Copier l'exemple d'environnement
cp .env.example $DEPLOY_DIR/.env

# Créer les répertoires nécessaires et définir les permissions
echo "🔐 Configuration des permissions et des répertoires..."
mkdir -p $DEPLOY_DIR/storage/app/public
mkdir -p $DEPLOY_DIR/storage/framework/cache
mkdir -p $DEPLOY_DIR/storage/framework/sessions
mkdir -p $DEPLOY_DIR/storage/framework/views
mkdir -p $DEPLOY_DIR/storage/logs
chmod -R 775 $DEPLOY_DIR/storage
chmod -R 775 $DEPLOY_DIR/bootstrap/cache

# Créer le fichier d'instructions de déploiement
echo "📝 Création des instructions de déploiement..."
cat > $DEPLOY_DIR/INSTRUCTIONS_DEPLOIEMENT.md << EOL
# Instructions de déploiement SENID

## Prérequis du serveur
- PHP 8.2+
- MySQL 8.0+
- Composer
- Serveur web (Apache ou Nginx)
- Extensions PHP requises: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

## Étapes d'installation

1. **Téléchargez les fichiers** vers la racine de votre serveur web ou dans un sous-répertoire

2. **Configuration de la base de données**
   - Créez une base de données MySQL
   - Importez le fichier \`database/senid_structure.sql\`
   - Importez le fichier \`database/senid_data.sql\`

3. **Configuration de l'environnement**
   - Renommez le fichier \`.env.example\` en \`.env\`
   - Modifiez les paramètres suivants dans le fichier \`.env\`:
     - \`APP_URL\`: URL de votre application
     - \`DB_HOST\`: Hôte de votre base de données
     - \`DB_PORT\`: Port de votre base de données
     - \`DB_DATABASE\`: Nom de votre base de données
     - \`DB_USERNAME\`: Nom d'utilisateur de votre base de données
     - \`DB_PASSWORD\`: Mot de passe de votre base de données
     - Configurez les informations du consulat (nom, adresse, etc.)

4. **Génération de la clé d'application**
   - Exécutez: \`php artisan key:generate\`

5. **Mise en place des liens symboliques**
   - Exécutez: \`php artisan storage:link\`

6. **Permissions des fichiers**
   - Assurez-vous que les répertoires suivants sont accessibles en écriture:
     - \`storage/\`
     - \`bootstrap/cache/\`

7. **Configuration du serveur web**
   - Pour Apache: assurez-vous que le module mod_rewrite est activé
   - Pour Nginx: configurez un bloc server pour pointer vers le répertoire public

8. **Identifiants par défaut**
   - Email: \`admin@senid.sn\`
   - Mot de passe: \`password\`
   - Important: Changez ce mot de passe immédiatement après la connexion!

## Configuration du CRON pour les tâches planifiées

Ajoutez la tâche CRON suivante pour exécuter les tâches planifiées Laravel:

\`\`\`
* * * * * cd /chemin/vers/application && php artisan schedule:run >> /dev/null 2>&1
\`\`\`

## Support technique

Pour toute assistance, veuillez contacter l'équipe de support à support@senid.sn
EOL

# Créer les fichiers SQL pour l'installation
echo "💾 Création des fichiers SQL pour l'installation..."
php artisan db:export --structure-only --output=database/senid_structure.sql
php artisan db:export --data-only --output=database/senid_data.sql

echo "✅ Préparation du déploiement terminée. Les fichiers sont disponibles dans le répertoire $DEPLOY_DIR"
echo "🌐 Suivez les instructions dans $DEPLOY_DIR/INSTRUCTIONS_DEPLOIEMENT.md pour déployer l'application"
