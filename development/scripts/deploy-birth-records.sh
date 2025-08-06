#!/bin/bash

# Birth Records Module Deployment Script
# SIGESC - Système Intégré de Gestion des Services Consulaires

set -e

echo "🚀 Déploiement du Module Digitalisation des Actes de Naissance"
echo "=============================================================="

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_step() {
    echo -e "${BLUE}[STEP]${NC} $1"
}

# Check if running as root
if [[ $EUID -eq 0 ]]; then
   print_error "Ce script ne doit pas être exécuté en tant que root"
   exit 1
fi

# Check if Laravel project exists
if [ ! -f "artisan" ]; then
    print_error "Ce script doit être exécuté depuis la racine du projet Laravel"
    exit 1
fi

print_step "1. Vérification des prérequis système"

# Check PHP version
PHP_VERSION=$(php -r "echo PHP_VERSION;")
print_status "Version PHP: $PHP_VERSION"

if ! php -m | grep -q "gd"; then
    print_error "Extension PHP GD requise pour la génération de QR codes"
    exit 1
fi

if ! php -m | grep -q "imagick"; then
    print_warning "Extension PHP Imagick recommandée pour le traitement d'images"
fi

# Check Tesseract OCR
if command -v tesseract &> /dev/null; then
    TESSERACT_VERSION=$(tesseract --version | head -n1)
    print_status "Tesseract OCR trouvé: $TESSERACT_VERSION"
else
    print_warning "Tesseract OCR non trouvé. Installation recommandée pour l'OCR"
    echo "  Ubuntu/Debian: sudo apt-get install tesseract-ocr tesseract-ocr-fra"
    echo "  CentOS/RHEL: sudo yum install tesseract tesseract-langpack-fra"
    echo "  macOS: brew install tesseract tesseract-lang"
fi

# Check ImageMagick
if command -v convert &> /dev/null; then
    IMAGEMAGICK_VERSION=$(convert -version | head -n1)
    print_status "ImageMagick trouvé: $IMAGEMAGICK_VERSION"
else
    print_warning "ImageMagick non trouvé. Requis pour la conversion PDF"
    echo "  Ubuntu/Debian: sudo apt-get install imagemagick"
    echo "  CentOS/RHEL: sudo yum install ImageMagick"
    echo "  macOS: brew install imagemagick"
fi

print_step "2. Installation des dépendances Composer"

if [ ! -f "composer.json" ]; then
    print_error "Fichier composer.json non trouvé"
    exit 1
fi

# Install/update Composer dependencies
composer install --no-dev --optimize-autoloader

# Install specific packages for birth records
print_status "Installation des packages spécifiques..."

# Check if packages are already installed
if ! composer show | grep -q "barryvdh/laravel-dompdf"; then
    composer require barryvdh/laravel-dompdf
fi

if ! composer show | grep -q "simplesoftwareio/simple-qrcode"; then
    composer require simplesoftwareio/simple-qrcode
fi

if ! composer show | grep -q "thiagoalessio/tesseract_ocr"; then
    composer require thiagoalessio/tesseract_ocr
fi

print_step "3. Configuration de l'environnement"

# Create .env entries if they don't exist
if ! grep -q "BIRTH_RECORDS_" .env; then
    print_status "Ajout des variables d'environnement..."
    cat >> .env << EOL

# Birth Records Module Configuration
BIRTH_RECORDS_ENABLED=true
BIRTH_RECORDS_OCR_ENABLED=true
BIRTH_RECORDS_PDF_ENABLED=true

# OCR Configuration
TESSERACT_PATH=/usr/bin/tesseract
OCR_CONFIDENCE_THRESHOLD=75
OCR_MAX_FILE_SIZE=10240

# Google Vision API (Optional)
GOOGLE_VISION_ENABLED=false
GOOGLE_VISION_KEY_FILE=
GOOGLE_VISION_PROJECT_ID=

# PDF Configuration
PDF_WATERMARK=ORIGINAL
PDF_QUALITY=150
PDF_SECURITY_ENABLED=true

# QR Code Configuration
QR_CODE_SIZE=100
QR_CODE_ERROR_CORRECTION=H
QR_CODE_MARGIN=2

# Storage Configuration
BIRTH_RECORDS_STORAGE_DISK=private
BIRTH_RECORDS_TEMP_PATH=temp/birth-records
BIRTH_RECORDS_ARCHIVE_PATH=archives/birth-records
EOL
fi

print_step "4. Exécution des migrations"

# Run migrations
php artisan migrate --force

# Check if OCR processing logs table exists
if php artisan migrate:status | grep -q "create_ocr_processing_logs_table"; then
    print_status "Migration OCR processing logs déjà exécutée"
else
    print_status "Exécution de la migration OCR processing logs..."
    php artisan migrate --path=database/migrations/2025_01_23_231451_create_ocr_processing_logs_table.php --force
fi

print_step "5. Configuration des permissions"

# Create birth records permissions
php artisan tinker --execute="
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

\$permissions = [
    'birth-records.view',
    'birth-records.create', 
    'birth-records.edit',
    'birth-records.validate',
    'birth-records.pdf',
    'birth-records.ocr',
    'birth-records.archive',
    'birth-records.delete',
    'birth-records.export',
    'birth-records.import'
];

foreach (\$permissions as \$permission) {
    Permission::firstOrCreate(['name' => \$permission]);
}

// Assign permissions to roles
\$adminRole = Role::firstOrCreate(['name' => 'admin']);
\$adminRole->givePermissionTo(\$permissions);

\$supervisorRole = Role::firstOrCreate(['name' => 'supervisor']);
\$supervisorRole->givePermissionTo([
    'birth-records.view',
    'birth-records.validate', 
    'birth-records.pdf',
    'birth-records.archive',
    'birth-records.export'
]);

\$employeeRole = Role::firstOrCreate(['name' => 'employee']);
\$employeeRole->givePermissionTo([
    'birth-records.view',
    'birth-records.create',
    'birth-records.edit'
]);

echo 'Permissions créées avec succès';
"

print_step "6. Configuration des répertoires de stockage"

# Create storage directories
mkdir -p storage/app/private/birth-certificates/official
mkdir -p storage/app/private/birth-certificates/extracts
mkdir -p storage/app/temp/birth-records
mkdir -p storage/app/temp/ocr
mkdir -p storage/app/archives/birth-records

# Set proper permissions
chmod -R 755 storage/app/private/birth-certificates
chmod -R 755 storage/app/temp
chmod -R 755 storage/app/archives

print_status "Répertoires de stockage créés"

print_step "7. Configuration des assets"

# Create assets directories if they don't exist
mkdir -p public/assets/img/branding

# Copy default logo if it doesn't exist
if [ ! -f "public/assets/img/branding/logosn.png" ]; then
    print_warning "Logo officiel manquant: public/assets/img/branding/logosn.png"
    echo "Veuillez ajouter le logo officiel du Sénégal"
fi

if [ ! -f "public/assets/img/branding/seal.png" ]; then
    print_warning "Sceau officiel manquant: public/assets/img/branding/seal.png"
    echo "Veuillez ajouter le sceau officiel"
fi

print_step "8. Compilation des assets"

# Install NPM dependencies if needed
if [ -f "package.json" ]; then
    if command -v npm &> /dev/null; then
        npm install
        npm run build
        print_status "Assets compilés avec succès"
    else
        print_warning "NPM non trouvé. Compilation des assets ignorée"
    fi
fi

print_step "9. Optimisation Laravel"

# Clear and cache configurations
php artisan config:clear
php artisan config:cache
php artisan route:clear
php artisan route:cache
php artisan view:clear
php artisan view:cache

print_status "Cache Laravel optimisé"

print_step "10. Tests de validation"

# Run basic tests
print_status "Exécution des tests de base..."

# Test database connection
php artisan tinker --execute="
try {
    \DB::connection()->getPdo();
    echo 'Connexion base de données: OK';
} catch (Exception \$e) {
    echo 'Erreur base de données: ' . \$e->getMessage();
    exit(1);
}
"

# Test file permissions
if [ ! -w "storage/app/private" ]; then
    print_error "Permissions d'écriture manquantes sur storage/app/private"
    exit 1
fi

# Test OCR if available
if command -v tesseract &> /dev/null; then
    echo "Test OCR" | tesseract stdin stdout 2>/dev/null && print_status "Test OCR: OK" || print_warning "Test OCR: Échec"
fi

print_step "11. Configuration du serveur web"

print_status "Configuration recommandée pour le serveur web:"
echo ""
echo "Apache (.htaccess):"
echo "php_value upload_max_filesize 10M"
echo "php_value post_max_size 10M"
echo "php_value max_execution_time 300"
echo "php_value memory_limit 256M"
echo ""
echo "Nginx:"
echo "client_max_body_size 10M;"
echo "fastcgi_read_timeout 300;"
echo ""

print_step "12. Configuration de la sécurité"

# Generate application key if not exists
if ! grep -q "APP_KEY=" .env || [ -z "$(grep APP_KEY= .env | cut -d'=' -f2)" ]; then
    php artisan key:generate --force
    print_status "Clé d'application générée"
fi

# Set proper file permissions
find storage -type f -exec chmod 644 {} \;
find storage -type d -exec chmod 755 {} \;
find bootstrap/cache -type f -exec chmod 644 {} \;
find bootstrap/cache -type d -exec chmod 755 {} \;

print_status "Permissions de sécurité appliquées"

print_step "13. Vérification finale"

# Final health check
print_status "Vérification de l'installation..."

# Check if routes are accessible
php artisan route:list | grep -q "birth-records" && print_status "Routes birth-records: OK" || print_error "Routes birth-records: Manquantes"

# Check if models exist
php artisan tinker --execute="
try {
    new App\Models\BirthRecord();
    echo 'Modèle BirthRecord: OK';
} catch (Exception \$e) {
    echo 'Erreur modèle BirthRecord: ' . \$e->getMessage();
}
"

echo ""
print_status "✅ Déploiement du module Actes de Naissance terminé avec succès!"
echo ""
echo "📋 Prochaines étapes:"
echo "   1. Configurer les clés API Google Vision (optionnel)"
echo "   2. Ajouter les logos officiels dans public/assets/img/branding/"
echo "   3. Tester l'interface utilisateur"
echo "   4. Former les utilisateurs"
echo "   5. Configurer la sauvegarde automatique"
echo ""
echo "🔗 URLs importantes:"
echo "   - Dashboard: /birth-records/dashboard"
echo "   - Création: /birth-records/create"
echo "   - Vérification publique: /verify/birth-record/{year}/{number}"
echo ""
echo "📚 Documentation: Consultez le README du module pour plus d'informations"
echo ""

# Create deployment log
echo "$(date): Birth Records Module deployed successfully" >> storage/logs/deployment.log

print_status "🎉 Installation terminée! Le module est prêt à être utilisé."
