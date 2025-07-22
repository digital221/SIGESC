# Documentation des corrections - Application SENID

## Résumé des problèmes initiaux
- Connexion MySQL refusée (`SQLSTATE[HY000] [2002] Connection refused`)
- Problème d'affichage des aperçus (preview) des cartes consulaires
- Base de données inexistante
- Erreurs d'autorisation et de permissions

## 1. Correction de la connexion à la base de données

### Diagnostic
- Test de connexion via script `test_mysql.php` a révélé:
  * Base de données `senid` n'existait pas
  * Connexion TCP/IP refusée sur 127.0.0.1:8889
  * Connexions via socket et localhost possibles

### Actions effectuées
1. Création de la base de données manquante:
   ```bash
   /Applications/MAMP/Library/bin/mysql -u root -proot -e "CREATE DATABASE IF NOT EXISTS senid;"
   ```

2. Modification du fichier `.env` pour utiliser la connexion via localhost:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=8889
   DB_DATABASE=senid
   DB_USERNAME=root
   DB_PASSWORD=root
   ```

3. Suppression des entrées DB dupliquées dans le fichier .env

4. Application des migrations pour créer la structure de la base de données:
   ```bash
   /Applications/MAMP/bin/php/php8.2.4/bin/php artisan migrate
   ```

## 2. Création d'un utilisateur administrateur

### Actions effectuées
1. Création du script `create_user.php` et exécution pour ajouter un utilisateur admin:
   ```php
   $user = new User();
   $user->name = 'Admin';
   $user->email = 'admin@senid.local';
   $user->password = Hash::make('password123');
   $user->email_verified_at = now();
   $user->remember_token = Str::random(10);
   $user->save();
   ```

2. Mise à jour de la page de connexion (`resources/views/auth/login.blade.php`) pour afficher les informations du compte de démonstration:
   ```
   Email: admin@senid.local
   Mot de passe: password123
   ```

## 3. Configuration des permissions et des rôles

### Diagnostic
- Erreur: `There is no permission named 'view_citizens' for guard 'web'`
- Le modèle User utilise Spatie Permission via le trait `HasRoles`
- La table `users` a également une colonne `role` de type enum('super_admin','admin','agent')
- Incohérence entre les noms de rôles (`super-admin` vs `super_admin`)

### Actions effectuées
1. Création des permissions nécessaires via le script `setup_permissions.php`:
   - Permissions pour les citoyens: view, create, edit, delete
   - Permissions pour les cartes consulaires: view, create, edit, print, validate, delete
   - Permissions pour les utilisateurs: view, create, edit, delete
   - Autres permissions: dashboard, settings, reports, activity logs

2. Création des rôles et attribution des permissions:
   - super-admin: toutes les permissions
   - agent: permissions limitées
   - receptionist: permissions très limitées

3. Correction de l'incohérence de noms de rôles via le script `fix_user_roles.php`:
   - Mise à jour de la colonne `role` de l'utilisateur vers `super_admin`
   - Création d'un nouveau rôle Spatie `super_admin`
   - Transfert des permissions de l'ancien rôle vers le nouveau
   - Attribution du nouveau rôle à l'utilisateur admin

## 4. Nettoyage du cache

```bash
/Applications/MAMP/bin/php/php8.2.4/bin/php artisan cache:clear
/Applications/MAMP/bin/php/php8.2.4/bin/php artisan view:clear
/Applications/MAMP/bin/php/php8.2.4/bin/php artisan config:clear
/Applications/MAMP/bin/php/php8.2.4/bin/php artisan permission:cache-reset
```

## Informations de connexion

- **URL**: http://127.0.0.1:8000/login
- **Email**: admin@senid.local
- **Mot de passe**: password123

## Notes importantes

- Après toute modification des rôles et permissions, il est nécessaire de se déconnecter et se reconnecter
- Le serveur Laravel peut être démarré en mode local avec:
  ```bash
  /Applications/MAMP/bin/php/php8.2.4/bin/php artisan serve
  ```
- Pour un accès réseau, utiliser:
  ```bash
  /Applications/MAMP/bin/php/php8.2.4/bin/php artisan serve --host=10.0.0.222
  ```
- La prévisualisation des cartes consulaires a été modifiée pour fonctionner même sans connexion à la base de données

---

Documentation créée le 10 juin 2025
