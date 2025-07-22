# 🔄 GUIDE DES CHANGEMENTS AUTOMATIQUES DE STATUT SENID

## 📋 APERÇU

Le système SENID dispose maintenant d'un mécanisme complet pour gérer les changements automatiques de statut des cartes consulaires avec notifications intégrées. Ce guide explique comment utiliser et configurer ces fonctionnalités.

## 🎯 FONCTIONNALITÉS DISPONIBLES

### ✅ Changements Automatiques Supportés

| Scénario | Déclencheur | Nouveau Statut | Notifications |
|----------|-------------|----------------|---------------|
| **Expiration** | `valid_until < now()` | `expired` | Email + WhatsApp + DB |
| **Inactivité** | `submitted` > 30 jours | `cancelled` | Email + WhatsApp + DB |
| **Rappel** | `printed` > 60 jours | `printed` (rappel) | Email + WhatsApp + DB |
| **Annulation manuelle** | Action admin | `cancelled` | Email + WhatsApp + DB |

## 🏗️ ARCHITECTURE

### Composants Principaux

1. **Service** : `ConsularCardNotificationService`
   - `handleAutomaticStatusChange()` - Gestion centralisée
   - `notifyCardExpired()` - Expiration automatique
   - `notifyCardCancelled()` - Annulation automatique

2. **Job** : `ProcessCardStatusChange`
   - Traitement asynchrone en arrière-plan
   - Gestion d'erreurs robuste
   - Support des jobs différés

3. **Commande** : `ProcessAutomaticStatusChanges`
   - Traitement par lots
   - Mode simulation (`--dry-run`)
   - Logs détaillés

## 🚀 UTILISATION

### 1. Changement Direct

```php
$notificationService = app(ConsularCardNotificationService::class);
$notificationService->handleAutomaticStatusChange(
    $card, 
    'expired', 
    $systemUser, 
    'Carte expirée automatiquement'
);
```

### 2. Via Job Asynchrone

```php
use App\Jobs\ProcessCardStatusChange;

ProcessCardStatusChange::dispatch(
    $card, 
    'cancelled', 
    'Annulation pour inactivité', 
    $user->id
);
```

### 3. Job Différé (Programmé)

```php
// Programmer l'expiration dans 1 an
ProcessCardStatusChange::dispatch($card, 'expired', 'Expiration programmée')
    ->delay(now()->addYear());
```

### 4. Commande Artisan

```bash
# Mode simulation
php artisan cards:process-automatic-status --dry-run

# Traitement réel
php artisan cards:process-automatic-status
```

## ⚙️ CONFIGURATION

### 1. Programmation avec Scheduler

Ajouter dans `app/Console/Kernel.php` :

```php
protected function schedule(Schedule $schedule)
{
    // Traitement quotidien à 2h du matin
    $schedule->command('cards:process-automatic-status')
        ->daily()
        ->at('02:00')
        ->withoutOverlapping();
    
    // Rappels hebdomadaires le lundi à 9h
    $schedule->command('cards:process-automatic-status --type=reminders')
        ->weekly()
        ->mondays()
        ->at('09:00');
}
```

### 2. Configuration des Délais

Modifier dans la commande `ProcessAutomaticStatusChanges.php` :

```php
// Cartes en attente depuis plus de X jours
$oldPendingCards = ConsularCard::where('status', 'submitted')
    ->where('submitted_at', '<', now()->subDays(30)) // Modifier ici
    ->get();

// Cartes imprimées depuis plus de X jours  
$unclaimedCards = ConsularCard::where('status', 'printed')
    ->where('printed_at', '<', now()->subDays(90)) // Modifier ici
    ->get();
```

## 🎮 INTÉGRATION DANS LES CONTRÔLEURS

### Exemple d'Actions Manuelles

```php
class ConsularCardController extends Controller
{
    public function expireCard(ConsularCard $card)
    {
        $notificationService = app(ConsularCardNotificationService::class);
        $notificationService->handleAutomaticStatusChange(
            $card, 
            'expired', 
            auth()->user(), 
            'Carte expirée manuellement par ' . auth()->user()->name
        );
        
        return response()->json([
            'success' => true,
            'message' => 'Carte marquée comme expirée'
        ]);
    }
    
    public function cancelCard(Request $request, ConsularCard $card)
    {
        $reason = $request->input('reason', 'Annulation manuelle');
        
        $notificationService = app(ConsularCardNotificationService::class);
        $notificationService->notifyCardCancelled($card, auth()->user(), $reason);
        
        return response()->json([
            'success' => true,
            'message' => 'Carte annulée avec succès'
        ]);
    }
}
```

## 📊 MONITORING ET LOGS

### 1. Vérification des Jobs

```bash
# Voir les jobs en cours
php artisan queue:work --verbose

# Voir les jobs échoués
php artisan queue:failed

# Relancer les jobs échoués
php artisan queue:retry all
```

### 2. Logs Automatiques

Les changements automatiques sont loggés avec :
- ID de la carte
- Statut précédent/nouveau
- Utilisateur responsable
- Raison du changement
- Timestamp

### 3. Statistiques

```php
// Cartes expirées automatiquement
$expiredCount = ConsularCard::where('status', 'expired')
    ->whereNotNull('updated_at')
    ->where('updated_at', '>=', now()->subMonth())
    ->count();

// Cartes annulées pour inactivité
$cancelledCount = ConsularCard::where('status', 'cancelled')
    ->where('updated_at', '>=', now()->subMonth())
    ->count();
```

## 🔧 PERSONNALISATION

### 1. Ajouter de Nouveaux Scénarios

Dans `ConsularCardNotificationService.php` :

```php
public function notifyCardSuspended(ConsularCard $card, User $user, string $reason): void
{
    $this->handleAutomaticStatusChange($card, 'suspended', $user, $reason);
}
```

### 2. Modifier les Messages

Dans `ConsularCardNotification.php`, ajouter de nouveaux cas :

```php
private function getTitle(): string
{
    $titles = [
        'expired' => 'Carte Consulaire Expirée',
        'cancelled' => 'Carte Consulaire Annulée',
        'suspended' => 'Carte Consulaire Suspendue', // Nouveau
        // ...
    ];
    
    return $titles[$this->action] ?? 'Mise à jour de votre Carte Consulaire';
}
```

### 3. Conditions Personnalisées

Créer des commandes spécialisées :

```php
class ProcessSpecialCases extends Command
{
    public function handle()
    {
        // Logique personnalisée pour cas spéciaux
        $specialCards = ConsularCard::where('special_condition', true)->get();
        
        foreach ($specialCards as $card) {
            // Traitement spécifique
        }
    }
}
```

## 🚨 GESTION D'ERREURS

### 1. Jobs Échoués

Les jobs échoués sont automatiquement :
- Loggés avec détails complets
- Stockés dans la table `failed_jobs`
- Disponibles pour relance manuelle

### 2. Notifications d'Erreur

```php
// Dans ProcessCardStatusChange.php
public function failed(\Exception $exception): void
{
    Log::error('Card status change job failed', [
        'card_id' => $this->card->id,
        'error' => $exception->getMessage()
    ]);
    
    // Optionnel : Notifier les administrateurs
    // Mail::to('admin@senid.sn')->send(new JobFailedNotification($exception));
}
```

## 📋 CHECKLIST DE DÉPLOIEMENT

### Avant le Déploiement

- [ ] Tester les commandes en mode `--dry-run`
- [ ] Vérifier la configuration des délais
- [ ] Configurer le scheduler Laravel
- [ ] Tester les notifications WhatsApp/Email
- [ ] Vérifier les permissions utilisateur système

### Après le Déploiement

- [ ] Surveiller les logs pendant 24h
- [ ] Vérifier l'exécution des tâches programmées
- [ ] Contrôler les jobs en file d'attente
- [ ] Valider les notifications envoyées

## 🎯 BONNES PRATIQUES

1. **Toujours tester en mode simulation** avant le déploiement
2. **Surveiller les logs** régulièrement
3. **Configurer des alertes** pour les jobs échoués
4. **Documenter les changements** de configuration
5. **Former les utilisateurs** sur les nouveaux workflows

---

## 📞 SUPPORT

Pour toute question ou problème :
1. Consulter les logs Laravel (`storage/logs/laravel.log`)
2. Vérifier les jobs échoués (`php artisan queue:failed`)
3. Tester avec la commande en mode `--dry-run`
4. Contacter l'équipe technique SENID

---

*Guide généré le : 21 Juillet 2025*  
*Version : 1.0*  
*Statut : Production Ready*
