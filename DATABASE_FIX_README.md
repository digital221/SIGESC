# Fix de la Base de Données SENID - Documentation

## Problème résolu
L'erreur "SQLSTATE[HY000] [2002] Connection refused" était causée par :

1. **MySQL non démarré** : Le service MySQL était arrêté et avait des problèmes de démarrage
2. **Configuration manquante** : Le fichier `.env` n'existait pas
3. **Références aux consulats** : Les seeders et factories faisaient encore référence au système multi-consulat supprimé
4. **Contraintes de clés étrangères** : Les tables `citizens` et `consular_cards` avaient des contraintes vers la table `consulates` supprimée

## Solutions appliquées

### 1. Migration vers SQLite
- Copie de `.env.example` vers `.env`
- Configuration de SQLite au lieu de MySQL pour simplifier le développement
- Création du fichier de base de données SQLite

### 2. Génération de la clé d'application
- Exécution de `php artisan key:generate` pour sécuriser l'application

### 3. Nettoyage des références aux consulats
- Suppression de `consulate_id` des factories `CitizenFactory` et `ConsularCardFactory`
- Modification du `CitizenSeeder` pour ne plus utiliser `consulate_id`
- Correction du `ConsularCardSeeder` pour créer 80 cartes au lieu de 120

### 4. Migrations de nettoyage
- Création de migrations pour supprimer les colonnes `consulate_id` des tables `citizens` et `consular_cards`
- Suppression des contraintes de clés étrangères

### 5. Exécution des migrations et seeders
- Exécution réussie de toutes les migrations
- Population de la base de données avec des données de test

## Fichiers modifiés

1. `.env` - Configuration SQLite
2. `database/factories/CitizenFactory.php` - Suppression référence consulat
3. `database/factories/ConsularCardFactory.php` - Suppression référence consulat
4. `database/seeders/CitizenSeeder.php` - Suppression référence consulat
5. `database/seeders/ConsularCardSeeder.php` - Correction nombre de cartes et suppression référence consulat
6. `database/seeders/DatabaseSeeder.php` - Réorganisation ordre des seeders
7. Nouvelles migrations pour supprimer les colonnes `consulate_id`

## Configuration finale

### Base de données
- **Type** : SQLite
- **Fichier** : `database/database.sqlite`
- **Avantages** : Pas de serveur séparé requis, idéal pour le développement

### Données de test créées
- **100 citoyens** avec des données réalistes
- **80 cartes consulaires** avec différents statuts
- **Utilisateurs administrateurs** pour l'accès
- **Paramètres système** configurés

## Utilisation

### Démarrage de l'application
```bash
# Utiliser le script personnalisé
./start-server.sh

# Ou directement avec PHP 8.2
/opt/homebrew/opt/php@8.2/bin/php artisan serve
```

### Accès à l'application
- **URL** : http://127.0.0.1:8000
- **Tableau de bord** : http://127.0.0.1:8000/dashboard
- **Login** : Utiliser les credentials créés par le UserSeeder

### Commandes utiles
```bash
# Vérifier l'état de la base de données
php artisan migrate:status

# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Vérifier les données
php artisan tinker
>>> App\Models\Citizen::count()
>>> App\Models\ConsularCard::count()
```

## Migration vers MySQL (optionnel)

Si vous souhaitez utiliser MySQL plus tard :

1. **Démarrer MySQL** :
   ```bash
   brew services start mysql
   ```

2. **Créer la base de données** :
   ```sql
   CREATE DATABASE senid_db;
   ```

3. **Modifier `.env`** :
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=senid_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Migrer les données** :
   ```bash
   php artisan migrate:fresh --seed
   ```

## Prévention future

1. **Vérifier les services** : S'assurer que les services requis sont démarrés
2. **Tester les migrations** : Toujours tester les migrations sur une base de données de test
3. **Cohérence des données** : Vérifier que les seeders et factories sont cohérents avec le schéma de base de données
4. **Documentation** : Maintenir la documentation à jour lors des changements d'architecture 
