# Migration vers l'Architecture Consulat Unique

## Vue d'ensemble

SENID a été migré d'une architecture multi-consulats vers une architecture consulat unique. Chaque installation de SENID gère maintenant un seul consulat ou ambassade.

## Changements effectués

### 1. Suppression des fichiers liés aux consulats multiples

Les fichiers suivants ont été supprimés :
- `app/Http/Controllers/ConsulateController.php`
- `app/Models/Consulate.php`
- `app/Services/ConsulateService.php`
- `app/Repositories/ConsulateRepository.php`
- `app/Contracts/ConsulateRepositoryInterface.php`
- `app/Contracts/ConsulateServiceInterface.php`
- `database/seeders/ConsulateSeeder.php`
- `database/factories/ConsulateFactory.php`
- `resources/views/consulates/` (dossier complet)

### 2. Mise à jour des routes

Suppression des routes liées aux consulats :
- `Route::resource('consulates', ConsulateController::class)`
- Routes d'import/export des consulats
- Routes de rapports par consulat

### 3. Mise à jour du menu

Suppression de la section "Consulats" du menu vertical et des rapports par consulat.

### 4. Mise à jour des modèles

#### Modèle Citizen
- Suppression de la relation `belongsTo(Consulate::class)`
- Ajout d'un attribut `consulate` qui retourne les informations du consulat depuis la configuration

### 5. Mise à jour des contrôleurs

#### CitizenController
- Suppression des références aux consulats multiples
- Utilisation de `consulate_id = 1` fixe
- Génération du code citoyen basée sur la configuration du consulat

#### DashboardController
- Suppression des statistiques multi-consulats
- Adaptation pour un seul consulat
- Utilisation de `ConsulateConfigService` pour les informations du consulat

### 6. Mise à jour des seeders

#### CitizenSeeder
- Utilisation de `consulate_id = 1` fixe

#### ConsularCardSeeder
- Utilisation de `consulate_id = 1` fixe

#### DatabaseSeeder
- Suppression de `ConsulateSeeder::class`
- Ajout de `SettingSeeder::class`

### 7. Migration de base de données

Création de la migration `2024_12_20_000000_remove_consulates_table_and_update_citizens.php` :
- Mise à jour de tous les `consulate_id` vers 1
- Suppression de la table `consulates`

### 8. Configuration du consulat

La configuration du consulat se fait maintenant via :
- Variables d'environnement (`.env`)
- Interface web (`/settings/consulate`)
- Service `ConsulateConfigService`

## Configuration requise

### Variables d'environnement

Ajoutez ces variables à votre fichier `.env` :

```env
# Configuration du Consulat
CONSULAT_NAME="Consulat du Sénégal"
CONSULAT_TYPE="consulat"
CONSULAT_CITY="Paris"
CONSULAT_COUNTRY="France"
CONSULAT_CODE="PAR"
CONSULAT_ADDRESS="14 Avenue Robert Schuman, 92100 Boulogne-Billancourt"
CONSULAT_PHONE="+33 1 47 05 39 45"
CONSULAT_EMAIL="contact@consulat-senegal-paris.fr"
CONSULAT_WEBSITE="https://consulat-senegal-paris.fr"
CONSULAT_LOGO="/assets/img/sceausenegal.svg"
```

### Interface de configuration

Accédez à `/settings/consulate` pour configurer votre consulat via l'interface web.

## Avantages de cette architecture

1. **Simplicité** : Plus de gestion complexe de multiples consulats
2. **Performance** : Moins de jointures et de requêtes complexes
3. **Sécurité** : Isolation complète des données par installation
4. **Maintenance** : Plus facile à maintenir et déployer
5. **Personnalisation** : Chaque consulat peut personnaliser son instance

## Migration des données existantes

Si vous aviez des données existantes avec plusieurs consulats :

1. Sauvegardez votre base de données
2. Exécutez la migration : `php artisan migrate`
3. Configurez votre consulat principal via l'interface web
4. Vérifiez que toutes les données sont correctement migrées

## Support

Pour toute question concernant cette migration, consultez la documentation ou contactez le support technique. 
