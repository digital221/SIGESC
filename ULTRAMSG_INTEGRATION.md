# Intégration WhatsApp avec UltraMsg

## Vue d'ensemble

SENID intègre maintenant les notifications WhatsApp via UltraMsg pour améliorer la communication avec les citoyens.

## Configuration

### 1. Obtenir les identifiants UltraMsg

1. Créez un compte sur [UltraMsg](https://ultramsg.com)
2. Créez une instance WhatsApp
3. Récupérez votre `Instance ID` et `Token`

### 2. Configuration dans SENID

1. Allez dans **Paramètres > WhatsApp**
2. Entrez vos identifiants UltraMsg
3. Configurez le code pays par défaut (+221 pour le Sénégal)
4. Activez les notifications
5. Testez la connexion

### 3. Variables d'environnement

Ajoutez ces variables dans votre fichier `.env` :

```env
ULTRAMSG_INSTANCE_ID=your_instance_id
ULTRAMSG_TOKEN=your_token
ULTRAMSG_BASE_URL=https://api.ultramsg.com
ULTRAMSG_NOTIFICATIONS_ENABLED=true
ULTRAMSG_DEFAULT_COUNTRY_CODE=+221
```

## Fonctionnalités

### Notifications automatiques

- **Carte créée** : Notification envoyée lors de la création d'une carte consulaire
- **Carte approuvée** : Notification lors de l'approbation
- **Carte imprimée** : Notification quand la carte est prête
- **Carte livrée** : Confirmation de remise
- **Rappels d'expiration** : Rappels automatiques 30, 7 et 1 jour avant expiration

### Commandes disponibles

```bash
# Envoyer des rappels d'expiration (30 jours avant)
php artisan reminders:expiration --days=30

# Envoyer des rappels urgents (1 jour avant)
php artisan reminders:expiration --days=1
```

### Planification automatique

Les rappels sont envoyés automatiquement chaque jour à 9h00 via le scheduler Laravel.

## Service WhatsApp

Le service `WhatsAppService` fournit les méthodes suivantes :

```php
// Envoyer un message simple
$whatsapp->sendMessage($phoneNumber, $message);

// Envoyer un message avec image
$whatsapp->sendImageMessage($phoneNumber, $imageUrl, $caption);

// Envoyer un document PDF
$whatsapp->sendDocument($phoneNumber, $documentUrl, $filename, $caption);

// Notifications prédéfinies
$whatsapp->notifyCardCreated($citizen, $card);
$whatsapp->notifyCardApproved($citizen, $card);
$whatsapp->notifyCardPrinted($citizen, $card);
$whatsapp->notifyCardDelivered($citizen, $card);
$whatsapp->notifyCardExpiring($citizen, $card);
$whatsapp->notifyPassportExpiring($citizen);
```

## Templates de messages

Les templates sont configurables dans `config/ultramsg.php`. Chaque template utilise des variables qui sont automatiquement remplacées :

- `{card_number}` : Numéro de la carte
- `{issue_date}` : Date d'émission
- `{expiry_date}` : Date d'expiration
- `{passport_number}` : Numéro du passeport
- `{delivery_date}` : Date de remise

## Sécurité

- Les tokens sont stockés de manière sécurisée dans le fichier `.env`
- Les numéros de téléphone sont automatiquement formatés
- Les erreurs sont loggées sans exposer les données sensibles
- Le service peut être désactivé globalement

## Dépannage

### La connexion échoue
- Vérifiez vos identifiants UltraMsg
- Assurez-vous que votre instance WhatsApp est connectée
- Vérifiez la connexion internet du serveur

### Les messages ne sont pas envoyés
- Vérifiez que les notifications sont activées
- Vérifiez le format des numéros de téléphone
- Consultez les logs Laravel pour les erreurs

### Les rappels automatiques ne fonctionnent pas
- Vérifiez que le scheduler Laravel est configuré (cron)
- Vérifiez les logs du scheduler
- Testez manuellement avec la commande artisan

## Support

Pour toute assistance avec l'intégration WhatsApp, consultez :
- [Documentation UltraMsg](https://docs.ultramsg.com)
- Les logs de l'application dans `storage/logs/`
- Le support technique SENID 
