#!/bin/bash

echo "🚀 Configuration Repository GitHub SIGESC"
echo "========================================"

# Vérifier si on est dans un repo git
if [ ! -d ".git" ]; then
    echo "📁 Initialisation du repository Git..."
    git init
fi

# Configurer l'origine GitHub
echo "🔗 Configuration de l'origine GitHub..."
git remote remove origin 2>/dev/null || true
git remote add origin https://github.com/digital221/SIGESC.git

# Créer .gitignore optimisé
echo "📝 Création .gitignore optimisé..."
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
/scripts/maintenance/
/scripts/backup/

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

# CodeCanyon Package
/codecanyon-package/
EOF

# Ajouter tous les fichiers
echo "📦 Ajout des fichiers au repository..."
git add .

# Créer le commit initial
echo "💾 Création du commit initial..."
git commit -m "🎉 Initial commit: SIGESC v1.0 - Comprehensive Consular Services Management System

✨ Features:
- 🏛️ Complete consular services management
- 🆔 Consular cards management with QR codes
- 📊 Elections module with real-time results
- 📋 Civil status records management
- 📱 Multi-channel notifications (WhatsApp, Email)
- 🌍 Multi-consulate architecture
- 🔐 Enterprise-grade security
- 📈 Real-time analytics dashboard

🛠️ Tech Stack:
- Laravel 11.45.0
- PHP 8.2+
- MySQL 8.0+
- Bootstrap 5
- Materio Admin Template
- UltraMsg WhatsApp API
- Spatie Permissions

🏆 Production Ready:
- ✅ CodeCanyon compliant structure
- ✅ Shared hosting compatible
- ✅ Enterprise security standards
- ✅ Comprehensive documentation

Made with ❤️ in Senegal for Senegalese worldwide 🇸🇳"

echo ""
echo "✅ Repository configuré avec succès !"
echo ""
echo "📋 Prochaines étapes :"
echo "1. Aller sur https://github.com/digital221"
echo "2. Cliquer 'New repository'"
echo "3. Nom: SIGESC"
echo "4. Description: 🏛️ SIGESC - Système Intégré de Gestion des Services Consulaires"
echo "5. Public ✅"
echo "6. Ne pas initialiser avec README (on a déjà tout)"
echo "7. Cliquer 'Create repository'"
echo "8. Puis exécuter: git push -u origin main"
echo ""
echo "🔗 URL du repository: https://github.com/digital221/SIGESC"
