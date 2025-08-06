#!/bin/bash

echo "🏗️ Réorganisation Structure de Développement SIGESC"
echo "=================================================="

# Créer la nouvelle structure de développement
echo "📁 Création de la structure de développement..."

# 1. Créer les dossiers principaux de développement
mkdir -p development/{tools,scripts,docs,tests,builds}
mkdir -p development/tools/{deployment,maintenance,backup,monitoring}
mkdir -p development/scripts/{database,setup,utilities}
mkdir -p development/docs/{technical,api,deployment,user-guides}
mkdir -p development/tests/{manual,automated,performance}
mkdir -p development/builds/{codecanyon,production,staging}

# 2. Déplacer les outils de développement existants
echo "🔧 Déplacement des outils de développement..."
mv dev-tools/* development/tools/ 2>/dev/null || echo "dev-tools vide"
rmdir dev-tools 2>/dev/null || echo "dev-tools non vide"

mv scripts/* development/scripts/ 2>/dev/null || echo "scripts déjà organisés"

# 3. Déplacer la documentation
echo "📚 Organisation de la documentation..."
mv docs/* development/docs/technical/ 2>/dev/null || echo "docs déjà organisés"
rmdir docs 2>/dev/null || echo "docs non vide"

# 4. Déplacer les fichiers temporaires et builds
echo "📦 Organisation des builds et releases..."
mv temp-cleanup/* development/builds/ 2>/dev/null || echo "temp-cleanup déjà traité"
mv releases/* development/builds/codecanyon/ 2>/dev/null || echo "releases déjà organisés"
rmdir temp-cleanup releases 2>/dev/null || echo "dossiers non vides"

# 5. Créer la structure Laravel propre dans la racine
echo "🎯 Création de la structure Laravel propre..."

# Créer un .gitignore optimisé pour le développement
cat > .gitignore << 'EOF'
# Laravel Core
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

# IDE Files
/.idea
/.vscode
*.swp
*.swo
*.sublime-project
*.sublime-workspace

# OS Files
.DS_Store
.DS_Store?
._*
.Spotlight-V100
.Trashes
ehthumbs.db
Thumbs.db

# Development Environment
/development/builds/
/development/tools/temp/
*.log
*.tmp
*.backup
*.bak

# Laravel Cache & Sessions
/bootstrap/cache/*.php
/storage/framework/cache/*
/storage/framework/sessions/*
/storage/framework/views/*
/storage/logs/*.log

# Uploads & Generated Files
/storage/app/public/uploads/*
/public/uploads/*
/public/build/*

# Database
*.sqlite
*.db

# Dependencies
composer.phar
package-lock.json
yarn.lock

# Testing
/coverage/
/.phpunit.cache

# Build Assets
/public/assets/build/*
EOF

# 6. Créer les fichiers de configuration de développement
echo "⚙️ Création des fichiers de configuration..."

# README pour la structure de développement
cat > development/README.md << 'EOF'
# Structure de Développement SIGESC

Cette structure organise tous les outils et ressources de développement pour SIGESC.

## 📁 Organisation

### `/tools/` - Outils de Développement
- `deployment/` - Scripts de déploiement
- `maintenance/` - Scripts de maintenance
- `backup/` - Scripts de sauvegarde
- `monitoring/` - Outils de monitoring

### `/scripts/` - Scripts Utilitaires
- `database/` - Scripts base de données
- `setup/` - Scripts d'installation
- `utilities/` - Utilitaires divers

### `/docs/` - Documentation Technique
- `technical/` - Documentation technique
- `api/` - Documentation API
- `deployment/` - Guides de déploiement
- `user-guides/` - Guides utilisateur

### `/tests/` - Tests et Validation
- `manual/` - Tests manuels
- `automated/` - Tests automatisés
- `performance/` - Tests de performance

### `/builds/` - Builds et Releases
- `codecanyon/` - Packages CodeCanyon
- `production/` - Builds production
- `staging/` - Builds staging

## 🚀 Utilisation

Cette structure sépare clairement :
- **Code Laravel** (racine du projet)
- **Outils de développement** (dossier development/)
- **Documentation** (organisée par type)
- **Builds et releases** (versionnés)

## 🎯 Avantages

- ✅ Structure claire et professionnelle
- ✅ Séparation code/outils
- ✅ Documentation organisée
- ✅ Builds versionnés
- ✅ Maintenance facilitée
EOF

# 7. Créer un guide de développement
cat > development/DEVELOPMENT_GUIDE.md << 'EOF'
# Guide de Développement SIGESC

## 🛠️ Configuration Environnement

### Prérequis
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & NPM
- Git

### Installation Développement
```bash
# 1. Cloner le repository
git clone https://github.com/digital221/SIGESC.git
cd SIGESC

# 2. Installer les dépendances
composer install
npm install

# 3. Configuration
cp .env.example .env
php artisan key:generate
php artisan storage:link

# 4. Base de données
php artisan migrate
php artisan db:seed

# 5. Démarrer le serveur
php artisan serve
```

## 📋 Workflow de Développement

### 1. Branches
- `main` - Production
- `develop` - Développement
- `feature/*` - Nouvelles fonctionnalités
- `hotfix/*` - Corrections urgentes

### 2. Tests
```bash
# Tests unitaires
php artisan test

# Tests fonctionnels
php artisan test --testsuite=Feature

# Coverage
php artisan test --coverage
```

### 3. Code Quality
```bash
# PHP CS Fixer
./vendor/bin/php-cs-fixer fix

# PHPStan
./vendor/bin/phpstan analyse

# Larastan
php artisan code:analyse
```

### 4. Déploiement
```bash
# Build production
npm run build

# Optimisations Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🔧 Outils Disponibles

### Scripts de Développement
- `development/scripts/setup/` - Installation automatique
- `development/scripts/database/` - Gestion BDD
- `development/tools/deployment/` - Déploiement

### Monitoring
- `development/tools/monitoring/` - Surveillance système
- Logs dans `storage/logs/`
- Métriques de performance

### Documentation
- API : `development/docs/api/`
- Technique : `development/docs/technical/`
- Déploiement : `development/docs/deployment/`

## 📦 Builds et Releases

### CodeCanyon
```bash
# Générer package CodeCanyon
./development/scripts/build-codecanyon.sh
```

### Production
```bash
# Build production
./development/scripts/build-production.sh
```

## 🎯 Bonnes Pratiques

1. **Code** : Respecter PSR-12
2. **Commits** : Messages conventionnels
3. **Tests** : Coverage > 80%
4. **Documentation** : Toujours à jour
5. **Sécurité** : Audits réguliers
EOF

# 8. Nettoyer la racine du projet
echo "🧹 Nettoyage final de la racine..."

# Supprimer les fichiers temporaires de la racine
rm -f codecanyon-*.txt 2>/dev/null || echo "Fichiers codecanyon déjà nettoyés"

# Afficher la nouvelle structure
echo ""
echo "✅ Réorganisation terminée !"
echo ""
echo "📊 NOUVELLE STRUCTURE DE DÉVELOPPEMENT :"
echo ""
echo "🏗️ RACINE PROJET (Code Laravel pur) :"
echo "├── 📁 app/ (Code application)"
echo "├── 📁 bootstrap/ (Bootstrap Laravel)"
echo "├── 📁 config/ (Configuration)"
echo "├── 📁 database/ (Migrations, seeders)"
echo "├── 📁 public/ (Point d'entrée web)"
echo "├── 📁 resources/ (Vues, assets)"
echo "├── 📁 routes/ (Routes)"
echo "├── 📁 storage/ (Stockage)"
echo "├── 📁 tests/ (Tests Laravel)"
echo "├── 📁 vendor/ (Dépendances)"
echo "├── 📄 artisan (CLI Laravel)"
echo "├── 📄 composer.json"
echo "├── 📄 package.json"
echo "└── 📄 .env.example"
echo ""
echo "🛠️ DÉVELOPPEMENT (Outils séparés) :"
echo "└── 📁 development/"
echo "    ├── 📁 tools/ (Outils développement)"
echo "    ├── 📁 scripts/ (Scripts utilitaires)"
echo "    ├── 📁 docs/ (Documentation technique)"
echo "    ├── 📁 tests/ (Tests manuels/auto)"
echo "    ├── 📁 builds/ (Packages et releases)"
echo "    ├── 📄 README.md"
echo "    └── 📄 DEVELOPMENT_GUIDE.md"
echo ""

# Compter les fichiers dans la racine
ROOT_FILES=$(find . -maxdepth 1 -type f | wc -l | tr -d ' ')
echo "📈 Fichiers racine : $ROOT_FILES"
echo ""
echo "🎯 AVANTAGES DE CETTE STRUCTURE :"
echo "✅ Code Laravel pur dans la racine"
echo "✅ Outils de développement séparés"
echo "✅ Documentation organisée"
echo "✅ Builds et releases versionnés"
echo "✅ Structure professionnelle"
echo "✅ Maintenance facilitée"
echo "✅ Onboarding développeurs simplifié"
echo ""
echo "🚀 Prêt pour le développement professionnel !"
