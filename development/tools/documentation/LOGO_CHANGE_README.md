# Changement du logo par défaut vers logosn.png

## Changement effectué

Le logo par défaut de l'application SENID a été changé de `sceausenegal.svg` vers `logosn.png`.

## Fichiers modifiés

### 1. Service de configuration principal
**Fichier :** `app/Services/ConsulateConfigService.php`
- ✅ Logo par défaut : `/img/sceausenegal.svg` → `/assets/img/logosn.png`
- ✅ Fallback : `img/sceausenegal.svg` → `assets/img/logosn.png`

### 2. Configuration de l'application
**Fichier :** `config/consulat.php`
- ✅ `'logo'` : `/img/sceausenegal.svg` → `/assets/img/logosn.png`
- ✅ `'branding.logo'` : `/img/sceausenegal.svg` → `/assets/img/logosn.png`

### 3. Modèle Setting
**Fichier :** `app/Models/Setting.php`
- ✅ Valeur par défaut : `/assets/img/sceausenegal.svg` → `/assets/img/logosn.png`

### 4. Seeders de base de données
**Fichier :** `database/seeders/SettingSeeder.php`
- ✅ `consulat_logo` : `/img/sceausenegal.svg` → `/assets/img/logosn.png`

**Fichier :** `database/seeders/SettingsSeeder.php`
- ✅ `consulat_logo` : `/assets/img/sceausenegal.svg` → `/assets/img/logosn.png`

### 5. Vues avec références directes
**Fichier :** `resources/views/layouts/sections/navbar/navbar.blade.php`
- ✅ Logo navbar : `assets/img/sceausenegal.svg` → `assets/img/logosn.png`

**Fichier :** `resources/views/settings/index.blade.php`
- ✅ Logo paramètres : `assets/img/sceausenegal.svg` → `assets/img/logosn.png`

## Emplacement du nouveau logo

- **Fichier :** `public/assets/img/logosn.png`
- **URL :** `http://127.0.0.1:8000/assets/img/logosn.png`

## Hiérarchie de résolution du logo

1. **Base de données** : Valeur dans la table `settings` avec clé `consulat_logo`
2. **Variable d'environnement** : `CONSULAT_LOGO` dans le fichier `.env`
3. **Configuration** : Valeur dans `config/consulat.php`
4. **Fallback par défaut** : `/assets/img/logosn.png`

## Pages affectées

Le nouveau logo apparaîtra sur :
- ✅ **Toutes les pages d'authentification** (login, register, forgot-password, etc.)
- ✅ **Navbar de l'application** (menu principal)
- ✅ **Page des paramètres** (aperçu du logo)
- ✅ **Toutes les pages utilisant** `@consulateLogo`

## Cache vidé

Les caches suivants ont été vidés pour appliquer les changements :
- ✅ Cache de l'application (`php artisan cache:clear`)
- ✅ Cache de configuration (`php artisan config:clear`)
- ✅ Cache des vues (`php artisan view:clear`)

## Test de fonctionnement

Pour vérifier que le changement a pris effet :

1. **Page de connexion** : `http://127.0.0.1:8000/login`
2. **Dashboard** : `http://127.0.0.1:8000/`
3. **Paramètres** : `http://127.0.0.1:8000/settings`

Le logo `logosn.png` devrait maintenant s'afficher partout où l'ancien `sceausenegal.svg` était utilisé.

## Avantages du nouveau logo

- ✅ **Format PNG** : Meilleure compatibilité avec tous les navigateurs
- ✅ **Emplacement cohérent** : Dans le répertoire `/assets/img/` standard
- ✅ **Résolution optimisée** : Format adapté pour l'affichage web
- ✅ **Maintenance simplifiée** : Un seul fichier de référence 
