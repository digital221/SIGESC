# Résumé de la correction du problème d'affichage des photos

## Problème identifié

Les photos et documents scannés étaient bien uploadés et enregistrés dans la base de données, mais ne s'affichaient pas correctement dans l'application.

### Causes du problème :

1. **Erreur de nom de propriété** : Plusieurs vues utilisaient `$citizen->photo` au lieu de `$citizen->photo_path`
2. **Colonnes manquantes** : La colonne `passport_scan_path` n'existait pas dans la base de données
3. **Lien symbolique** : Le lien symbolique `public/storage` était bien configuré

## Solution appliquée

### 1. Correction des vues

Les fichiers suivants ont été corrigés pour utiliser `photo_path` au lieu de `photo` :

- `resources/views/consular-cards/show.blade.php`
- `resources/views/consular-cards/index.blade.php`
- `resources/views/consular-cards/print-queue.blade.php`
- `resources/views/consular-cards/pending.blade.php`

**Changement effectué :**
```blade
// Avant
@if($card->citizen->photo)
    <img src="{{ Storage::url($card->citizen->photo) }}" alt="Photo">

// Après
@if($card->citizen->photo_path)
    <img src="{{ Storage::url($card->citizen->photo_path) }}" alt="Photo">
```

### 2. Structure de la base de données

Les colonnes suivantes ont été ajoutées à la table `citizens` :
- `passport_scan_path` - Pour stocker le chemin du scan du passeport
- `registration_number` - Numéro d'enregistrement
- `nationality` - Nationalité (par défaut: 'Sénégalaise')
- `address_abroad` - Adresse à l'étranger
- `father_name` - Nom du père
- `mother_name` - Nom de la mère
- `marital_status` - Statut matrimonial
- `emergency_contact_name` - Nom du contact d'urgence
- `emergency_contact_phone` - Téléphone du contact d'urgence
- `signature_path` - Chemin de la signature

### 3. Vérification du stockage

- Les photos sont stockées dans : `storage/app/public/citizens/photos/`
- Les scans de passeport dans : `storage/app/public/citizens/passport_scans/`
- Le lien symbolique `public/storage` pointe correctement vers `storage/app/public`

## Fonctionnement actuel

1. **Upload** : Les fichiers sont uploadés via le formulaire ou le composant `document-scanner`
2. **Stockage** : Les fichiers sont sauvegardés dans le dossier storage approprié
3. **Base de données** : Le chemin du fichier est enregistré dans la colonne correspondante
4. **Affichage** : Les images sont affichées en utilisant `Storage::url($citizen->photo_path)`

## Accesseurs dans le modèle Citizen

Le modèle `Citizen` dispose de plusieurs accesseurs utiles :

- `getPhotoUrlAttribute()` : Retourne l'URL de la photo ou une photo par défaut
- `getPassportScanUrlAttribute()` : Retourne l'URL du scan du passeport
- `getSignatureUrlAttribute()` : Retourne l'URL de la signature
- `getPhotoOrDefaultAttribute()` : Retourne la photo ou un avatar par défaut
- `getInitialsAttribute()` : Retourne les initiales pour l'avatar

## Recommandations

1. **Toujours utiliser `photo_path`** et non `photo` dans les vues
2. **Utiliser les accesseurs** du modèle pour un code plus propre : `$citizen->photo_url`
3. **Vérifier le lien symbolique** après chaque déploiement : `php artisan storage:link`
4. **Permissions** : S'assurer que le dossier storage a les bonnes permissions (755)

## Test de vérification

Pour vérifier que tout fonctionne :

```bash
# Vérifier le lien symbolique
ls -la public/storage

# Vérifier les photos uploadées
ls -la storage/app/public/citizens/photos/

# Vérifier dans la base de données
php artisan tinker
>>> App\Models\Citizen::whereNotNull('photo_path')->select('id', 'first_name', 'photo_path')->get();
``` 
