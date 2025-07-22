<?php

/**
 * EXEMPLE D'UTILISATION DU SYSTÈME DE NOTIFICATIONS SENID
 * 
 * Ce fichier montre comment utiliser le système de notifications
 * pour les cartes consulaires dans différents scénarios.
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\ConsularCard;
use App\Models\User;
use App\Services\ConsularCardNotificationService;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "🔔 EXEMPLE D'UTILISATION DU SYSTÈME DE NOTIFICATIONS SENID\n";
echo "=" . str_repeat("=", 60) . "\n\n";

try {
    // 1. SIMULATION D'UNE CRÉATION DE CARTE
    echo "📝 1. CRÉATION D'UNE NOUVELLE CARTE CONSULAIRE\n";
    echo str_repeat("-", 50) . "\n";
    
    // Récupérer une carte existante pour la démo
    $card = ConsularCard::with('citizen')->first();
    $user = User::first();
    
    if (!$card || !$user) {
        throw new Exception("Aucune carte ou utilisateur trouvé pour la démo");
    }
    
    echo "Carte: {$card->card_number}\n";
    echo "Citoyen: {$card->citizen->full_name}\n";
    echo "Utilisateur: {$user->name}\n\n";
    
    // Initialiser le service de notifications
    $notificationService = app(ConsularCardNotificationService::class);
    
    // Simuler la création
    echo "🔄 Envoi des notifications de création...\n";
    $notificationService->notifyCardCreated($card, $user);
    echo "✅ Notifications de création envoyées avec succès!\n\n";
    
    // 2. SIMULATION D'UNE SOUMISSION
    echo "📤 2. SOUMISSION DE LA CARTE POUR VALIDATION\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "🔄 Envoi des notifications de soumission...\n";
    $notificationService->notifyCardSubmitted($card, $user, "Carte soumise pour validation par l'agent");
    echo "✅ Notifications de soumission envoyées avec succès!\n\n";
    
    // 3. SIMULATION D'UNE VALIDATION
    echo "✅ 3. VALIDATION PAR LE SUPERVISEUR\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "🔄 Envoi des notifications de validation...\n";
    $notificationService->notifyCardValidated($card, $user, "Carte validée - Informations correctes");
    echo "✅ Notifications de validation envoyées avec succès!\n\n";
    
    // 4. SIMULATION D'UNE APPROBATION
    echo "👍 4. APPROBATION DE LA CARTE\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "🔄 Envoi des notifications d'approbation...\n";
    $notificationService->notifyCardApproved($card, $user, "Carte approuvée pour impression");
    echo "✅ Notifications d'approbation envoyées avec succès!\n\n";
    
    // 5. SIMULATION D'UNE IMPRESSION
    echo "🖨️ 5. IMPRESSION DE LA CARTE\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "🔄 Envoi des notifications d'impression...\n";
    $notificationService->notifyCardPrinted($card, $user);
    echo "✅ Notifications d'impression envoyées avec succès!\n\n";
    
    // 6. SIMULATION D'UNE LIVRAISON
    echo "📦 6. LIVRAISON DE LA CARTE\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "🔄 Envoi des notifications de livraison...\n";
    $notificationService->notifyCardDelivered($card, $user);
    echo "✅ Notifications de livraison envoyées avec succès!\n\n";
    
    // 7. SIMULATION D'UN REJET
    echo "❌ 7. EXEMPLE DE REJET DE CARTE\n";
    echo str_repeat("-", 50) . "\n";
    
    echo "🔄 Envoi des notifications de rejet...\n";
    $notificationService->notifyCardRejected($card, $user, "Photo de mauvaise qualité - Veuillez soumettre une nouvelle photo");
    echo "✅ Notifications de rejet envoyées avec succès!\n\n";
    
    // 8. VÉRIFICATION DES NOTIFICATIONS EN BASE
    echo "💾 8. VÉRIFICATION DES NOTIFICATIONS EN BASE DE DONNÉES\n";
    echo str_repeat("-", 50) . "\n";
    
    $recentNotifications = \DB::table('notifications')
        ->where('created_at', '>=', now()->subMinutes(5))
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    
    echo "Notifications récentes trouvées: " . $recentNotifications->count() . "\n";
    
    foreach ($recentNotifications as $notification) {
        $data = json_decode($notification->data, true);
        echo "- {$notification->type}: {$data['title']} ({$notification->created_at})\n";
    }
    
    echo "\n";
    
    // 9. STATISTIQUES DU SYSTÈME
    echo "📊 9. STATISTIQUES DU SYSTÈME DE NOTIFICATIONS\n";
    echo str_repeat("-", 50) . "\n";
    
    $totalNotifications = \DB::table('notifications')->count();
    $unreadNotifications = \DB::table('notifications')->whereNull('read_at')->count();
    $todayNotifications = \DB::table('notifications')
        ->whereDate('created_at', today())
        ->count();
    
    echo "Total des notifications: $totalNotifications\n";
    echo "Notifications non lues: $unreadNotifications\n";
    echo "Notifications aujourd'hui: $todayNotifications\n\n";
    
    // 10. EXEMPLE D'UTILISATION DANS UN CONTRÔLEUR
    echo "🎮 10. EXEMPLE D'INTÉGRATION DANS UN CONTRÔLEUR\n";
    echo str_repeat("-", 50) . "\n";
    
    $controllerExample = '
// Dans ConsularCardController.php

public function approve(ConsularCard $card)
{
    // Logique d\'approbation
    $card->approve(auth()->user(), "Carte approuvée");
    
    // Les notifications sont automatiquement envoyées
    // grâce à l\'intégration dans le modèle ConsularCard
    
    return response()->json([
        "success" => true,
        "message" => "Carte approuvée et notifications envoyées"
    ]);
}

// Ou utilisation directe du service
public function customAction(ConsularCard $card)
{
    $notificationService = app(ConsularCardNotificationService::class);
    $notificationService->notifyCardApproved($card, auth()->user());
}
    ';
    
    echo $controllerExample . "\n";
    
    echo "🎉 DÉMONSTRATION TERMINÉE AVEC SUCCÈS!\n";
    echo "=" . str_repeat("=", 60) . "\n\n";
    
    echo "📋 RÉSUMÉ:\n";
    echo "- ✅ Notifications de création envoyées\n";
    echo "- ✅ Notifications de soumission envoyées\n";
    echo "- ✅ Notifications de validation envoyées\n";
    echo "- ✅ Notifications d'approbation envoyées\n";
    echo "- ✅ Notifications d'impression envoyées\n";
    echo "- ✅ Notifications de livraison envoyées\n";
    echo "- ✅ Notifications de rejet envoyées\n";
    echo "- ✅ Vérification base de données OK\n";
    echo "- ✅ Statistiques générées\n\n";
    
    echo "🚀 Le système de notifications SENID est opérationnel!\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
