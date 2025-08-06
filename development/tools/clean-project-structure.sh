#!/bin/bash

echo "🧹 Nettoyage et Réorganisation SIGESC"
echo "===================================="

# Créer un dossier temporaire pour les fichiers à déplacer
mkdir -p temp-cleanup

echo "📁 Déplacement des fichiers temporaires vers temp-cleanup/..."

# Déplacer les fichiers temporaires et de développement
mv codecanyon-package temp-cleanup/ 2>/dev/null || echo "codecanyon-package déjà déplacé"
mv CODECANYON_STRUCTURE_STANDARDS.md temp-cleanup/ 2>/dev/null || echo "CODECANYON_STRUCTURE_STANDARDS.md déjà déplacé"
mv GITHUB_SETUP_INSTRUCTIONS.md temp-cleanup/ 2>/dev/null || echo "GITHUB_SETUP_INSTRUCTIONS.md déjà déplacé"
mv REORGANIZATION_REPORT.md temp-cleanup/ 2>/dev/null || echo "REORGANIZATION_REPORT.md déjà déplacé"
mv create-codecanyon-package.sh temp-cleanup/ 2>/dev/null || echo "create-codecanyon-package.sh déjà déplacé"
mv setup-github-repo.sh temp-cleanup/ 2>/dev/null || echo "setup-github-repo.sh déjà déplacé"
mv .gitignore_new temp-cleanup/ 2>/dev/null || echo ".gitignore_new déjà déplacé"
mv "email}\\n\"" temp-cleanup/ 2>/dev/null || echo "fichier email bizarre déjà déplacé"

# Déplacer le package CodeCanyon vers un dossier dédié
echo "📦 Organisation du package CodeCanyon..."
mkdir -p releases
mv SIGESC_v1.0_CodeCanyon.zip releases/ 2>/dev/null || echo "Package déjà dans releases/"

# Nettoyer les fichiers de cache et temporaires
echo "🗑️ Suppression des fichiers temporaires..."
rm -f .DS_Store
rm -rf node_modules/.cache
rm -rf storage/framework/cache/data/*
rm -rf storage/framework/sessions/*
rm -rf storage/framework/views/*
rm -rf storage/logs/*.log

# Optimiser .gitignore
echo "📝 Optimisation du .gitignore..."
cat > .gitignore << 'EOF'
# Laravel
/node_modules
/public/hot
/public/storage
/storage/*.key
/vendor
.env
.env.backup
.env.production
.phpunit.result.cache
Homestead.json
Homestead.yaml
auth.json
npm-debug.log
yarn-error.log

# IDE
/.idea
/.vscode
*.swp
*.swo

# OS
.DS_Store
.DS_Store?
._*
.Spotlight-V100
.Trashes
ehthumbs.db
Thumbs.db

# Development Tools
/dev-tools/
/temp-cleanup/
/releases/

# Logs
*.log
/storage/logs/*.log

# Cache
/bootstrap/cache/*.php
/storage/framework/cache/*
/storage/framework/sessions/*
/storage/framework/views/*

# Uploads
/storage/app/public/uploads/*
/public/uploads/*

# Build assets
/public/build/*
/public/assets/build/*

# Backup files
*.backup
*.bak
*.tmp

# Database
*.sqlite
*.db

# Composer
composer.phar

# NPM
package-lock.json
yarn.lock

# Testing
/coverage/
/.phpunit.cache
EOF

# Créer un README pour le dossier temp-cleanup
cat > temp-cleanup/README.md << 'EOF'
# Fichiers Temporaires SIGESC

Ce dossier contient les fichiers temporaires et de développement qui ont été déplacés de la racine du projet pour maintenir une structure propre.

## Contenu :
- `codecanyon-package/` : Package CodeCanyon généré
- Scripts de génération et configuration
- Documentation temporaire
- Fichiers de développement

Ces fichiers peuvent être supprimés après vérification que tout fonctionne correctement.
EOF

# Afficher la nouvelle structure
echo ""
echo "✅ Nettoyage terminé !"
echo ""
echo "📊 NOUVELLE STRUCTURE RACINE :"
echo "├── 📁 app/ (Code Laravel)"
echo "├── 📁 bootstrap/ (Bootstrap Laravel)"
echo "├── 📁 config/ (Configuration)"
echo "├── 📁 database/ (Migrations, seeders)"
echo "├── 📁 dev-tools/ (Outils développement)"
echo "├── 📁 docs/ (Documentation)"
echo "├── 📁 public/ (Point d'entrée web)"
echo "├── 📁 resources/ (Vues, assets)"
echo "├── 📁 routes/ (Routes Laravel)"
echo "├── 📁 scripts/ (Scripts production)"
echo "├── 📁 storage/ (Stockage)"
echo "├── 📁 tests/ (Tests)"
echo "├── 📁 vendor/ (Dépendances)"
echo "├── 📁 releases/ (Packages CodeCanyon)"
echo "├── 📁 temp-cleanup/ (Fichiers temporaires)"
echo "├── 📄 README.md (Documentation principale)"
echo "├── 📄 composer.json (Dépendances PHP)"
echo "├── 📄 package.json (Dépendances JS)"
echo "├── 📄 artisan (CLI Laravel)"
echo "└── 📄 .env.example (Configuration exemple)"
echo ""
echo "🎯 STRUCTURE PROPRE ET PROFESSIONNELLE !"
echo "📦 Package CodeCanyon dans releases/"
echo "🗑️ Fichiers temporaires dans temp-cleanup/"
echo ""

# Compter les fichiers dans la racine
ROOT_FILES=$(find . -maxdepth 1 -type f | wc -l | tr -d ' ')
echo "📈 Fichiers racine : $ROOT_FILES (objectif ≤ 15)"

if [ $ROOT_FILES -le 15 ]; then
    echo "✅ Structure racine optimisée !"
else
    echo "⚠️ Encore trop de fichiers racine"
fi
