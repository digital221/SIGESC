#!/bin/bash

# Script de sauvegarde SENID
# Usage: ./backup.sh [--auto] [--compress] [--upload]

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
AUTO_MODE=false
COMPRESS=false
UPLOAD=false
RETENTION_DAYS=30

# Traitement des arguments
while [[ $# -gt 0 ]]; do
    case $1 in
        --auto)
            AUTO_MODE=true
            shift
            ;;
        --compress)
            COMPRESS=true
            shift
            ;;
        --upload)
            UPLOAD=true
            shift
            ;;
        --retention)
            RETENTION_DAYS="$2"
            shift 2
            ;;
        -h|--help)
            echo "Usage: $0 [--auto] [--compress] [--upload] [--retention DAYS]"
            echo "  --auto      Mode automatique (sans interaction)"
            echo "  --compress  Compresser les sauvegardes"
            echo "  --upload    Uploader vers le cloud (si configuré)"
            echo "  --retention Nombre de jours de rétention (défaut: 30)"
            exit 0
            ;;
        *)
            print_error "Option inconnue: $1"
            exit 1
            ;;
    esac
done

print_status "🔄 Début de la sauvegarde SENID"

# Vérifier qu'on est dans un projet SENID
if [ ! -f "artisan" ] || [ ! -f "composer.json" ]; then
    print_error "Ce script doit être exécuté dans le répertoire racine de SENID"
    exit 1
fi

# Créer le répertoire de sauvegarde
sudo mkdir -p $BACKUP_DIR
sudo chown $(whoami):$(whoami) $BACKUP_DIR

# Générer le nom de sauvegarde
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
CONSULAT_CODE=$(grep CONSULAT_CODE .env | cut -d '=' -f2 | tr -d '"' | tr '[:upper:]' '[:lower:]')
BACKUP_NAME="senid_${CONSULAT_CODE}_${TIMESTAMP}"
BACKUP_PATH="$BACKUP_DIR/$BACKUP_NAME"

print_status "Création de la sauvegarde: $BACKUP_NAME"

# Créer le répertoire de sauvegarde
mkdir -p "$BACKUP_PATH"

# 1. Sauvegarde de la base de données
print_status "Sauvegarde de la base de données..."

DB_NAME=$(grep DB_DATABASE .env | cut -d '=' -f2 | tr -d '"')
DB_USER=$(grep DB_USERNAME .env | cut -d '=' -f2 | tr -d '"')
DB_PASS=$(grep DB_PASSWORD .env | cut -d '=' -f2 | tr -d '"')
DB_HOST=$(grep DB_HOST .env | cut -d '=' -f2 | tr -d '"')

if [ ! -z "$DB_NAME" ]; then
    mysqldump -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" \
        --single-transaction \
        --routines \
        --triggers \
        --events \
        "$DB_NAME" > "$BACKUP_PATH/database.sql"

    print_success "Base de données sauvegardée ($(du -h "$BACKUP_PATH/database.sql" | cut -f1))"
else
    print_warning "Configuration de base de données non trouvée"
fi

# 2. Sauvegarde des fichiers de configuration
print_status "Sauvegarde des fichiers de configuration..."

mkdir -p "$BACKUP_PATH/config"
cp .env "$BACKUP_PATH/config/" 2>/dev/null || true
cp -r config/ "$BACKUP_PATH/config/" 2>/dev/null || true

print_success "Configuration sauvegardée"

# 3. Sauvegarde des fichiers uploadés
print_status "Sauvegarde des fichiers uploadés..."

if [ -d "storage/app/public" ]; then
    mkdir -p "$BACKUP_PATH/uploads"
    cp -r storage/app/public/* "$BACKUP_PATH/uploads/" 2>/dev/null || true
    print_success "Fichiers uploadés sauvegardés"
fi

# 4. Sauvegarde des logs (derniers 7 jours)
print_status "Sauvegarde des logs récents..."

if [ -d "storage/logs" ]; then
    mkdir -p "$BACKUP_PATH/logs"
    find storage/logs -name "*.log" -mtime -7 -exec cp {} "$BACKUP_PATH/logs/" \; 2>/dev/null || true
    print_success "Logs sauvegardés"
fi

# 5. Informations système
print_status "Collecte des informations système..."

cat > "$BACKUP_PATH/system_info.txt" << EOF
=== SENID Backup Information ===
Date: $(date)
Consulat: $CONSULAT_CODE
Version PHP: $(php --version | head -1)
Version Laravel: $(php artisan --version)
Espace disque: $(df -h . | awk 'NR==2 {print $4 " disponible sur " $5 " utilisé"}')
Utilisateurs: $(php artisan tinker --execute="echo App\\Models\\User::count();" 2>/dev/null || echo "N/A")
Citoyens: $(php artisan tinker --execute="echo App\\Models\\Citizen::count();" 2>/dev/null || echo "N/A")
Cartes: $(php artisan tinker --execute="echo App\\Models\\ConsularCard::count();" 2>/dev/null || echo "N/A")

=== Configuration ===
$(cat .env | grep -E '^(APP_|DB_|CONSULAT_)' | grep -v PASSWORD)
EOF

print_success "Informations système collectées"

# 6. Compression si demandée
if [ "$COMPRESS" = true ]; then
    print_status "Compression de la sauvegarde..."

    cd "$BACKUP_DIR"
    tar -czf "${BACKUP_NAME}.tar.gz" "$BACKUP_NAME"
    rm -rf "$BACKUP_NAME"

    BACKUP_SIZE=$(du -h "${BACKUP_NAME}.tar.gz" | cut -f1)
    print_success "Sauvegarde compressée: ${BACKUP_SIZE}"

    BACKUP_PATH="${BACKUP_DIR}/${BACKUP_NAME}.tar.gz"
    cd "$CURRENT_DIR"
fi

# 7. Upload vers le cloud si configuré
if [ "$UPLOAD" = true ]; then
    print_status "Upload vers le cloud..."

    # Vérifier la configuration cloud
    CLOUD_PROVIDER=$(grep BACKUP_CLOUD_PROVIDER .env | cut -d '=' -f2 | tr -d '"' 2>/dev/null || echo "")

    case $CLOUD_PROVIDER in
        "aws")
            AWS_BUCKET=$(grep BACKUP_AWS_BUCKET .env | cut -d '=' -f2 | tr -d '"')
            if command -v aws &> /dev/null && [ ! -z "$AWS_BUCKET" ]; then
                aws s3 cp "$BACKUP_PATH" "s3://$AWS_BUCKET/senid-backups/"
                print_success "Sauvegarde uploadée vers AWS S3"
            else
                print_warning "AWS CLI non configuré ou bucket manquant"
            fi
            ;;
        "gcp")
            GCP_BUCKET=$(grep BACKUP_GCP_BUCKET .env | cut -d '=' -f2 | tr -d '"')
            if command -v gsutil &> /dev/null && [ ! -z "$GCP_BUCKET" ]; then
                gsutil cp "$BACKUP_PATH" "gs://$GCP_BUCKET/senid-backups/"
                print_success "Sauvegarde uploadée vers Google Cloud Storage"
            else
                print_warning "Google Cloud SDK non configuré ou bucket manquant"
            fi
            ;;
        "azure")
            AZURE_CONTAINER=$(grep BACKUP_AZURE_CONTAINER .env | cut -d '=' -f2 | tr -d '"')
            if command -v az &> /dev/null && [ ! -z "$AZURE_CONTAINER" ]; then
                az storage blob upload --file "$BACKUP_PATH" --container-name "$AZURE_CONTAINER" --name "senid-backups/$(basename "$BACKUP_PATH")"
                print_success "Sauvegarde uploadée vers Azure Blob Storage"
            else
                print_warning "Azure CLI non configuré ou container manquant"
            fi
            ;;
        *)
            print_warning "Aucun provider cloud configuré"
            ;;
    esac
fi

# 8. Nettoyage des anciennes sauvegardes
print_status "Nettoyage des anciennes sauvegardes (> ${RETENTION_DAYS} jours)..."

find "$BACKUP_DIR" -name "senid_${CONSULAT_CODE}_*" -mtime +$RETENTION_DAYS -delete 2>/dev/null || true

REMAINING_BACKUPS=$(find "$BACKUP_DIR" -name "senid_${CONSULAT_CODE}_*" | wc -l)
print_success "Nettoyage terminé ($REMAINING_BACKUPS sauvegardes conservées)"

# 9. Vérification de l'intégrité
print_status "Vérification de l'intégrité..."

if [ "$COMPRESS" = true ]; then
    if tar -tzf "$BACKUP_PATH" >/dev/null 2>&1; then
        print_success "Archive valide"
    else
        print_error "Archive corrompue!"
        exit 1
    fi
else
    if [ -f "$BACKUP_PATH/database.sql" ] && [ -d "$BACKUP_PATH/config" ]; then
        print_success "Sauvegarde valide"
    else
        print_error "Sauvegarde incomplète!"
        exit 1
    fi
fi

# 10. Rapport final
print_success "🎉 Sauvegarde terminée avec succès!"

if [ "$COMPRESS" = true ]; then
    FINAL_SIZE=$(du -h "$BACKUP_PATH" | cut -f1)
else
    FINAL_SIZE=$(du -sh "$BACKUP_PATH" | cut -f1)
fi

print_status "📊 Résumé de la sauvegarde:"
print_status "  📁 Emplacement: $BACKUP_PATH"
print_status "  📏 Taille: $FINAL_SIZE"
print_status "  🕒 Durée: $(($(date +%s) - $(date -d "$TIMESTAMP" +%s 2>/dev/null || echo 0))) secondes"

if [ "$AUTO_MODE" = false ]; then
    print_status "💡 Conseils:"
    print_status "  - Testez régulièrement la restauration"
    print_status "  - Stockez les sauvegardes hors site"
    print_status "  - Vérifiez l'espace disque disponible"
fi

# Notification par email si configurée
ADMIN_EMAIL=$(grep ADMIN_EMAIL .env | cut -d '=' -f2 | tr -d '"' 2>/dev/null || echo "")
if [ ! -z "$ADMIN_EMAIL" ] && command -v mail &> /dev/null; then
    echo "Sauvegarde SENID terminée avec succès le $(date)" | mail -s "Sauvegarde SENID - $CONSULAT_CODE" "$ADMIN_EMAIL"
fi

print_status "📚 Pour restaurer: ./scripts/restore.sh $BACKUP_PATH"
