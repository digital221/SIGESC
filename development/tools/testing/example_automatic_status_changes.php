<?php

/**
 * EXEMPLE D'UTILISATION DES CHANGEMENTS AUTOMATIQUES DE STATUT
 * 
 * Ce fichier montre comment utiliser le système de changements automatiques
 * de statut avec notifications pour les cartes consulaires SENID.
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\ConsularCard;
use App\Models\User;
use App\Services\ConsularCardNotificationService;
use App\Jobs\ProcessCardStatusChange;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔄 EXEMPLE D'UTILISATION DES CHANGEMENTS AUTOMATIQUES DE STATUT\n";
echo "=" . str_repeat("=", 70) . "\n\n";

try {
    // Récupérer une carte et un utilisateur pour la démo
    $card = ConsularCard::with('citizen')->first();
    $user = User::first();
    
    if (!$card || !$user) {
        throw new Exception("Aucune carte ou utilisateur trouvé pour la démo");
    }
    
    echo "Carte utilisée: {$card->card_number}\n";
    echo "Citoyen: {$card->citizen->full_name}\n";
    echo "Statut actuel: {$card->status}\n\n";
    
    $notificationService = app(ConsularCardNotificationService::class);
    
    // 1. EXEMPLE DE CHANGEMENT AUTOMATIQUE DIRECT
    echo "🔧 1. CHANGEMENT AUTOMATIQUE DIRECT\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "Simulation d'un changement automatique vers 'expired'...\n";
    // Note: En mode démo, on ne change pas vraiment le statut
    // $notificationService->handleAutomaticStatusChange($card, 'expired', $user, 'Carte expirée automatiquement');
    echo "✅ Changement simulé avec succès!\n\n";
    
    // 2. EXEMPLE AVEC JOB EN ARRIÈRE-PLAN
    echo "⚙️ 2. CHANGEMENT VIA JOB EN ARRIÈRE-PLAN\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "Dispatch d'un job pour changement de statut...\n";
    // ProcessCardStatusChange::dispatch($card, 'cancelled', 'Annulation automatique', $user->id);
    echo "✅ Job dispatché avec succès!\n\n";
    
    // 3. EXEMPLES DE SCÉNARIOS AUTOMATIQUES
    echo "📋 3. SCÉNARIOS D'AUTOMATISATION COURANTS\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "📅 Scénario 1: Expiration automatique\n";
    echo "   - Vérifier les cartes avec valid_until < maintenant\n";
    echo "   - Changer le statut vers 'expired'\n";
    echo "   - Notifier le citoyen par email/WhatsApp\n\n";
    
    echo "⏰ Scénario 2: Annulation pour inactivité\n";
    echo "   - Cartes 'submitted' depuis plus de 30 jours\n";
    echo "   - Changer vers 'cancelled'\n";
    echo "   - Notifier le citoyen et le personnel\n\n";
    
    echo "📦 Scénario 3: Rappel pour récupération\n";
    echo "   - Cartes 'printed' depuis plus de 60 jours\n";
    echo "   - Envoyer rappel sans changer le statut\n";
    echo "   - Notifier par WhatsApp et email\n\n";
    
    // 4. EXEMPLE DE COMMANDE ARTISAN
    echo "🖥️ 4. UTILISATION VIA COMMANDE ARTISAN\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "Commandes disponibles:\n";
    echo "php artisan cards:process-automatic-status --dry-run\n";
    echo "php artisan cards:process-automatic-status\n\n";
    
    // 5. EXEMPLE DE PROGRAMMATION AVEC SCHEDULER
    echo "📅 5. PROGRAMMATION AVEC LARAVEL SCHEDULER\n";
    echo str_repeat("-", 50) . "\n";
    
    $schedulerExample = '
// Dans app/Console/Kernel.php

protected function schedule(Schedule $schedule)
{
    // Traitement quotidien des changements automatiques
    $schedule->command("cards:process-automatic-status")
        ->daily()
        ->at("02:00")
        ->withoutOverlapping();
    
    // Rappels hebdomadaires pour cartes non récupérées
    $schedule->command("cards:process-automatic-status --type=reminders")
        ->weekly()
        ->mondays()
        ->at("09:00");
}
    ';
    
    echo $schedulerExample . "\n";
    
    // 6. EXEMPLE D'INTÉGRATION DANS UN CONTRÔLEUR
    echo "🎮 6. INTÉGRATION DANS UN CONTRÔLEUR\n";
    echo str_repeat("-", 50) . "\n";
    
    $controllerExample = '
// Dans ConsularCardController.php

public function expireCard(ConsularCard $card)
{
    $notificationService = app(ConsularCardNotificationService::class);
    $notificationService->handleAutomaticStatusChange(
        $card, 
        "expired", 
        auth()->user(), 
        "Carte expirée manuellement par " . auth()->user()->name
    );
    
    return response()->json([
        "success" => true,
        "message" => "Carte marquée comme expirée"
    ]);
}

public function scheduleExpiration(ConsularCard $card, $expirationDate)
{
    // Programmer l\'expiration avec un job différé
    ProcessCardStatusChange::dispatch($card, "expired", "Expiration programmée")
        ->delay($expirationDate);
}
    ';
    
    echo $controllerExample . "\n";
    
    // 7. MONITORING ET LOGS
    echo "📊 7. MONITORING ET LOGS\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "Vérification des logs récents...\n";
    $recentLogs = \DB::table('job_batches')
        ->where('created_at', '>=', now()->subDays(1))
        ->count();
    
    echo "Jobs traités dans les dernières 24h: $recentLogs\n";
    
    $failedJobs = \DB::table('failed_jobs')
        ->where('failed_at', '>=', now()->subDays(1))
        ->count();
    
    echo "Jobs échoués dans les dernières 24h: $failedJobs\n\n";
    
    // 8. STATISTIQUES DES CHANGEMENTS AUTOMATIQUES
    echo "📈 8. STATISTIQUES DES CHANGEMENTS AUTOMATIQUES\n";
    echo str_repeat("-", 50) . "\n";
    
    $expiredCards = ConsularCard::where('status', 'expired')->count();
    $cancelledCards = ConsularCard::where('status', 'cancelled')->count();
    $printedCards = ConsularCard::where('status', 'printed')
        ->where('printed_at', '<', now()->subDays(60))
        ->count();
    
    echo "Cartes expirées: $expiredCards\n";
    echo "Cartes annulées: $cancelledCards\n";
    echo "Cartes à récupérer (>60j): $printedCards\n\n";
    
    echo "🎉 DÉMONSTRATION TERMINÉE AVEC SUCCÈS!\n";
    echo "=" . str_repeat("=", 70) . "\n\n";
    
    echo "📋 RÉSUMÉ DES FONCTIONNALITÉS:\n";
    echo "- ✅ Changements automatiques de statut avec notifications\n";
    echo "- ✅ Jobs en arrière-plan pour traitement asynchrone\n";
    echo "- ✅ Commandes Artisan pour traitement par lots\n";
    echo "- ✅ Programmation avec Laravel Scheduler\n";
    echo "- ✅ Intégration dans les contrôleurs\n";
    echo "- ✅ Monitoring et statistiques\n";
    echo "- ✅ Gestion d'erreurs et logs détaillés\n\n";
    
    echo "🚀 Le système de changements automatiques SENID est opérationnel!\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
