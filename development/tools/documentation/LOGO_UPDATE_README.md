# Mise à jour du chemin du logo SENID

## Changement effectué

Le logo par défaut de l'application SENID a été déplacé vers le répertoire `resources/img/` au lieu de `public/assets/img/`.

## Fichiers modifiés

### 1. Service de configuration (`app/Services/ConsulateConfigService.php`)
- Mise à jour de la méthode `getLogoUrl()` pour gérer le nouveau chemin
- Ajout de la logique pour les chemins `/img/` pointant vers `resources/img/`
- Fallback vers `resources/img/sceausenegal.svg` par défaut

### 2. Configuration du consulat (`config/consulat.php`)
- Changement du chemin par défaut de `/assets/img/sceausenegal.svg` vers `/img/sceausenegal.svg`
- Mise à jour dans les sections `logo` et `branding.logo`

### 3. Seeder des paramètres (`database/seeders/SettingSeeder.php`)
- Ajout de la configuration complète des paramètres par défaut
- Définition du logo par défaut à `/img/sceausenegal.svg`

### 4. Templates d'authentification
- `resources/views/content/authentications/auth-login-basic.blade.php`
- `resources/views/content/authentications/auth-register-basic.blade.php`
- `resources/views/content/authentications/auth-forgot-password-basic.blade.php`

Tous utilisent maintenant la directive `@consulateLogo` qui pointe vers le bon chemin.

## Logique de résolution du logo

Le service `ConsulateConfigService::getLogoUrl()` utilise maintenant cette logique :

1. **Chemin `/img/`** → `asset('resources/img/...')` (nouveau)
2. **Chemin `/assets/`** → `asset('assets/...')` (ancien, pour compatibilité)
3. **Autres chemins** → `asset('storage/...')` (fichiers uploadés)
4. **Fallback** → `asset('resources/img/sceausenegal.svg')`

## Utilisation

Dans tous les templates Blade, utilisez simplement :
```blade
<img src="@consulateLogo" alt="Logo" width="25" height="25">
```

Cette directive gère automatiquement le bon chemin selon la configuration.

## Emplacement du fichier logo

Le fichier logo par défaut doit être placé dans :
```
resources/img/sceausenegal.svg
```

## Avantages

1. **Séparation claire** : Les ressources statiques dans `resources/` et les assets publics dans `public/assets/`
2. **Flexibilité** : Support des logos uploadés et des logos par défaut
3. **Compatibilité** : Maintien du support des anciens chemins
4. **Centralisation** : Gestion unifiée via la directive Blade `@consulateLogo` 
