#!/bin/bash

echo "🚀 Réorganisation SIGESC - Séparation Application/Développement"
echo "================================================================"

# Créer la structure de dossiers si pas déjà fait
echo "📁 Création de la structure..."
mkdir -p dev-tools/{testing,debugging,maintenance,documentation}
mkdir -p docs/{installation,deployment,features,api,troubleshooting}
mkdir -p scripts/{deployment,maintenance,backup}

# Déplacer les fichiers de documentation de développement
echo "📝 Déplacement documentation développement..."
for file in *FIX*.md *FIXES*.md *SUMMARY*.md *CORRECTION*.md *ERREUR*.md; do
    if [ -f "$file" ]; then
        mv "$file" dev-tools/documentation/
        echo "  ✅ $file -> dev-tools/documentation/"
    fi
done

# Déplacer les guides et documentation features
echo "📚 Déplacement guides et features..."
for file in *GUIDE*.md *ELECTION*.md *WHATSAPP*.md *CARD*.md *CITIZEN*.md; do
    if [ -f "$file" ]; then
        mv "$file" docs/features/
        echo "  ✅ $file -> docs/features/"
    fi
done

# Déplacer documentation technique
echo "🔧 Déplacement documentation technique..."
for file in CAHIER_DES_CHARGES*.md ANALYSE*.md SIGESC*.md; do
    if [ -f "$file" ]; then
        mv "$file" docs/features/
        echo "  ✅ $file -> docs/features/"
    fi
done

# Déplacer scripts de validation et exemples
echo "🧪 Déplacement scripts validation..."
for file in validation_*.php example_*.php verify_*.php; do
    if [ -f "$file" ]; then
        mv "$file" dev-tools/testing/
        echo "  ✅ $file -> dev-tools/testing/"
    fi
done

# Déplacer fichiers temporaires et de développement
echo "🗑️ Déplacement fichiers temporaires..."
for file in cookies.txt *.sql deploy-env-config.txt; do
    if [ -f "$file" ]; then
        mv "$file" dev-tools/maintenance/
        echo "  ✅ $file -> dev-tools/maintenance/"
    fi
done

# Déplacer documentation spécialisée
echo "📖 Déplacement documentation spécialisée..."
mv INSTALLATION.md docs/installation/ 2>/dev/null && echo "  ✅ INSTALLATION.md -> docs/installation/"
mv DEPLOYMENT.md docs/deployment/ 2>/dev/null && echo "  ✅ DEPLOYMENT.md -> docs/deployment/"
mv TRANSLATION_GUIDE.md docs/features/ 2>/dev/null && echo "  ✅ TRANSLATION_GUIDE.md -> docs/features/"

# Nettoyer les fichiers restants
echo "🧹 Nettoyage final..."
for file in *.md; do
    if [ -f "$file" ] && [ "$file" != "README.md" ] && [ "$file" != "CHANGELOG.md" ]; then
        mv "$file" dev-tools/documentation/
        echo "  ✅ $file -> dev-tools/documentation/"
    fi
done

echo ""
echo "✨ Réorganisation terminée !"
echo ""
echo "📊 Structure finale :"
echo "├── app/                    # Application Laravel"
echo "├── docs/                   # Documentation utilisateur"
echo "│   ├── installation/"
echo "│   ├── deployment/"
echo "│   ├── features/"
echo "│   └── api/"
echo "├── dev-tools/              # Outils développement"
echo "│   ├── testing/"
echo "│   ├── debugging/"
echo "│   ├── maintenance/"
echo "│   └── documentation/"
echo "├── scripts/                # Scripts production"
echo "│   ├── deployment/"
echo "│   ├── maintenance/"
echo "│   └── backup/"
echo "├── README.md               # Documentation principale"
echo "├── CHANGELOG.md            # Historique versions"
echo "└── composer.json           # Dépendances"
echo ""
echo "🎯 Racine nettoyée : Application pure !"
