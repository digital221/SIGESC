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
