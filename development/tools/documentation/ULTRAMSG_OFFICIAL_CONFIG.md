# Configuration UltraMsg - Basée sur la Documentation Officielle

## 📋 Paramètres Requis (Documentation Officielle)

Selon la [documentation officielle UltraMsg](https://docs.ultramsg.com/), les paramètres suivants sont **obligatoires** :

### 1. **Instance ID** ✅
- **Variable** : `ULTRAMSG_INSTANCE_ID`
- **Description** : Identifiant unique de votre instance WhatsApp
- **Format** : `instance1150` (exemple)
- **Obtention** : Via votre compte UltraMsg > Instances

### 2. **Token** ✅
- **Variable** : `ULTRAMSG_TOKEN`
- **Description** : Jeton d'authentification pour l'API
- **Format** : `tof7lsdJasdloaa57e` (exemple)
- **Obtention** : Via votre compte UltraMsg > Instance Settings

### 3. **Base URL** ✅
- **Variable** : `ULTRAMSG_BASE_URL`
- **Description** : URL de base de l'API UltraMsg
- **Valeur** : `https://api.ultramsg.com` (officielle)

## 🔧 Configuration Actuelle SENID

### Variables d'environnement (.env)
```env
# Configuration UltraMsg (selon documentation officielle)
ULTRAMSG_INSTANCE_ID=instance122368
ULTRAMSG_TOKEN=g7vcsf90hrnyz6lp
ULTRAMSG_BASE_URL=https://api.ultramsg.com
ULTRAMSG_DEFAULT_COUNTRY_CODE=+221
ULTRAMSG_NOTIFICATIONS_ENABLED=true
ULTRAMSG_TIMEOUT=30
ULTRAMSG_PRIORITY=1
```

### Structure de configuration (config/ultramsg.php)
```php
return [
    // Paramètres obligatoires selon documentation officielle
    'instance_id' => env('ULTRAMSG_INSTANCE_ID', ''),
    'token' => env('ULTRAMSG_TOKEN', ''),
    'base_url' => env('ULTRAMSG_BASE_URL', 'https://api.ultramsg.com'),
    
    // Paramètres additionnels
    'timeout' => env('ULTRAMSG_TIMEOUT', 30),
    'priority' => env('ULTRAMSG_PRIORITY', 1),
    
    // Configuration des notifications
    'notifications' => [
        'enabled' => filter_var(env('ULTRAMSG_NOTIFICATIONS_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN),
        'default_country_code' => env('ULTRAMSG_DEFAULT_COUNTRY_CODE', '+221'),
    ],
];
```

## 📚 Utilisation selon Documentation Officielle

### Exemple de base (PHP SDK)
```php
<?php
require_once ('vendor/autoload.php');

$ultramsg_token = "tof7lsdJasdloaa57e"; // Votre token
$instance_id = "instance1150"; // Votre instance ID

$client = new UltraMsg\WhatsAppApi($ultramsg_token, $instance_id);

$to = "+221701234567";
$body = "Hello world";
$api = $client->sendChatMessage($to, $body);

print_r($api);
```

### Structure de l'URL API
```
https://api.ultramsg.com/{instance_id}/messages/chat
```

## ✅ Validation de la Configuration

### Champs obligatoires présents :
- [x] **Instance ID** : `instance122368`
- [x] **Token** : `g7vcsf90hrnyz6lp`
- [x] **Base URL** : `https://api.ultramsg.com`

### Champs optionnels configurés :
- [x] **Code pays par défaut** : `+221` (Sénégal)
- [x] **Notifications activées** : `true`
- [x] **Timeout** : `30` secondes
- [x] **Priorité** : `1`

## 🚀 Étapes de Configuration

### 1. Créer un compte UltraMsg
1. Allez sur [UltraMsg.com](https://ultramsg.com)
2. Créez un compte
3. Connectez-vous au dashboard

### 2. Créer une instance
1. Allez dans "Instances"
2. Créez une nouvelle instance
3. Notez l'**Instance ID**

### 3. Obtenir le token
1. Cliquez sur votre instance
2. Allez dans "Settings"
3. Copiez le **Token**

### 4. Scanner le QR Code
1. Scannez le QR code avec WhatsApp
2. Vérifiez que le statut est "authenticated"

### 5. Tester la configuration
```bash
# Via l'interface SENID
Paramètres > WhatsApp > Tester la connexion

# Via artisan (si disponible)
php artisan ultramsg:test
```

## 📊 Endpoints API Utilisés

Selon la documentation officielle, SENID utilise :

- **POST** `/messages/chat` - Envoyer des messages texte
- **POST** `/messages/image` - Envoyer des images
- **POST** `/messages/document` - Envoyer des documents
- **GET** `/instance/status` - Vérifier le statut de l'instance
- **GET** `/instance/qr` - Obtenir le QR code

## 🔍 Dépannage

### Erreurs communes :
1. **"Instance not found"** → Vérifiez l'Instance ID
2. **"Unauthorized"** → Vérifiez le Token
3. **"Instance not authenticated"** → Scannez le QR code
4. **"Invalid phone number"** → Vérifiez le format (+221XXXXXXXXX)

### Logs à vérifier :
```bash
# Logs Laravel
tail -f storage/logs/laravel.log

# Logs WhatsApp spécifiques
grep "WhatsApp" storage/logs/laravel.log
```

## 📈 Statut de Conformité

✅ **Configuration conforme à la documentation officielle UltraMsg**
✅ **Tous les paramètres requis présents**
✅ **Structure de code respectée**
✅ **Gestion d'erreurs implémentée**
✅ **Logging activé**

---

**Dernière mise à jour** : 21 juillet 2025
**Version UltraMsg API** : v1
**Documentation officielle** : https://docs.ultramsg.com/
