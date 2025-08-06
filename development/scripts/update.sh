#!/bin/bash

# Script de mise à jour SENID
# Usage: ./update.sh [--backup] [--force]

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

# Variables
BACKUP_DIR="/var/backups/senid"
CURRENT_DIR=$(pwd)
BACKUP_ENABLED=false
FORCE_UPDATE=false

# Traitement des arguments
while [[ $# -gt 0 ]]; do
    case $1 in
        --backup)
            BACKUP_ENABLED=true
            shift
            ;;
        --force)
            FORCE_UPDATE=true
            shift
            ;;
        -h|--help)
            echo "Usage: $0 [--backup] [--force]"
            echo "  --backup  Créer une sauvegarde avant la mise à jour"
            echo "  --force   Forcer la mise à jour même en cas de conflits"
            exit 0
            ;;
        *)
            print_error "Option inconnue: $1"
            exit 1
            ;;
    esac
done

print_status "🔄 Début de la mise à jour SENID"

# Vérifier qu'on est dans un projet SENID
if [ ! -f "artisan" ] || [ ! -f "composer.json" ]; then
    print_error "Ce script doit être exécuté dans le répertoire racine de SENID"
    exit 1
fi

# Vérifier les permissions
if [ ! -w "." ]; then
    print_error "Permissions insuffisantes pour écrire dans ce répertoire"
    exit 1
fi

# Activer le mode maintenance
print_status "Activation du mode maintenance..."
php artisan down --message="Mise à jour en cours..." --retry=60

# Fonction de nettoyage en cas d'erreur
cleanup() {
    print_warning "Erreur détectée, désactivation du mode maintenance..."
    php artisan up
    exit 1
}
trap cleanup ERR

# Sauvegarde si demandée
if [ "$BACKUP_ENABLED" = true ]; then
    print_status "Création de la sauvegarde..."

    # Créer le répertoire de sauvegarde
    sudo mkdir -p $BACKUP_DIR
    sudo chown $(whoami):$(whoami) $BACKUP_DIR

    BACKUP_NAME="senid_backup_$(date +%Y%m%d_%H%M%S)"

    # Sauvegarde de la base de données
    print_status "Sauvegarde de la base de données..."
    DB_NAME=$(grep DB_DATABASE .env | cut -d '=' -f2)
    DB_USER=$(grep DB_USERNAME .env | cut -d '=' -f2)
    DB_PASS=$(grep DB_PASSWORD .env | cut -d '=' -f2)

    if [ ! -z "$DB_NAME" ]; then
        mysqldump -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" > "$BACKUP_DIR/${BACKUP_NAME}_database.sql"
        print_success "Base de données sauvegardée"
    fi

    # Sauvegarde des fichiers
    print_status "Sauvegarde des fichiers..."
    tar -czf "$BACKUP_DIR/${BACKUP_NAME}_files.tar.gz" \
        --exclude=node_modules \
        --exclude=vendor \
        --exclude=storage/logs \
        --exclude=storage/framework/cache \
        --exclude=storage/framework/sessions \
        --exclude=storage/framework/views \
        .

    print_success "Sauvegarde créée: $BACKUP_DIR/$BACKUP_NAME"
fi

# Vérifier les mises à jour disponibles
print_status "Vérification des mises à jour..."

# Si c'est un repository Git
if [ -d ".git" ]; then
    git fetch origin

    LOCAL=$(git rev-parse @)
    REMOTE=$(git rev-parse @{u} 2>/dev/null || echo "")

    if [ "$LOCAL" = "$REMOTE" ] && [ "$FORCE_UPDATE" = false ]; then
        print_success "Aucune mise à jour disponible"
        php artisan up
        exit 0
    fi

    print_status "Mise à jour du code source..."
    if [ "$FORCE_UPDATE" = true ]; then
        git reset --hard origin/main
    else
        git pull origin main
    fi
else
    print_warning "Pas de repository Git détecté, mise à jour manuelle requise"
fi

# Mise à jour des dépendances
print_status "Mise à jour des dépendances PHP..."
composer install --no-dev --optimize-autoloader --no-interaction

print_status "Mise à jour des dépendances Node.js..."
npm ci --production

# Compilation des assets
print_status "Compilation des assets..."
npm run build

# Migration de la base de données
print_status "Migration de la base de données..."
php artisan migrate --force

# Nettoyage des caches
print_status "Nettoyage des caches..."
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Optimisation
print_status "Optimisation de l'application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Mise à jour des liens symboliques
print_status "Mise à jour des liens symboliques..."
php artisan storage:link

# Vérification de l'intégrité
print_status "Vérification de l'intégrité..."

# Test de la base de données
php artisan tinker --execute="
try {
    DB::connection()->getPdo();
    echo 'Base de données: OK' . PHP_EOL;
} catch (Exception \$e) {
    echo 'Erreur base de données: ' . \$e->getMessage() . PHP_EOL;
    exit(1);
}
"

# Test des permissions
if [ ! -w "storage" ] || [ ! -w "bootstrap/cache" ]; then
    print_warning "Correction des permissions..."
    sudo chown -R www-data:www-data storage bootstrap/cache
    sudo chmod -R 775 storage bootstrap/cache
fi

# Redémarrage des services si nécessaire
if command -v systemctl &> /dev/null; then
    print_status "Redémarrage des services..."
    sudo systemctl reload nginx || true
    sudo systemctl reload php8.2-fpm || true
fi

# Désactiver le mode maintenance
print_status "Désactivation du mode maintenance..."
php artisan up

# Nettoyage des anciens logs
print_status "Nettoyage des anciens logs..."
find storage/logs -name "*.log" -mtime +30 -delete 2>/dev/null || true

# Rapport de mise à jour
print_success "🎉 Mise à jour terminée avec succès!"

# Afficher les informations de version
if [ -f "composer.json" ]; then
    VERSION=$(grep '"version"' composer.json | head -1 | cut -d '"' -f4 2>/dev/null || echo "inconnue")
    print_success "Version SENID: $VERSION"
fi

# Afficher l'espace disque
DISK_USAGE=$(df -h . | awk 'NR==2 {print $5}')
print_status "Utilisation disque: $DISK_USAGE"

# Afficher les statistiques
print_status "Statistiques post-mise à jour:"
php artisan tinker --execute="
echo 'Citoyens: ' . App\Models\Citizen::count() . PHP_EOL;
echo 'Cartes: ' . App\Models\ConsularCard::count() . PHP_EOL;
echo 'Utilisateurs: ' . App\Models\User::count() . PHP_EOL;
"

print_status "📋 Vérifications recommandées:"
print_status "  1. Tester la connexion au site web"
print_status "  2. Vérifier les fonctionnalités critiques"
print_status "  3. Contrôler les logs d'erreur"

if [ "$BACKUP_ENABLED" = true ]; then
    print_status "💾 Sauvegarde disponible dans: $BACKUP_DIR"
fi

print_status "📚 Logs de mise à jour: storage/logs/laravel.log"
print_status "🆘 Support: support@senid.sn"
