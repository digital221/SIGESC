#!/bin/bash
# Script pour compiler les styles responsifs et les copier dans le dossier public

echo "📱 Compilation des styles responsifs pour SENID..."

# Créer le dossier public/css s'il n'existe pas
mkdir -p public/css

# Copier le fichier CSS vers le dossier public
cp resources/css/responsive.css public/css/responsive.css

echo "✅ Styles responsifs compilés avec succès !"
echo ""
echo "L'application est maintenant optimisée pour tous les appareils."
echo "Pour tester la responsivité :"
echo "1. Ouvrez Chrome DevTools (F12)"
echo "2. Activez le mode responsive (icône mobile en haut à gauche)"
echo "3. Testez différentes tailles d'écran pour voir l'adaptation automatique"
