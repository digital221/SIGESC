#!/bin/bash

# Script de démarrage automatique du serveur Laravel SENID
# Usage: ./start_server.sh

echo "🚀 Démarrage du serveur SENID Laravel"
echo "===================================="

# Aller dans le répertoire du projet
cd "$(dirname "$0")"

# Vérifier si le serveur fonctionne déjà
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8000 | grep -q "200\|302"; then
    echo "✅ Le serveur fonctionne déjà sur http://localhost:8000"
    exit 0
fi

echo "🧹 Nettoyage des caches Laravel..."
php artisan config:clear > /dev/null 2>&1
php artisan cache:clear > /dev/null 2>&1
php artisan route:clear > /dev/null 2>&1
php artisan view:clear > /dev/null 2>&1

echo "🔍 Vérification des processus existants..."
# Tuer les processus Laravel existants sur le port 8000
pkill -f "php artisan serve.*8000" 2>/dev/null || true

# Attendre un peu
sleep 2

echo "🌐 Démarrage du serveur Laravel..."
echo "   URL: http://localhost:8000"
echo "   Interface WhatsApp: http://localhost:8000/settings/whatsapp"
echo ""
echo "📝 Note: Vous devez être connecté pour accéder aux paramètres WhatsApp"
echo ""
echo "🛑 Pour arrêter le serveur, appuyez sur Ctrl+C"
echo ""

# Démarrer le serveur
php artisan serve --host=127.0.0.1 --port=8000
