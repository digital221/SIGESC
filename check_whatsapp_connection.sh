#!/bin/bash

# Script de vérification de la connexion WhatsApp UltraMsg
# Usage: ./check_whatsapp_connection.sh

echo "📱 Vérification de la Connexion WhatsApp UltraMsg"
echo "================================================"

# Aller dans le répertoire du projet
cd "$(dirname "$0")"

echo "🔍 Test de la configuration UltraMsg..."
echo ""

# Exécuter le test UltraMsg
php artisan ultramsg:test

echo ""
echo "📊 Informations importantes:"
echo "   • Instance ID: instance134052"
echo "   • Dashboard UltraMsg: https://api.ultramsg.com/"
echo "   • Guide de connexion: ./GUIDE_CONNEXION_WHATSAPP.md"
echo ""

# Vérifier le statut spécifiquement
echo "🔄 Vérification du statut de connexion..."

# Extraire le statut de la sortie de la commande
STATUS_OUTPUT=$(php artisan ultramsg:test 2>/dev/null | grep "Statut de l'instance")

if echo "$STATUS_OUTPUT" | grep -q "authenticated"; then
    echo "   ✅ Instance CONNECTÉE - WhatsApp prêt à l'emploi!"
    echo ""
    echo "🎉 Vous pouvez maintenant:"
    echo "   • Envoyer des messages de test: php artisan ultramsg:test --send-test"
    echo "   • Utiliser les notifications automatiques"
    echo "   • Configurer les paramètres via l'interface web"
    echo ""
elif echo "$STATUS_OUTPUT" | grep -q "standby"; then
    echo "   ⚠️  Instance en ATTENTE - Connexion WhatsApp requise"
    echo ""
    echo "📱 Pour connecter votre instance:"
    echo "   1. Aller sur: https://api.ultramsg.com/"
    echo "   2. Se connecter à votre compte"
    echo "   3. Sélectionner l'instance: instance134052"
    echo "   4. Scanner le QR Code avec WhatsApp"
    echo ""
    echo "📖 Guide détaillé: ./GUIDE_CONNEXION_WHATSAPP.md"
    echo ""
else
    echo "   ❌ Statut inconnu ou erreur de connexion"
    echo ""
    echo "🔧 Vérifications à effectuer:"
    echo "   • Instance ID et Token corrects"
    echo "   • Connexion internet active"
    echo "   • Compte UltraMsg valide"
    echo ""
fi

echo "🛠️  Commandes utiles:"
echo "   • Test complet: php artisan ultramsg:test"
echo "   • Test avec message: php artisan ultramsg:test --send-test"
echo "   • Health check: ./ultramsg_health_check.sh"
echo "   • Interface web: http://localhost:8000/settings/whatsapp"
echo ""
echo "✅ Vérification terminée!"
