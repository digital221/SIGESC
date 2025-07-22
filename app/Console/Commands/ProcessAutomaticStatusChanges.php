<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ConsularCard;
use App\Models\User;
use App\Services\ConsularCardNotificationService;
use Carbon\Carbon;

class ProcessAutomaticStatusChanges extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'cards:process-automatic-status {--dry-run : Afficher les changements sans les appliquer}';

    /**
     * The console command description.
     */
    protected $description = 'Traiter les changements automatiques de statut des cartes consulaires';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Traitement des changements automatiques de statut...');
        
        $dryRun = $this->option('dry-run');
        $notificationService = app(ConsularCardNotificationService::class);
        
        // Utilisateur système pour les changements automatiques
        $systemUser = User::where('email', 'system@senid.sn')->first();
        if (!$systemUser) {
            // Créer un utilisateur système si nécessaire
            $systemUser = User::create([
                'name' => 'Système SENID',
                'email' => 'system@senid.sn',
                'password' => bcrypt('system'),
                'is_active' => true
            ]);
        }

        $changesCount = 0;

        // 1. Traiter les cartes expirées
        $this->processExpiredCards($notificationService, $systemUser, $dryRun, $changesCount);

        // 2. Traiter les cartes en attente trop longtemps
        $this->processPendingCards($notificationService, $systemUser, $dryRun, $changesCount);

        // 3. Traiter les cartes imprimées non récupérées
        $this->processUnclaimedCards($notificationService, $systemUser, $dryRun, $changesCount);

        if ($dryRun) {
            $this->info("🔍 Mode simulation - $changesCount changements seraient appliqués");
        } else {
            $this->info("✅ Traitement terminé - $changesCount changements appliqués");
        }
    }

    /**
     * Traiter les cartes expirées
     */
    private function processExpiredCards($notificationService, $systemUser, $dryRun, &$changesCount)
    {
        $this->info('📅 Vérification des cartes expirées...');

        $expiredCards = ConsularCard::where('status', 'delivered')
            ->where('valid_until', '<', now())
            ->whereNotIn('status', ['expired', 'cancelled'])
            ->get();

        foreach ($expiredCards as $card) {
            $this->line("   - Carte {$card->card_number} expirée le {$card->valid_until}");
            
            if (!$dryRun) {
                $notificationService->notifyCardExpired($card, $systemUser);
            }
            $changesCount++;
        }

        $this->info("   Trouvé {$expiredCards->count()} cartes expirées");
    }

    /**
     * Traiter les cartes en attente trop longtemps
     */
    private function processPendingCards($notificationService, $systemUser, $dryRun, &$changesCount)
    {
        $this->info('⏰ Vérification des cartes en attente...');

        // Cartes en attente depuis plus de 30 jours
        $oldPendingCards = ConsularCard::where('status', 'submitted')
            ->where('submitted_at', '<', now()->subDays(30))
            ->get();

        foreach ($oldPendingCards as $card) {
            $daysPending = $card->submitted_at->diffInDays(now());
            $this->line("   - Carte {$card->card_number} en attente depuis {$daysPending} jours");
            
            if (!$dryRun) {
                $notificationService->handleAutomaticStatusChange(
                    $card, 
                    'cancelled', 
                    $systemUser, 
                    "Annulée automatiquement après {$daysPending} jours d'inactivité"
                );
            }
            $changesCount++;
        }

        $this->info("   Trouvé {$oldPendingCards->count()} cartes en attente trop longtemps");
    }

    /**
     * Traiter les cartes imprimées non récupérées
     */
    private function processUnclaimedCards($notificationService, $systemUser, $dryRun, &$changesCount)
    {
        $this->info('📦 Vérification des cartes non récupérées...');

        // Cartes imprimées depuis plus de 90 jours
        $unclaimedCards = ConsularCard::where('status', 'printed')
            ->where('printed_at', '<', now()->subDays(90))
            ->get();

        foreach ($unclaimedCards as $card) {
            $daysPrinted = $card->printed_at->diffInDays(now());
            $this->line("   - Carte {$card->card_number} non récupérée depuis {$daysPrinted} jours");
            
            if (!$dryRun) {
                // Envoyer un rappel au lieu d'annuler
                $notificationService->handleAutomaticStatusChange(
                    $card, 
                    'printed', // Garder le même statut mais envoyer notification
                    $systemUser, 
                    "Rappel: Carte prête pour récupération depuis {$daysPrinted} jours"
                );
            }
            $changesCount++;
        }

        $this->info("   Trouvé {$unclaimedCards->count()} cartes non récupérées");
    }
}
