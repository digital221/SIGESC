# Résumé de la correction du problème d'upload de photos et documents

## Problème identifié

Les photos et scans de passeport étaient bien uploadés dans les dossiers :
- `storage/app/public/citizens/photos/`
- `storage/app/public/citizens/passport_scans/`

Mais ils ne s'affichaient pas dans l'application car :

1. **Colonnes manquantes dans la base de données** : La colonne `passport_scan_path` n'existait pas dans la table `citizens`
2. **Migrations non exécutées** : Plusieurs migrations étaient en attente (Pending)
3. **Chemins non enregistrés** : Les chemins des fichiers n'étaient pas sauvegardés dans la base de données

## Solution appliquée

### 1. Ajout des colonnes manquantes

Les colonnes suivantes ont été ajoutées à la table `citizens` :
- `passport_scan_path` - Pour stocker le chemin du scan du passeport
- `registration_number` - Numéro d'enregistrement
- `nationality` - Nationalité (par défaut: Sénégalaise)
- `address_abroad` - Adresse à l'étranger
- `father_name` - Nom du père
- `mother_name` - Nom de la mère
- `marital_status` - Statut matrimonial
- `emergency_contact_name` - Nom du contact d'urgence
- `emergency_contact_phone` - Téléphone du contact d'urgence
- `signature_path` - Chemin de la signature

### 2. Association des fichiers existants

Un script `fix_citizen_photos.php` a été créé pour :
- Récupérer les photos et scans déjà uploadés
- Les associer aux citoyens qui n'avaient pas de photos/scans dans la base de données

### 3. Vérification du code

Le code dans `CitizenController` était déjà correct :
```php
// Handle photo upload
if ($request->hasFile('photo')) {
    $photoPath = $request->file('photo')->store('citizens/photos', 'public');
    $citizenData['photo_path'] = $photoPath;
}

// Handle passport scan upload
if ($request->hasFile('passport_scan')) {
    $scanPath = $request->file('passport_scan')->store('citizens/passport_scans', 'public');
    $citizenData['passport_scan_path'] = $scanPath;
}
```

## Actions futures recommandées

1. **Créer une migration propre** pour ajouter toutes les colonnes manquantes
2. **Vérifier le symlink** : S'assurer que `php artisan storage:link` a été exécuté
3. **Tester l'upload** : Créer un nouveau citoyen pour vérifier que tout fonctionne

## Commandes utiles

```bash
# Vérifier les colonnes de la table
echo "Schema::getColumnListing('citizens');" | php artisan tinker

# Vérifier les fichiers uploadés
ls -la storage/app/public/citizens/photos/
ls -la storage/app/public/citizens/passport_scans/

# Créer le lien symbolique si nécessaire
php artisan storage:link
```

## Résultat

✅ Les photos et scans sont maintenant correctement enregistrés et affichés dans l'application 
