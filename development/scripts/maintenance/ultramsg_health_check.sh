#!/bin/bash

# UltraMsg Health Check Script for SENID
# Basé sur la documentation officielle UltraMsg

echo "🏥 UltraMsg Health Check - SENID"
echo "================================="
echo ""

# Couleurs pour l'affichage
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Fonction pour afficher les résultats
print_status() {
    if [ $1 -eq 0 ]; then
        echo -e "${GREEN}✅ $2${NC}"
    else
        echo -e "${RED}❌ $2${NC}"
    fi
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

print_info() {
    echo -e "${BLUE}ℹ️  $1${NC}"
}

# Vérifier si nous sommes dans le bon répertoire
if [ ! -f "artisan" ]; then
    echo -e "${RED}❌ Erreur: Ce script doit être exécuté depuis la racine du projet Laravel${NC}"
    exit 1
fi

echo "🔍 Vérification de la configuration..."
echo ""

# 1. Vérifier la présence des variables d'environnement
print_info "Vérification des variables d'environnement..."

if grep -q "ULTRAMSG_INSTANCE_ID=" .env; then
    INSTANCE_ID=$(grep "ULTRAMSG_INSTANCE_ID=" .env | cut -d '=' -f2)
    if [ -n "$INSTANCE_ID" ]; then
        print_status 0 "ULTRAMSG_INSTANCE_ID configuré"
    else
        print_status 1 "ULTRAMSG_INSTANCE_ID vide"
    fi
else
    print_status 1 "ULTRAMSG_INSTANCE_ID manquant"
fi

if grep -q "ULTRAMSG_TOKEN=" .env; then
    TOKEN=$(grep "ULTRAMSG_TOKEN=" .env | cut -d '=' -f2)
    if [ -n "$TOKEN" ]; then
        print_status 0 "ULTRAMSG_TOKEN configuré"
    else
        print_status 1 "ULTRAMSG_TOKEN vide"
    fi
else
    print_status 1 "ULTRAMSG_TOKEN manquant"
fi

if grep -q "ULTRAMSG_BASE_URL=" .env; then
    BASE_URL=$(grep "ULTRAMSG_BASE_URL=" .env | cut -d '=' -f2)
    if [ "$BASE_URL" = "https://api.ultramsg.com" ]; then
        print_status 0 "ULTRAMSG_BASE_URL correct (officiel)"
    else
        print_warning "ULTRAMSG_BASE_URL non standard: $BASE_URL"
    fi
else
    print_warning "ULTRAMSG_BASE_URL manquant (utilise la valeur par défaut)"
fi

if grep -q "ULTRAMSG_DEFAULT_COUNTRY_CODE=" .env; then
    COUNTRY_CODE=$(grep "ULTRAMSG_DEFAULT_COUNTRY_CODE=" .env | cut -d '=' -f2)
    if [ "$COUNTRY_CODE" = "+221" ]; then
        print_status 0 "Code pays Sénégal configuré (+221)"
    else
        print_warning "Code pays non standard: $COUNTRY_CODE"
    fi
else
    print_warning "Code pays par défaut manquant"
fi

echo ""

# 2. Vérifier les fichiers de configuration
print_info "Vérification des fichiers de configuration..."

if [ -f "config/ultramsg.php" ]; then
    print_status 0 "Fichier config/ultramsg.php présent"
else
    print_status 1 "Fichier config/ultramsg.php manquant"
fi

if [ -f "app/Services/WhatsAppService.php" ]; then
    print_status 0 "Service WhatsApp présent"
else
    print_status 1 "Service WhatsApp manquant"
fi

echo ""

# 3. Vérifier les dépendances Composer
print_info "Vérification des dépendances..."

if composer show ultramsg/whatsapp-php-sdk > /dev/null 2>&1; then
    VERSION=$(composer show ultramsg/whatsapp-php-sdk | grep "versions" | awk '{print $3}')
    print_status 0 "SDK UltraMsg installé (version: $VERSION)"
else
    print_status 1 "SDK UltraMsg non installé"
    print_info "Installez avec: composer require ultramsg/whatsapp-php-sdk"
fi

echo ""

# 4. Test de la configuration Laravel
print_info "Test de la configuration Laravel..."

if php artisan config:cache > /dev/null 2>&1; then
    print_status 0 "Cache de configuration mis à jour"
else
    print_status 1 "Erreur lors de la mise en cache de la configuration"
fi

echo ""

# 5. Test des commandes Artisan personnalisées
print_info "Vérification des commandes personnalisées..."

if php artisan list | grep -q "ultramsg:test"; then
    print_status 0 "Commande ultramsg:test disponible"
else
    print_status 1 "Commande ultramsg:test manquante"
fi

if php artisan list | grep -q "ultramsg:optimize"; then
    print_status 0 "Commande ultramsg:optimize disponible"
else
    print_status 1 "Commande ultramsg:optimize manquante"
fi

echo ""

# 6. Test de la base de données (table WhatsApp messages)
print_info "Vérification de la base de données..."

if php artisan tinker --execute="echo App\Models\WhatsAppMessage::count();" > /dev/null 2>&1; then
    MESSAGE_COUNT=$(php artisan tinker --execute="echo App\Models\WhatsAppMessage::count();" 2>/dev/null | tail -1)
    print_status 0 "Table whatsapp_messages accessible ($MESSAGE_COUNT messages)"
else
    print_warning "Table whatsapp_messages non accessible ou modèle manquant"
fi

echo ""

# 7. Test de connexion à l'API UltraMsg (si configuré)
if [ -n "$INSTANCE_ID" ] && [ -n "$TOKEN" ]; then
    print_info "Test de connexion à l'API UltraMsg..."
    
    # Utiliser la commande Artisan pour tester
    if php artisan ultramsg:test > /dev/null 2>&1; then
        print_status 0 "Test de configuration réussi"
    else
        print_warning "Test de configuration échoué (vérifiez les logs)"
    fi
else
    print_warning "Configuration incomplète - test de connexion ignoré"
fi

echo ""

# 8. Vérification des permissions de fichiers
print_info "Vérification des permissions..."

if [ -w "storage/logs" ]; then
    print_status 0 "Répertoire de logs accessible en écriture"
else
    print_status 1 "Répertoire de logs non accessible en écriture"
fi

echo ""

# 9. Résumé et recommandations
echo "📊 RÉSUMÉ"
echo "========="

# Compter les erreurs critiques
CRITICAL_ERRORS=0

if [ -z "$INSTANCE_ID" ]; then
    ((CRITICAL_ERRORS++))
fi

if [ -z "$TOKEN" ]; then
    ((CRITICAL_ERRORS++))
fi

if [ ! -f "config/ultramsg.php" ]; then
    ((CRITICAL_ERRORS++))
fi

if [ ! -f "app/Services/WhatsAppService.php" ]; then
    ((CRITICAL_ERRORS++))
fi

if [ $CRITICAL_ERRORS -eq 0 ]; then
    echo -e "${GREEN}✅ Configuration UltraMsg opérationnelle!${NC}"
    echo ""
    echo "🚀 Commandes utiles:"
    echo "   php artisan ultramsg:test              # Tester la configuration"
    echo "   php artisan ultramsg:test --send-test  # Envoyer un message de test"
    echo "   php artisan ultramsg:optimize --stats  # Voir les statistiques"
    echo ""
    echo "🌐 Interface web: http://localhost:8000/settings/whatsapp"
else
    echo -e "${RED}❌ $CRITICAL_ERRORS erreur(s) critique(s) détectée(s)${NC}"
    echo ""
    echo "🔧 Actions requises:"
    
    if [ -z "$INSTANCE_ID" ]; then
        echo "   • Configurez ULTRAMSG_INSTANCE_ID dans .env"
    fi
    
    if [ -z "$TOKEN" ]; then
        echo "   • Configurez ULTRAMSG_TOKEN dans .env"
    fi
    
    echo ""
    echo "📚 Documentation: https://docs.ultramsg.com/"
fi

echo ""
echo "🕒 Health check terminé - $(date)"
echo ""
