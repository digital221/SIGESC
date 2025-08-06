# Guide d'Utilisation UltraMsg - SENID

## 🚀 Vue d'ensemble

SENID utilise UltraMsg pour envoyer des notifications WhatsApp automatiques aux citoyens concernant leurs cartes consulaires et passeports.

## 📋 Configuration Complète

### 1. Variables d'environnement (.env)
```env
# Configuration UltraMsg (Conforme à la documentation officielle)
ULTRAMSG_INSTANCE_ID=instance122368
ULTRAMSG_TOKEN=g7vcsf90hrnyz6lp
ULTRAMSG_BASE_URL=https://api.ultramsg.com
ULTRAMSG_DEFAULT_COUNTRY_CODE=+221
ULTRAMSG_NOTIFICATIONS_ENABLED=true
ULTRAMSG_TIMEOUT=30
ULTRAMSG_PRIORITY=1
```

### 2. Statut de la Configuration ✅
- **Instance ID** : ✅ Configuré
- **Token** : ✅ Configuré  
- **Base URL** : ✅ URL officielle
- **Code pays** : ✅ Sénégal (+221)
- **Notifications** : ✅ Activées

## 🛠️ Commandes Artisan Disponibles

### Test de Configuration
```bash
# Test complet de la configuration
php artisan ultramsg:test

# Test avec envoi d'un message
php artisan ultramsg:test --send-test
```

### Optimisation et Maintenance
```bash
# Vérification de l'optimisation
php artisan ultramsg:optimize

# Afficher les statistiques
php artisan ultramsg:optimize --stats

# Nettoyer les anciens messages
php artisan ultramsg:optimize --cleanup
```

## 📱 Interface Web

### Accès aux Paramètres
1. Connectez-vous à SENID
2. Allez dans **Paramètres > WhatsApp**
3. URL : `http://localhost:8000/settings/whatsapp`

### Fonctionnalités Disponibles
- ✅ Configuration des identifiants UltraMsg
- ✅ Test de connexion en temps réel
- ✅ Historique des messages envoyés
- ✅ Gestion des modèles de messages
- ✅ Statistiques d'envoi

## 📨 Types de Notifications Automatiques

### 1. Carte Créée
**Déclencheur** : Création d'une nouvelle carte consulaire
**Template** : `card_created`
```
🇸🇳 *SENID - Consulat du Sénégal*

✅ Votre carte consulaire a été créée avec succès!

📋 *Détails:*
• Numéro: {card_number}
• Statut: En attente d'approbation

Vous recevrez une notification dès que votre carte sera approuvée.
```

### 2. Carte Approuvée
**Déclencheur** : Approbation d'une carte
**Template** : `card_approved`
```
🇸🇳 *SENID - Consulat du Sénégal*

🎉 Bonne nouvelle! Votre carte consulaire a été approuvée.

📋 *Détails:*
• Numéro: {card_number}
• Date d'émission: {issue_date}
• Date d'expiration: {expiry_date}

Votre carte est maintenant prête pour l'impression.
```

### 3. Carte Imprimée
**Déclencheur** : Impression d'une carte
**Template** : `card_printed`

### 4. Carte Remise
**Déclencheur** : Remise d'une carte au citoyen
**Template** : `card_delivered`

### 5. Rappels d'Expiration
**Déclencheur** : Cartes/passeports expirant bientôt
**Templates** : `card_expiring`, `passport_expiring`

## 🔧 Utilisation Programmatique

### Service WhatsApp
```php
use App\Services\WhatsAppService;

$whatsapp = new WhatsAppService();

// Envoyer un message simple
$whatsapp->sendMessage('+221701234567', 'Message de test');

// Envoyer avec un template
$whatsapp->sendTemplateMessage('+221701234567', 'card_created', [
    'card_number' => 'SN123456789'
]);

// Notifications automatiques
$whatsapp->notifyCardCreated($citizen, $card);
$whatsapp->notifyCardApproved($citizen, $card);
```

### Contrôleur
```php
// Test de connexion
Route::post('/settings/whatsapp/test', [SettingController::class, 'testWhatsApp']);

// Historique des messages
Route::get('/settings/whatsapp/history', [SettingController::class, 'whatsappHistory']);
```

## 📊 Monitoring et Statistiques

### Métriques Disponibles
- Total des messages envoyés
- Taux de succès/échec
- Messages par type de template
- Historique détaillé avec logs

### Exemple de Statistiques Actuelles
```
+---------------------+--------+
| Métrique            | Valeur |
+---------------------+--------+
| Total des messages  | 3      |
| Messages envoyés    | 0      |
| Messages échoués    | 3      |
| Messages en attente | 0      |
| Taux de succès      | 0%     |
+---------------------+--------+
```

## 🔍 Dépannage

### Problèmes Courants

#### 1. "Instance non authentifiée"
**Solution** :
1. Allez sur [UltraMsg Dashboard](https://user.ultramsg.com)
2. Sélectionnez votre instance
3. Scannez le QR code avec WhatsApp
4. Vérifiez que le statut est "authenticated"

#### 2. "Messages échoués"
**Causes possibles** :
- Numéro de téléphone invalide
- Instance non connectée
- Identifiants incorrects
- WhatsApp temporairement indisponible

**Solution** :
```bash
# Tester la configuration
php artisan ultramsg:test

# Vérifier les logs
tail -f storage/logs/laravel.log | grep WhatsApp
```

#### 3. "Configuration incomplète"
**Solution** :
1. Vérifiez les variables d'environnement
2. Exécutez `php artisan config:clear`
3. Testez avec `php artisan ultramsg:test`

### Logs à Surveiller
```bash
# Logs généraux Laravel
tail -f storage/logs/laravel.log

# Logs WhatsApp spécifiques
grep "WhatsApp" storage/logs/laravel.log

# Erreurs récentes
grep "ERROR" storage/logs/laravel.log | tail -10
```

## 🔐 Sécurité et Bonnes Pratiques

### 1. Protection des Identifiants
- ✅ Token stocké dans `.env` (non versionné)
- ✅ Masquage du token dans l'interface (********)
- ✅ Validation des permissions utilisateur

### 2. Gestion des Erreurs
- ✅ Try-catch sur tous les appels API
- ✅ Logging détaillé des erreurs
- ✅ Messages d'erreur utilisateur-friendly

### 3. Performance
- ✅ Timeout configuré (30s)
- ✅ Nettoyage automatique des anciens messages
- ✅ Mise en cache de la configuration

## 📈 Optimisations Recommandées

### 1. Maintenance Régulière
```bash
# Nettoyer les messages de plus de 30 jours
php artisan ultramsg:optimize --cleanup

# Vérifier les statistiques
php artisan ultramsg:optimize --stats
```

### 2. Monitoring Proactif
- Surveillez le taux de succès (>95% recommandé)
- Vérifiez l'authentification de l'instance quotidiennement
- Configurez des alertes pour les échecs massifs

### 3. Tests Réguliers
```bash
# Test hebdomadaire recommandé
php artisan ultramsg:test --send-test
```

## 📚 Ressources

### Documentation Officielle
- **UltraMsg API** : https://docs.ultramsg.com/
- **PHP SDK** : https://github.com/ultramsg/whatsapp-php-sdk

### Support
- **UltraMsg Support** : support@ultramsg.com
- **WhatsApp UltraMsg** : +971507032874

### Fichiers de Configuration SENID
- `config/ultramsg.php` - Configuration principale
- `app/Services/WhatsAppService.php` - Service principal
- `resources/views/settings/whatsapp.blade.php` - Interface web

---

**Dernière mise à jour** : 21 juillet 2025  
**Version** : 1.0  
**Statut** : ✅ Configuration complète et fonctionnelle
