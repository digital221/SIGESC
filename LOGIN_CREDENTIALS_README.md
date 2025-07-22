# Identifiants de connexion SENID

## Problème résolu

L'erreur "These credentials do not match our records" (Ces identifiants ne correspondent pas à nos enregistrements) a été résolue en créant des utilisateurs de test dans la base de données.

## Utilisateurs créés

### 1. Administrateur Principal
- **Email :** `admin@senid.sn`
- **Mot de passe :** `password`
- **Rôle :** Administrateur
- **Nom :** Administrateur SENID

### 2. Agent Consulaire
- **Email :** `agent@senid.sn`
- **Mot de passe :** `password`
- **Rôle :** Agent
- **Nom :** Agent Consulaire

## Instructions de connexion

1. **Aller sur la page de connexion :** `http://127.0.0.1:8000/login`
2. **Utiliser les identifiants :**
   - Email : `admin@senid.sn`
   - Mot de passe : `password`
3. **Cliquer sur "Se connecter"**

## Commandes utilisées pour créer les utilisateurs

```bash
# Utilisateur administrateur
php artisan tinker --execute="App\Models\User::create(['name' => 'Administrateur SENID', 'email' => 'admin@senid.sn', 'password' => bcrypt('password')]);"

# Utilisateur agent
php artisan tinker --execute="App\Models\User::create(['name' => 'Agent Consulaire', 'email' => 'agent@senid.sn', 'password' => bcrypt('password'), 'role' => 'agent']);"
```

## Vérification des utilisateurs

Pour vérifier que les utilisateurs existent :

```bash
php artisan tinker --execute="App\Models\User::all()->pluck('email', 'name');"
```

## Fonctionnalités disponibles après connexion

### Administrateur (`admin@senid.sn`)
- ✅ Gestion des citoyens
- ✅ Gestion des cartes consulaires
- ✅ Rapports et statistiques
- ✅ Paramètres système
- ✅ Gestion des utilisateurs
- ✅ Notifications

### Agent (`agent@senid.sn`)
- ✅ Gestion des citoyens
- ✅ Gestion des cartes consulaires
- ✅ Consultation des rapports
- ✅ Notifications

## Sécurité

⚠️ **Important :** Ces identifiants sont pour le développement uniquement. En production :

1. **Changez les mots de passe** par défaut
2. **Utilisez des mots de passe forts**
3. **Activez l'authentification à deux facteurs** si disponible
4. **Limitez les accès** selon les rôles

## Données de test disponibles

La base de données contient également :
- ✅ **100 citoyens** de test
- ✅ **80 cartes consulaires** de test
- ✅ **Paramètres système** configurés
- ✅ **Menu de navigation** fonctionnel

## Dépannage

### Si la connexion ne fonctionne toujours pas :

1. **Vérifier que le serveur fonctionne :**
   ```bash
   ./start-server.sh
   ```

2. **Vider les caches :**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   ```

3. **Vérifier la base de données :**
   ```bash
   php artisan tinker --execute="App\Models\User::count();"
   ```

## Statut final

✅ **Utilisateurs créés avec succès**  
✅ **Identifiants de connexion fonctionnels**  
✅ **Accès à l'application possible**  
✅ **Données de test disponibles**

## Prochaines étapes

1. **Se connecter** avec `admin@senid.sn` / `password`
2. **Explorer le dashboard** et les fonctionnalités
3. **Tester la gestion des citoyens** et cartes consulaires
4. **Configurer les paramètres** selon vos besoins 
