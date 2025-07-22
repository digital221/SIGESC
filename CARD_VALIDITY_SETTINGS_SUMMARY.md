# 🇸🇳 SENID - Durées de Validité des Cartes Consulaires Paramétrables

## ✅ **Fonctionnalité Implémentée**

### 🎯 **Objectif**
Rendre les durées de validité des cartes consulaires paramétrables depuis les paramètres système, permettant une gestion flexible et centralisée des périodes de validité.

## 🔧 **Modifications Techniques**

### 1. **Nouveau Service - CardValidityService**
**Fichier** : `app/Services/CardValidityService.php`
- **Méthodes principales** :
  - `getValidityYears($cardType)` : Récupère la durée de validité pour un type de carte
  - `calculateExpiryDate($cardType, $issueDate)` : Calcule la date d'expiration
  - `getAllSettings()` : Récupère tous les paramètres de validité
  - `isCardExpiringSoon($expiryDate, $warningDays)` : Vérifie si une carte expire bientôt
  - `canRenewCard($expiryDate, $renewalPeriod)` : Vérifie si une carte peut être renouvelée

### 2. **Contrôleur des Paramètres Étendu**
**Fichier** : `app/Http/Controllers/SettingController.php`
- **Nouvelles méthodes** :
  - `updateCards(Request $request)` : Sauvegarde les paramètres des cartes
  - `getCardValiditySettings()` : API pour récupérer les paramètres
- **Validation** : Durées entre 1 et 20 ans, alertes entre 30 et 365 jours

### 3. **Contrôleur des Cartes Consulaires Mis à Jour**
**Fichier** : `app/Http/Controllers/ConsularCardController.php`
- **Remplacement** des durées codées en dur par l'utilisation du service
- **Calcul automatique** des dates d'expiration basé sur les paramètres
- **Support** pour le recalcul des dates lors des modifications

### 4. **Base de Données - Nouveaux Paramètres**
**Fichier** : `database/seeders/SettingsSeeder.php`
- **Paramètres ajoutés** :
  - `card_validity_standard` : 10 ans (par défaut)
  - `card_validity_urgent` : 5 ans (par défaut)
  - `card_validity_replacement` : 5 ans (par défaut)
  - `card_expiry_warning_days` : 90 jours (par défaut)
  - `card_renewal_period_days` : 180 jours (par défaut)
  - `auto_calculate_expiry` : Activé (par défaut)
  - `enable_expiry_notifications` : Activé (par défaut)
  - `allow_expired_card_renewal` : Désactivé (par défaut)

### 5. **Interface Utilisateur - Nouvel Onglet "Cartes"**
**Fichier** : `resources/views/settings/index.blade.php`

#### **Fonctionnalités de l'interface** :
- **Champs de durée** : Cartes standard, urgente, remplacement (1-20 ans)
- **Paramètres avancés** :
  - Alerte d'expiration (30-365 jours)
  - Période de renouvellement (90-365 jours)
- **Options** :
  - Calcul automatique des dates d'expiration
  - Notifications d'expiration
  - Renouvellement des cartes expirées
- **Aperçu en temps réel** des durées configurées
- **Statistiques** des cartes actives et expirantes

### 6. **Routes Ajoutées**
**Fichier** : `routes/web.php`
- `POST /settings/cards` : Sauvegarde des paramètres des cartes
- `GET /api/card-validity-settings` : API pour récupérer les paramètres

## 🎨 **Interface Utilisateur**

### **Onglet "Cartes" dans les Paramètres**
```
┌─────────────────────────────────────────────────────────────┐
│ ⚙️ Paramètres Système SENID                                │
├─────────────────────────────────────────────────────────────┤
│ [Général] [Consulat] [Email] [Sécurité] [Notifications]    │
│ [🆕 Cartes] [Sauvegarde]                                   │
├─────────────────────────────────────────────────────────────┤
│ 🔧 Durées de validité des cartes consulaires               │
│                                                             │
│ Carte standard: [10] années                                 │
│ Carte urgente:  [5]  années                                 │
│ Carte remplacement: [5] années                              │
│                                                             │
│ ⚙️ Paramètres avancés                                      │
│ Alerte d'expiration: [90] jours                             │
│ Période de renouvellement: [180] jours                      │
│                                                             │
│ ☑️ Calculer automatiquement les dates d'expiration         │
│ ☑️ Activer les notifications d'expiration                  │
│ ☐ Permettre le renouvellement des cartes expirées          │
│                                                             │
│ [💾 Sauvegarder les paramètres] [🔄 Réinitialiser]        │
└─────────────────────────────────────────────────────────────┘
```

### **Aperçu des Durées**
```
┌─────────────────────────────────┐
│ ℹ️ Aperçu des durées           │
├─────────────────────────────────┤
│ Carte Standard      [10 ans]    │
│ Usage normal                    │
│                                 │
│ Carte Urgente       [5 ans]     │
│ Traitement accéléré             │
│                                 │
│ Carte Remplacement  [5 ans]     │
│ Perte ou vol                    │
└─────────────────────────────────┘
```

## 🔄 **Fonctionnement**

### **Création d'une Nouvelle Carte**
1. Le système récupère la durée de validité depuis les paramètres
2. Calcule automatiquement la date d'expiration
3. Applique les règles configurées

### **Modification des Paramètres**
1. L'administrateur accède à l'onglet "Cartes" dans les paramètres
2. Modifie les durées de validité selon les besoins
3. Configure les alertes et notifications
4. Sauvegarde les modifications
5. Les nouvelles cartes utilisent automatiquement les nouveaux paramètres

### **Gestion des Notifications**
- **Alertes d'expiration** : Configurables (30-365 jours avant expiration)
- **Période de renouvellement** : Définit quand une carte peut être renouvelée
- **Notifications automatiques** : Peuvent être activées/désactivées

## 📊 **Avantages**

### **Flexibilité**
- ✅ Durées de validité adaptables selon les besoins consulaires
- ✅ Paramètres différents pour chaque type de carte
- ✅ Configuration centralisée et facile à modifier

### **Gestion Proactive**
- ✅ Alertes d'expiration configurables
- ✅ Période de renouvellement personnalisable
- ✅ Notifications automatiques

### **Conformité**
- ✅ Respect des réglementations consulaires variables
- ✅ Adaptation aux accords bilatéraux
- ✅ Gestion des cas d'urgence et de remplacement

## 🔧 **Configuration Recommandée**

### **Durées Standard**
- **Carte Standard** : 10 ans (usage normal)
- **Carte Urgente** : 5 ans (traitement accéléré)
- **Carte Remplacement** : 5 ans (perte/vol)

### **Alertes et Notifications**
- **Alerte d'expiration** : 90 jours avant expiration
- **Période de renouvellement** : 180 jours avant expiration
- **Notifications automatiques** : Activées

## ✅ **Tests et Validation**

### **Fonctionnalités Testées**
- ✅ Sauvegarde des paramètres via l'interface
- ✅ Calcul automatique des dates d'expiration
- ✅ Aperçu en temps réel des modifications
- ✅ Validation des données (limites min/max)
- ✅ Intégration avec le système de création de cartes

### **Compatibilité**
- ✅ Compatible avec les cartes existantes
- ✅ Migration transparente des paramètres
- ✅ Pas d'impact sur les cartes déjà émises

## 🚀 **Prochaines Étapes Possibles**

1. **Notifications par Email** : Alertes automatiques d'expiration
2. **Rapports d'Expiration** : Dashboard des cartes expirantes
3. **Historique des Modifications** : Traçabilité des changements de paramètres
4. **Paramètres par Consulat** : Durées différentes selon le consulat
5. **API REST** : Gestion des paramètres via API

---

**Status** : ✅ **Implémenté et Fonctionnel**  
**Version** : SENID v1.0.0  
**Date** : 27 Mai 2025 
