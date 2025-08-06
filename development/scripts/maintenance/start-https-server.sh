#!/bin/bash
# Script pour démarrer le serveur Laravel en HTTPS avec les certificats auto-signés

# Vérifier si les certificats existent
if [ ! -f ./ssl/senid-local.key ] || [ ! -f ./ssl/senid-local.crt ]; then
    echo "❌ Certificats manquants ! Veuillez d'abord exécuter:"
    echo "chmod +x ./generate-ssl-cert.sh"
    echo "./generate-ssl-cert.sh"
    exit 1
fi

# Obtenir l'adresse IP locale
IP_ADDRESS=$(ipconfig getifaddr en0)
if [ -z "$IP_ADDRESS" ]; then
    # Essayer une autre interface si en0 n'est pas disponible
    IP_ADDRESS=$(ipconfig getifaddr en1)
    if [ -z "$IP_ADDRESS" ]; then
        echo "⚠️ Impossible de déterminer l'adresse IP locale. Utilisation de 0.0.0.0"
        IP_ADDRESS="0.0.0.0"
    fi
fi

# Afficher les informations
echo "🚀 Démarrage du serveur Laravel en HTTPS..."
echo "📱 L'application sera accessible sur:"
echo "- Localhost: https://localhost:8443"
echo "- Réseau local: https://$IP_ADDRESS:8443"
echo ""
echo "⚠️ ATTENTION: Comme le certificat est auto-signé, vous devrez accepter"
echo "   l'avertissement de sécurité dans votre navigateur la première fois."
echo "   C'est normal et sans danger pour un environnement de développement."
echo ""
echo "Pour arrêter le serveur: CTRL+C"
echo ""

# Démarrer le serveur Laravel avec PHP 8.2.4 de MAMP et HTTPS
/Applications/MAMP/bin/php/php8.2.4/bin/php artisan serve --host=0.0.0.0 --port=8443 \
    --tls --tls-cert=./ssl/senid-local.crt --tls-key=./ssl/senid-local.key
