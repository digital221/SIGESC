# Résumé des corrections des colonnes de la base de données

## Problèmes identifiés

### 1. Incohérence des noms de colonnes
- Le code utilisait `date_of_birth` et `place_of_birth`
- La base de données utilisait `birth_date` et `birth_place`
- Cela causait l'erreur : `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'date_of_birth' in 'field list'`

### 2. Colonnes manquantes
- `passport_scan_path` n'existait pas dans la table `citizens`
- Plusieurs autres colonnes étaient manquantes pour les nouvelles fonctionnalités

## Solutions appliquées

### 1. Ajout des colonnes manquantes (fix_citizen_photos.php)
Les colonnes suivantes ont été ajoutées à la table `citizens` :
- `passport_scan_path` - Pour stocker le chemin du scan du passeport
- `registration_number` - Numéro d'enregistrement
- `nationality` - Nationalité (par défaut 'Sénégalaise')
- `address_abroad` - Adresse à l'étranger
- `father_name` - Nom du père
- `mother_name` - Nom de la mère
- `marital_status` - Statut matrimonial
- `emergency_contact_name` - Nom du contact d'urgence
- `emergency_contact_phone` - Téléphone du contact d'urgence
- `signature_path` - Chemin de la signature

### 2. Création d'alias virtuels (add_date_of_birth_alias.php)
Pour maintenir la compatibilité avec le code existant, des colonnes virtuelles ont été créées :
- `date_of_birth` → alias virtuel de `birth_date`
- `place_of_birth` → alias virtuel de `birth_place`

Ces colonnes virtuelles permettent au code d'utiliser les deux noms sans modifier tout le code existant.

### 3. Mise à jour du code
Les fichiers suivants ont été mis à jour pour utiliser les bons noms de colonnes :
- `app/Http/Controllers/CitizenController.php` : Utilise maintenant `birth_date` et `birth_place`
- `app/Models/Citizen.php` : Propriétés `$fillable` et `$casts` mises à jour

## État actuel

✅ Les photos et scans de passeport s'enregistrent correctement
✅ Les colonnes virtuelles permettent la compatibilité avec l'ancien code
✅ Toutes les colonnes nécessaires sont présentes dans la base de données
✅ Le formulaire de création/édition de citoyen fonctionne correctement

## Commandes utiles

```bash
# Vérifier les colonnes de la table citizens
/opt/homebrew/bin/php artisan tinker
> Schema::getColumnListing('citizens');

# Exécuter le script d'ajout des alias
/opt/homebrew/bin/php add_date_of_birth_alias.php

# Associer les photos existantes aux citoyens
/opt/homebrew/bin/php fix_citizen_photos.php
```

## Recommandations futures

1. **Migration complète** : À terme, il serait préférable de migrer tout le code pour utiliser uniquement `birth_date` et `birth_place`
2. **Tests** : Ajouter des tests pour vérifier que les deux noms de colonnes fonctionnent
3. **Documentation** : Documenter cette particularité dans le README du projet 
