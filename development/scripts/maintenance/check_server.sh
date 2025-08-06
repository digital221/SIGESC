#!/bin/bash

# Script de vérification rapide du serveur SENID
# Usage: ./check_server.sh

echo "🔍 Vérification du serveur SENID"
echo "==============================="

# Test de connectivité de base
echo "1️⃣  Test de connectivité..."
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8000 | grep -q "200\|302"; then
    echo "   ✅ Serveur accessible sur http://localhost:8000"
else
    echo "   ❌ Serveur non accessible"
    echo "   💡 Lancez: ./start_server.sh"
    exit 1
fi

# Test de la page WhatsApp
echo "2️⃣  Test de la page WhatsApp..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/settings/whatsapp)
if [ "$HTTP_CODE" = "302" ]; then
    echo "   ✅ Page WhatsApp accessible (redirection vers connexion)"
elif [ "$HTTP_CODE" = "200" ]; then
    echo "   ✅ Page WhatsApp accessible directement"
else
    echo "   ⚠️  Page WhatsApp: code HTTP $HTTP_CODE"
fi

# Vérifier les processus
echo "3️⃣  Processus Laravel..."
if pgrep -f "php artisan serve" > /dev/null; then
    echo "   ✅ Processus Laravel actif"
else
    echo "   ❌ Aucun processus Laravel trouvé"
fi

echo ""
echo "🌐 URLs importantes:"
echo "   • Accueil: http://localhost:8000"
echo "   • WhatsApp: http://localhost:8000/settings/whatsapp"
echo ""
echo "🛠️  Commandes utiles:"
echo "   • Démarrer: ./start_server.sh"
echo "   • Test config: php artisan ultramsg:test"
echo "   • Health check: ./ultramsg_health_check.sh"
echo ""
echo "✅ Vérification terminée!"
