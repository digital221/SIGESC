# 📱 Gestion des Numéros de Téléphone - SENID WhatsApp

## 🎯 **COMMENT SONT GÉRÉS LES NUMÉROS DES CITOYENS**

### **Structure de Données**

#### **Modèle Citizen (app/Models/Citizen.php)**
```php
class Citizen extends Model
{
    protected $fillable = [
        // ... autres champs
        'phone',                    // 📱 Numéro principal du citoyen
        'emergency_contact_phone',  // 📞 Contact d'urgence
        // ...
    ];
}
```

#### **Champs Téléphone dans la Base de Données**
- **`phone`** : Numéro principal du citoyen (utilisé pour WhatsApp)
- **`emergency_contact_phone`** : Contact d'urgence (famille/proche)

---

## 🔧 **FORMATAGE AUTOMATIQUE DES NUMÉROS**

### **Méthode `formatPhoneNumber` (WhatsAppService)**
```php
protected function formatPhoneNumber(string $phone): string
{
    // 1. Supprimer tous les caractères non numériques
    $phone = preg_replace('/[^0-9]/', '', $phone);

    // 2. Si pas de code pays, ajouter le code par défaut (+221 Sénégal)
    if (!str_starts_with($phone, '221') && strlen($phone) <= 10) {
        $defaultCode = config('ultramsg.notifications.default_country_code', '+221');
        $phone = ltrim($defaultCode, '+') . $phone;
    }

    return $phone;
}
```

### **Exemples de Formatage**
```
Entrée              → Sortie
+221 70 123 45 67  → 221701234567
221701234567       → 221701234567
70 123 45 67       → 221701234567
701234567          → 221701234567
+33123456789       → 33123456789
```

---

## 📨 **UTILISATION DANS LES NOTIFICATIONS**

### **Vérification Automatique**
Toutes les méthodes de notification vérifient d'abord si le citoyen a un numéro :

```php
public function notifyCardCreated($citizen, $card): bool
{
    // ✅ Vérification obligatoire
    if (!$citizen->phone) {
        return false; // Pas de numéro = pas de notification
    }

    return $this->sendTemplateMessage($citizen->phone, 'card_created', [
        'card_number' => $card->card_number,
        'citizen_id' => $citizen->id,
        'consular_card_id' => $card->id,
    ]);
}
```

### **Types de Notifications Automatiques**
1. **Carte créée** : `notifyCardCreated()`
2. **Carte approuvée** : `notifyCardApproved()`
3. **Carte imprimée** : `notifyCardPrinted()`
4. **Carte remise** : `notifyCardDelivered()`
5. **Carte expirant** : `notifyCardExpiring()`
6. **Passeport expirant** : `notifyPassportExpiring()`

---

## 💾 **TRAÇABILITÉ DES MESSAGES**

### **Table `whatsapp_messages`**
Chaque message envoyé est enregistré avec :

```php
WhatsAppMessage::create([
    'to_number' => $phoneNumber,        // Numéro formaté
    'message' => $message,              // Contenu du message
    'type' => 'text',                   // Type (text/image/document)
    'template' => $template,            // Template utilisé
    'status' => 'pending',              // Statut (pending/sent/failed)
    'citizen_id' => $citizen->id,       // ID du citoyen
    'consular_card_id' => $card->id,    // ID de la carte
    'user_id' => auth()->id(),          // Utilisateur qui a déclenché
]);
```

### **Statuts des Messages**
- **`pending`** : En attente d'envoi
- **`sent`** : Envoyé avec succès
- **`failed`** : Échec d'envoi

---

## 🔍 **FORMATS DE NUMÉROS SUPPORTÉS**

### **Formats d'Entrée Acceptés**
```php
// Formats Sénégal (+221)
"+221 70 123 45 67"
"221701234567"
"70 123 45 67"
"701234567"
"77-123-45-67"

// Formats Internationaux
"+33 1 23 45 67 89"
"+1 555 123 4567"
"+212 6 12 34 56 78"
```

### **Règles de Formatage**
1. **Suppression** : Espaces, tirets, parenthèses
2. **Code pays** : Ajout automatique si manquant
3. **Validation** : Longueur et format
4. **Normalisation** : Format international sans "+"

---

## 📋 **INTERFACE DE SAISIE**

### **Formulaire Citoyen**
Dans le formulaire d'ajout/modification de citoyen :

```html
<!-- Numéro principal -->
<input type="tel" name="phone" 
       placeholder="+221 70 123 45 67"
       value="{{ old('phone', $citizen->phone) }}">

<!-- Contact d'urgence -->
<input type="tel" name="emergency_contact_phone" 
       placeholder="+221 77 123 45 67"
       value="{{ old('emergency_contact_phone', $citizen->emergency_contact_phone) }}">
```

### **Validation Laravel**
```php
$request->validate([
    'phone' => 'nullable|string|max:20',
    'emergency_contact_phone' => 'nullable|string|max:20',
]);
```

---

## 🚀 **UTILISATION PRATIQUE**

### **1. Envoi Manuel de Message**
```php
$whatsapp = new WhatsAppService();
$citizen = Citizen::find(1);

// Envoi direct
$whatsapp->sendMessage($citizen->phone, "Votre carte est prête!");

// Avec template
$whatsapp->sendTemplateMessage($citizen->phone, 'card_approved', [
    'card_number' => 'PAR/00123/2025',
    'issue_date' => '15/07/2025',
    'expiry_date' => '15/07/2035'
]);
```

### **2. Notification Automatique**
```php
// Lors de l'approbation d'une carte
$whatsapp = new WhatsAppService();
$whatsapp->notifyCardApproved($citizen, $card);
```

### **3. Vérification du Numéro**
```php
// Vérifier si un citoyen peut recevoir des notifications
if ($citizen->phone && $whatsapp->isEnabled()) {
    // Envoyer notification
    $whatsapp->notifyCardCreated($citizen, $card);
}
```

---

## 🔧 **CONFIGURATION**

### **Code Pays par Défaut**
```env
# .env
ULTRAMSG_DEFAULT_COUNTRY_CODE=+221
```

### **Templates de Messages**
```php
// config/ultramsg.php
'templates' => [
    'card_created' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n✅ Votre carte consulaire a été créée avec succès!\n\n📋 *Détails:*\n• Numéro: {card_number}\n• Statut: En attente d'approbation",
    // ... autres templates
]
```

---

## 📊 **STATISTIQUES ET MONITORING**

### **Commandes de Vérification**
```bash
# Statistiques des messages
php artisan ultramsg:optimize --stats

# Test avec un numéro
php artisan ultramsg:test --send-test

# Nettoyage des anciens messages
php artisan ultramsg:optimize --cleanup
```

### **Logs des Messages**
```bash
# Voir les logs WhatsApp
tail -f storage/logs/laravel.log | grep WhatsApp

# Rechercher les erreurs
grep "WhatsApp.*error" storage/logs/laravel.log
```

---

## 🚨 **GESTION D'ERREURS**

### **Cas d'Erreur Courants**
1. **Numéro manquant** : `if (!$citizen->phone) return false;`
2. **Format invalide** : Formatage automatique avec `formatPhoneNumber()`
3. **Échec d'envoi** : Statut `failed` + log d'erreur
4. **Instance déconnectée** : Vérification `isEnabled()`

### **Messages d'Erreur**
```php
// Numéro manquant
Log::warning('No phone number for citizen', ['citizen_id' => $citizen->id]);

// Échec d'envoi
Log::error('WhatsApp service error', [
    'error' => $e->getMessage(),
    'to' => $phoneNumber
]);
```

---

## 🎯 **BONNES PRATIQUES**

### **1. Saisie des Numéros**
- **Format international** recommandé : `+221 70 123 45 67`
- **Validation côté client** avec masque de saisie
- **Vérification** avant sauvegarde

### **2. Envoi de Messages**
- **Toujours vérifier** `$citizen->phone` avant envoi
- **Utiliser les templates** pour la cohérence
- **Logger les erreurs** pour le debugging

### **3. Monitoring**
- **Surveiller les statistiques** d'envoi
- **Nettoyer régulièrement** les anciens messages
- **Vérifier la connexion** UltraMsg

---

## 🔍 **EXEMPLE COMPLET**

### **Scénario : Notification de Carte Approuvée**

```php
// 1. Récupérer le citoyen et la carte
$citizen = Citizen::find(1);
$card = ConsularCard::find(1);

// 2. Vérifier le numéro
if (!$citizen->phone) {
    Log::warning('Citizen has no phone number', ['citizen_id' => $citizen->id]);
    return;
}

// 3. Envoyer la notification
$whatsapp = new WhatsAppService();
$success = $whatsapp->notifyCardApproved($citizen, $card);

// 4. Vérifier le résultat
if ($success) {
    Log::info('Card approval notification sent', [
        'citizen_id' => $citizen->id,
        'card_id' => $card->id,
        'phone' => $citizen->phone
    ]);
} else {
    Log::error('Failed to send card approval notification', [
        'citizen_id' => $citizen->id,
        'card_id' => $card->id
    ]);
}
```

---

## 📱 **RÉSUMÉ**

### **Points Clés**
- ✅ **Champ `phone`** dans le modèle Citizen
- ✅ **Formatage automatique** des numéros
- ✅ **Code pays par défaut** : +221 (Sénégal)
- ✅ **Vérification obligatoire** avant envoi
- ✅ **Traçabilité complète** des messages
- ✅ **Templates personnalisables**
- ✅ **Gestion d'erreurs robuste**

### **Workflow Typique**
1. **Citoyen inscrit** → Numéro saisi dans `phone`
2. **Action sur carte** → Notification automatique
3. **Formatage** → `formatPhoneNumber()` appliqué
4. **Envoi** → Via UltraMsg API
5. **Traçabilité** → Enregistré dans `whatsapp_messages`

---

**🎯 Le système gère automatiquement tous les aspects des numéros de téléphone pour WhatsApp !**

*Documentation créée le : 21 juillet 2025*  
*Système : SENID WhatsApp Integration*
