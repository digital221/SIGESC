#!/bin/bash
# Script pour générer des certificats SSL auto-signés pour le développement local

# Création du dossier de certificats s'il n'existe pas
mkdir -p ./ssl

# Générer une clé privée
openssl genrsa -out ./ssl/senid-local.key 2048

# Générer une demande de certificat (CSR)
openssl req -new -key ./ssl/senid-local.key -out ./ssl/senid-local.csr -subj "/C=SN/ST=Dakar/L=Dakar/O=SENID/CN=senid.local"

# Générer un certificat auto-signé valide 2 ans (730 jours)
openssl x509 -req -days 730 -in ./ssl/senid-local.csr -signkey ./ssl/senid-local.key -out ./ssl/senid-local.crt

# Afficher le résultat
echo "✅ Certificats SSL auto-signés générés avec succès dans le dossier ./ssl"
echo "  - Clé privée: ./ssl/senid-local.key"
echo "  - Certificat: ./ssl/senid-local.crt"
echo ""
echo "Pour démarrer le serveur en mode HTTPS:"
echo "chmod +x ./start-https-server.sh"
echo "./start-https-server.sh"
