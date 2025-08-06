# 🧪 GUIDE DE TEST - MODULE ÉLECTIONS SIGESC

---

## 🎯 OBJECTIF

Ce guide vous permet de tester toutes les fonctionnalités du module Elections SIGESC pour valider son bon fonctionnement.

---

## ✅ PRÉ-REQUIS

### 1. Vérifications Techniques
- ✅ **Routes activées** : 100+ routes Elections disponibles
- ✅ **Permissions créées** : 55 permissions configurées
- ✅ **Rôles définis** : 5 rôles spécialisés
- ✅ **Admin configuré** : Permissions attribuées

### 2. Accès Administrateur
- **URL de connexion** : `/login`
- **Email** : `admin@senid.local`
- **Mot de passe** : [Votre mot de passe admin]

---

## 🗳️ PLAN DE TEST COMPLET

### Phase 1 - Test d'Accès (5 minutes)

#### 1.1 Connexion et Navigation
1. **Se connecter** avec le compte admin
2. **Naviguer vers** `/elections` 
3. **Vérifier l'affichage** du dashboard Elections
4. **Tester les liens** du menu Elections

#### 1.2 URLs à Tester
```
✅ /elections                    - Liste des scrutins
✅ /elections/dashboard          - Dashboard principal  
✅ /elections/create             - Créer un scrutin
✅ /elections/bureaux            - Bureaux de vote
✅ /elections/electeurs          - Gestion électeurs
✅ /elections/candidats          - Gestion candidats
✅ /elections/agents             - Agents électoraux
✅ /elections/observateurs       - Observateurs
✅ /elections/incidents          - Incidents électoraux
✅ /elections/resultats          - Résultats
```

#### Résultat Attendu
- ✅ Toutes les pages se chargent sans erreur 404
- ✅ Interface moderne et responsive
- ✅ Menus et navigation fonctionnels

---

### Phase 2 - Test Fonctionnel (30 minutes)

#### 2.1 Création d'un Scrutin de Test

**Étapes :**
1. Aller sur `/elections/create`
2. Remplir le formulaire :
   - **Titre** : "Test Élection Présidentielle 2025"
   - **Type** : Présidentielle
   - **Date** : Date future
   - **Description** : "Scrutin de test pour validation"
   - **Zones concernées** : ["France", "Espagne", "Italie"]
3. **Sauvegarder** le scrutin

**Résultat Attendu :**
- ✅ Scrutin créé avec succès
- ✅ Redirection vers la liste des scrutins
- ✅ Nouveau scrutin visible dans la liste

#### 2.2 Configuration des Bureaux de Vote

**Étapes :**
1. Aller sur `/elections/bureaux/create`
2. Créer 3 bureaux de test :

**Bureau 1 :**
- **Nom** : "Consulat Paris - Bureau 1"
- **Code** : "PAR-001"
- **Pays** : "France"
- **Ville** : "Paris"
- **Adresse** : "18 Avenue Marceau, 75008 Paris"
- **Capacité** : 500

**Bureau 2 :**
- **Nom** : "Consulat Madrid - Bureau 1"
- **Code** : "MAD-001"
- **Pays** : "Espagne"
- **Ville** : "Madrid"
- **Capacité** : 300

**Bureau 3 :**
- **Nom** : "Consulat Rome - Bureau 1"
- **Code** : "ROM-001"
- **Pays** : "Italie"
- **Ville** : "Rome"
- **Capacité** : 400

**Résultat Attendu :**
- ✅ 3 bureaux créés avec succès
- ✅ Géolocalisation fonctionnelle (si configurée)
- ✅ Bureaux visibles dans la liste

#### 2.3 Ajout des Candidats

**Étapes :**
1. Aller sur `/elections/candidats/create`
2. Créer 4 candidats de test :

**Candidat 1 :**
- **Nom** : "Amadou FALL"
- **Numéro bulletin** : 1
- **Parti** : "Parti de l'Unité"
- **Couleur** : #e74c3c (rouge)

**Candidat 2 :**
- **Nom** : "Fatou DIOP"
- **Numéro bulletin** : 2
- **Parti** : "Alliance Démocratique"
- **Couleur** : #3498db (bleu)

**Candidat 3 :**
- **Nom** : "Ousmane NDIAYE"
- **Numéro bulletin** : 3
- **Parti** : "Mouvement du Progrès"
- **Couleur** : #2ecc71 (vert)

**Candidat 4 :**
- **Nom** : "Awa SARR"
- **Numéro bulletin** : 4
- **Parti** : "Coalition Nationale"
- **Couleur** : #f39c12 (orange)

**Résultat Attendu :**
- ✅ 4 candidats créés avec succès
- ✅ Numérotation automatique des bulletins
- ✅ Couleurs de représentation configurées

#### 2.4 Inscription d'Électeurs de Test

**Étapes :**
1. Aller sur `/elections/electeurs/create`
2. Créer 10 électeurs de test répartis sur les 3 bureaux
3. Utiliser des données fictives mais réalistes

**Exemple d'électeur :**
- **Nom** : "DIALLO"
- **Prénom** : "Mamadou"
- **Date naissance** : 1985-03-15
- **CNI** : 1234567890123
- **Téléphone** : +33123456789
- **Email** : mamadou.diallo@test.com
- **Bureau** : Paris - Bureau 1

**Résultat Attendu :**
- ✅ 10 électeurs créés avec succès
- ✅ Affectation automatique aux bureaux
- ✅ Validation des données

#### 2.5 Test des Agents Électoraux

**Étapes :**
1. Aller sur `/elections/agents/create`
2. Créer 3 agents (1 par bureau)
3. Assigner chaque agent à son bureau

**Résultat Attendu :**
- ✅ Agents créés et assignés
- ✅ Système de certification fonctionnel

#### 2.6 Test des Observateurs

**Étapes :**
1. Aller sur `/elections/observateurs/create`
2. Créer 2 observateurs de test
3. Tester le système d'accréditation

**Résultat Attendu :**
- ✅ Observateurs créés avec succès
- ✅ Processus d'accréditation fonctionnel

---

### Phase 3 - Test du Processus Électoral (20 minutes)

#### 3.1 Activation du Scrutin

**Étapes :**
1. Retourner sur la liste des scrutins
2. Cliquer sur "Activer" pour le scrutin de test
3. Vérifier le changement de statut

**Résultat Attendu :**
- ✅ Scrutin activé avec succès
- ✅ Statut passé à "Actif"
- ✅ Notifications envoyées (si UltraMsg configuré)

#### 3.2 Ouverture des Bureaux

**Étapes :**
1. Aller sur `/elections/bureaux`
2. Ouvrir les 3 bureaux de test
3. Vérifier les changements de statut

**Résultat Attendu :**
- ✅ Bureaux ouverts avec succès
- ✅ Statuts mis à jour
- ✅ Logs d'activité créés

#### 3.3 Simulation de Votes

**Étapes :**
1. Aller sur `/elections/votes/interface`
2. Enregistrer quelques votes de test
3. Répartir les votes entre les candidats

**Votes suggérés :**
- Candidat 1 : 3 votes
- Candidat 2 : 4 votes  
- Candidat 3 : 2 votes
- Candidat 4 : 1 vote

**Résultat Attendu :**
- ✅ Votes enregistrés avec succès
- ✅ Sécurité anti-double vote
- ✅ Mise à jour des statistiques

#### 3.4 Test des Incidents

**Étapes :**
1. Aller sur `/elections/incidents/create`
2. Créer un incident de test :
   - **Type** : Technique
   - **Gravité** : Moyen
   - **Description** : "Test de signalement d'incident"
   - **Bureau** : Paris - Bureau 1

**Résultat Attendu :**
- ✅ Incident créé avec succès
- ✅ Workflow de résolution accessible
- ✅ Notifications envoyées

---

### Phase 4 - Test des Résultats (15 minutes)

#### 4.1 Consultation des Résultats

**Étapes :**
1. Aller sur `/elections/resultats/dashboard`
2. Vérifier l'affichage des statistiques
3. Tester les graphiques interactifs

**Résultat Attendu :**
- ✅ Dashboard temps réel fonctionnel
- ✅ Graphiques ApexCharts chargés
- ✅ Statistiques correctes

#### 4.2 Fermeture et Consolidation

**Étapes :**
1. Fermer tous les bureaux de vote
2. Consolider les résultats
3. Valider les résultats finaux

**Résultat Attendu :**
- ✅ Bureaux fermés avec succès
- ✅ Consolidation automatique
- ✅ Résultats validés

#### 4.3 Test du Mode TV

**Étapes :**
1. Aller sur `/elections/{scrutin}/tv-mode`
2. Vérifier l'affichage en mode kiosque
3. Tester l'auto-refresh

**Résultat Attendu :**
- ✅ Interface TV moderne et attractive
- ✅ Graphiques et animations fonctionnels
- ✅ Auto-refresh toutes les 30 secondes

---

### Phase 5 - Test des Exports (10 minutes)

#### 5.1 Exports des Résultats

**Étapes :**
1. Tester l'export PDF des résultats
2. Tester l'export CSV des données
3. Tester l'export Excel complet

**URLs à tester :**
- `/elections/resultats/export/pdf`
- `/elections/resultats/export/csv`
- `/elections/resultats/export/excel`

**Résultat Attendu :**
- ✅ Fichiers générés avec succès
- ✅ Données complètes et formatées
- ✅ Téléchargement fonctionnel

#### 5.2 Exports des Électeurs

**Étapes :**
1. Tester l'export de la liste des électeurs
2. Vérifier les différents formats

**Résultat Attendu :**
- ✅ Listes exportées correctement
- ✅ Filtrage par statut fonctionnel

---

## 📊 GRILLE DE VALIDATION

### Fonctionnalités Principales

| Fonctionnalité | Statut | Notes |
|----------------|--------|-------|
| **Gestion des scrutins** | ⬜ | Création, modification, activation |
| **Bureaux de vote** | ⬜ | CRUD complet + géolocalisation |
| **Gestion des électeurs** | ⬜ | Inscription, validation, affectation |
| **Gestion des candidats** | ⬜ | Ajout, médias, numérotation |
| **Agents électoraux** | ⬜ | Création, certification, assignation |
| **Observateurs** | ⬜ | Enregistrement, accréditation |
| **Interface de vote** | ⬜ | Saisie, sécurité, validation |
| **Gestion des incidents** | ⬜ | Signalement, workflow, résolution |
| **Dashboard résultats** | ⬜ | Temps réel, graphiques, analytics |
| **Mode TV/Kiosque** | ⬜ | Affichage public, auto-refresh |
| **Exports** | ⬜ | PDF, CSV, Excel multi-formats |
| **Notifications** | ⬜ | UltraMsg, alertes automatiques |

### Aspects Techniques

| Aspect | Statut | Notes |
|--------|--------|-------|
| **Routes accessibles** | ⬜ | 100+ routes fonctionnelles |
| **Permissions** | ⬜ | 55 permissions granulaires |
| **Rôles** | ⬜ | 5 rôles spécialisés |
| **Interface responsive** | ⬜ | Mobile, tablette, desktop |
| **Performance** | ⬜ | Temps de chargement < 3s |
| **Sécurité** | ⬜ | Middleware, validation, audit |

---

## 🚨 PROBLÈMES POTENTIELS

### Erreurs Communes
1. **404 sur les routes** → Vérifier que les routes sont bien ajoutées
2. **403 Forbidden** → Vérifier les permissions de l'utilisateur
3. **500 Internal Error** → Vérifier les logs Laravel
4. **Graphiques non affichés** → Vérifier ApexCharts et assets

### Solutions Rapides
```bash
# Vider les caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Vérifier les permissions
php artisan permission:cache-reset

# Vérifier les logs
tail -f storage/logs/laravel.log
```

---

## ✅ VALIDATION FINALE

### Critères de Succès
- ✅ **Toutes les fonctionnalités** testées avec succès
- ✅ **Interface utilisateur** moderne et intuitive
- ✅ **Performance** acceptable (< 3s par page)
- ✅ **Sécurité** et permissions fonctionnelles
- ✅ **Exports** générés correctement
- ✅ **Mode TV** opérationnel

### Prêt pour Production
Une fois tous les tests validés, le module Elections SIGESC est prêt pour un déploiement en production.

---

## 📞 SUPPORT

### En cas de problème
1. **Vérifier les logs** : `storage/logs/laravel.log`
2. **Contrôler les permissions** : Utilisateur admin avec rôle `election_manager`
3. **Valider la configuration** : Base de données, cache, assets
4. **Consulter la documentation** : Fichiers MD créés

### Contacts Techniques
- **Documentation** : Fichiers CAHIER_DES_CHARGES_ELECTIONS.md
- **Analyse** : ANALYSE_COMPARATIVE_ELECTIONS.md
- **Synthèse** : SYNTHESE_FINALE_ELECTIONS.md

---

**🎊 Bon test du module Elections SIGESC !**

---

**Document créé par** : Cascade AI Assistant  
**Date** : 26 juillet 2025  
**Version** : 1.0
