<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\ConsularCard;
use App\Models\User;
use App\Services\ConsularCardNotificationService;
use Illuminate\Support\Facades\Log;

class ProcessCardStatusChange implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $card;
    public $newStatus;
    public $reason;
    public $userId;

    /**
     * Create a new job instance.
     */
    public function __construct(ConsularCard $card, string $newStatus, string $reason = null, int $userId = null)
    {
        $this->card = $card;
        $this->newStatus = $newStatus;
        $this->reason = $reason;
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Récupérer l'utilisateur ou utiliser un utilisateur système
            $user = $this->userId ? User::find($this->userId) : $this->getSystemUser();
            
            if (!$user) {
                throw new \Exception('Aucun utilisateur trouvé pour traiter le changement de statut');
            }

            // Utiliser le service de notifications pour gérer le changement
            $notificationService = app(ConsularCardNotificationService::class);
            $notificationService->handleAutomaticStatusChange(
                $this->card,
                $this->newStatus,
                $user,
                $this->reason
            );

            Log::info('Card status change job processed successfully', [
                'card_id' => $this->card->id,
                'new_status' => $this->newStatus,
                'user_id' => $user->id,
                'reason' => $this->reason
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to process card status change job', [
                'card_id' => $this->card->id,
                'new_status' => $this->newStatus,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Re-lancer l'exception pour que le job soit marqué comme échoué
            throw $e;
        }
    }

    /**
     * Obtenir ou créer un utilisateur système
     */
    private function getSystemUser(): User
    {
        $systemUser = User::where('email', 'system@senid.sn')->first();
        
        if (!$systemUser) {
            $systemUser = User::create([
                'name' => 'Système SENID',
                'email' => 'system@senid.sn',
                'password' => bcrypt('system'),
                'is_active' => true
            ]);
        }

        return $systemUser;
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Exception $exception): void
    {
        Log::error('Card status change job failed', [
            'card_id' => $this->card->id,
            'new_status' => $this->newStatus,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
