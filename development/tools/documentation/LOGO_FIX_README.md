# Fix d'affichage du logo SENID

## Problème identifié

Le logo ne s'affichait pas sur la page de connexion car les fichiers dans le répertoire `resources/` ne sont pas accessibles publiquement via le web.

## Solution appliquée

### 1. Déplacement du logo vers le répertoire public
```bash
mkdir -p public/img
cp resources/img/sceausenegal.svg public/img/
```

### 2. Mise à jour du service de configuration
Modification de `app/Services/ConsulateConfigService.php` :

**Avant :**
```php
// If it's a default resource path, return asset URL
if (str_starts_with($logo, '/img')) {
    return asset('resources' . $logo);
}

// Fallback to default logo in resources/img
return asset('resources/img/sceausenegal.svg');
```

**Après :**
```php
// If it's a default img path, return public asset URL
if (str_starts_with($logo, '/img')) {
    return asset(ltrim($logo, '/'));
}

// Fallback to default logo in public/img
return asset('img/sceausenegal.svg');
```

## Nouvelle logique de résolution du logo

1. **Chemin `/img/`** → `asset('img/...')` (accessible publiquement)
2. **Chemin `/assets/`** → `asset('assets/...')` (compatibilité)
3. **Autres chemins** → `asset('storage/...')` (fichiers uploadés)
4. **Fallback** → `asset('img/sceausenegal.svg')`

## Emplacement final du logo

Le logo est maintenant accessible à :
- **Fichier physique :** `public/img/sceausenegal.svg`
- **URL web :** `http://domain.com/img/sceausenegal.svg`

## Test de fonctionnement

Le logo devrait maintenant s'afficher correctement sur :
- ✅ Page de connexion (`/login`)
- ✅ Page d'inscription (`/register`)
- ✅ Page de mot de passe oublié (`/forgot-password`)
- ✅ Toutes les pages utilisant `@consulateLogo`

## Avantages de cette solution

1. **Accessibilité web** : Le logo est maintenant dans le répertoire public
2. **Performance** : Pas de traitement PHP nécessaire pour servir l'image
3. **Compatibilité** : Fonctionne avec tous les serveurs web
4. **Simplicité** : URL directe et simple
5. **Flexibilité** : Garde la possibilité d'uploader des logos personnalisés 
