#!/bin/bash

# Script d'installation SENID pour un consulat spécifique
# Usage: ./install-consulat.sh [consulat-code] [domain]
# Exemple: ./install-consulat.sh paris consulat-senegal-paris.fr

set -e

# Couleurs pour l'affichage
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Fonction d'affichage
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Vérification des paramètres
if [ $# -lt 2 ]; then
    print_error "Usage: $0 <consulat-code> <domain>"
    print_error "Exemple: $0 paris consulat-senegal-paris.fr"
    print_error "Exemple: $0 newyork consulate-senegal-newyork.org"
    exit 1
fi

CONSULAT_CODE=$1
DOMAIN=$2
INSTALL_DIR="/var/www/senid-${CONSULAT_CODE}"
DB_NAME="senid_${CONSULAT_CODE}"
DB_USER="senid_${CONSULAT_CODE}"
DB_PASS=$(openssl rand -base64 32)

print_status "🏛️  Installation de SENID pour le consulat: ${CONSULAT_CODE}"
print_status "🌐 Domaine: ${DOMAIN}"
print_status "📁 Répertoire: ${INSTALL_DIR}"
print_status "🗄️  Base de données: ${DB_NAME}"

# Vérification des prérequis
print_status "Vérification des prérequis..."

# Vérifier PHP
if ! command -v php &> /dev/null; then
    print_error "PHP n'est pas installé"
    exit 1
fi

# Vérifier Composer
if ! command -v composer &> /dev/null; then
    print_error "Composer n'est pas installé"
    exit 1
fi

# Vérifier MySQL
if ! command -v mysql &> /dev/null; then
    print_error "MySQL n'est pas installé"
    exit 1
fi

# Vérifier Node.js
if ! command -v node &> /dev/null; then
    print_error "Node.js n'est pas installé"
    exit 1
fi

print_success "Tous les prérequis sont satisfaits"

# Création du répertoire d'installation
print_status "Création du répertoire d'installation..."
sudo mkdir -p ${INSTALL_DIR}
sudo chown $(whoami):$(whoami) ${INSTALL_DIR}

# Clonage ou copie du code SENID
print_status "Installation du code SENID..."
if [ -d "$(pwd)" ] && [ -f "$(pwd)/artisan" ]; then
    # Si on est dans le répertoire SENID, copier les fichiers
    cp -r . ${INSTALL_DIR}/
else
    # Sinon, cloner depuis le repository
    git clone https://github.com/senegal-consulat/senid.git ${INSTALL_DIR}
fi

cd ${INSTALL_DIR}

# Installation des dépendances
print_status "Installation des dépendances PHP..."
composer install --no-dev --optimize-autoloader

print_status "Installation des dépendances Node.js..."
npm install

# Compilation des assets
print_status "Compilation des assets..."
npm run build

# Configuration de la base de données
print_status "Configuration de la base de données..."

# Création de la base de données
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS ${DB_NAME} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p -e "CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';"
mysql -u root -p -e "GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';"
mysql -u root -p -e "FLUSH PRIVILEGES;"

# Configuration du fichier .env
print_status "Configuration de l'environnement..."

# Copier le fichier .env d'exemple pour le consulat
if [ -f "env-examples/consulat-${CONSULAT_CODE}.env" ]; then
    cp "env-examples/consulat-${CONSULAT_CODE}.env" .env
else
    cp .env.example .env
fi

# Générer la clé d'application
php artisan key:generate

# Configurer la base de données dans .env
sed -i "s/DB_DATABASE=.*/DB_DATABASE=${DB_NAME}/" .env
sed -i "s/DB_USERNAME=.*/DB_USERNAME=${DB_USER}/" .env
sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=${DB_PASS}/" .env
sed -i "s|APP_URL=.*|APP_URL=https://${DOMAIN}|" .env

# Migration de la base de données
print_status "Migration de la base de données..."
php artisan migrate --force

# Seeding des données
print_status "Insertion des données de base..."
php artisan db:seed --class=DemoDataSeeder

# Configuration des permissions
print_status "Configuration des permissions..."
sudo chown -R www-data:www-data ${INSTALL_DIR}
sudo chmod -R 755 ${INSTALL_DIR}
sudo chmod -R 775 ${INSTALL_DIR}/storage
sudo chmod -R 775 ${INSTALL_DIR}/bootstrap/cache

# Configuration du serveur web (Nginx)
print_status "Configuration du serveur web..."

NGINX_CONFIG="/etc/nginx/sites-available/senid-${CONSULAT_CODE}"
sudo tee ${NGINX_CONFIG} > /dev/null <<EOF
server {
    listen 80;
    server_name ${DOMAIN};
    root ${INSTALL_DIR}/public;
    index index.php index.html index.htm;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    # Gestion des assets
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
EOF

# Activer le site
sudo ln -sf ${NGINX_CONFIG} /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx

# Configuration SSL avec Let's Encrypt
print_status "Configuration SSL..."
if command -v certbot &> /dev/null; then
    sudo certbot --nginx -d ${DOMAIN} --non-interactive --agree-tos --email admin@${DOMAIN}
else
    print_warning "Certbot n'est pas installé. SSL non configuré."
fi

# Configuration du cron pour les tâches planifiées
print_status "Configuration des tâches planifiées..."
(crontab -l 2>/dev/null; echo "* * * * * cd ${INSTALL_DIR} && php artisan schedule:run >> /dev/null 2>&1") | crontab -

# Optimisation Laravel
print_status "Optimisation de l'application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Création du fichier d'informations d'installation
cat > ${INSTALL_DIR}/INSTALLATION_INFO.txt <<EOF
=== SENID Installation Information ===
Consulat: ${CONSULAT_CODE}
Domain: ${DOMAIN}
Installation Date: $(date)
Installation Directory: ${INSTALL_DIR}
Database Name: ${DB_NAME}
Database User: ${DB_USER}
Database Password: ${DB_PASS}

Admin Access:
URL: https://${DOMAIN}/login
Email: admin@senid.sn
Password: password

Configuration Files:
- Nginx: ${NGINX_CONFIG}
- Environment: ${INSTALL_DIR}/.env
- Logs: ${INSTALL_DIR}/storage/logs/

Commands:
- View logs: tail -f ${INSTALL_DIR}/storage/logs/laravel.log
- Clear cache: cd ${INSTALL_DIR} && php artisan cache:clear
- Update: cd ${INSTALL_DIR} && git pull && composer install && php artisan migrate
EOF

print_success "🎉 Installation terminée avec succès!"
print_success "🌐 Votre installation SENID est accessible à: https://${DOMAIN}"
print_success "👤 Connexion admin: admin@senid.sn / password"
print_success "📋 Informations d'installation sauvegardées dans: ${INSTALL_DIR}/INSTALLATION_INFO.txt"

print_warning "⚠️  N'oubliez pas de:"
print_warning "   1. Changer le mot de passe administrateur"
print_warning "   2. Configurer les paramètres du consulat"
print_warning "   3. Personnaliser le branding"
print_warning "   4. Configurer les sauvegardes"

print_status "📚 Documentation: https://docs.senid.sn"
print_status "🆘 Support: support@senid.sn"
