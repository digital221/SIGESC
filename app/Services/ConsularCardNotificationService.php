<?php

namespace App\Services;

use App\Models\ConsularCard;
use App\Models\User;
use App\Models\Citizen;
use App\Notifications\ConsularCardNotification;
use App\Events\ConsularCardStatusChanged;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

class ConsularCardNotificationService
{
    /**
     * Send notifications for card status change
     */
    public function notifyStatusChange(ConsularCard $card, string $action, User $user, ?string $comment = null, ?string $previousStatus = null, ?string $newStatus = null): void
    {
        try {
            // Déclenchement de l'événement
            event(new ConsularCardStatusChanged($card, $previousStatus ?? '', $newStatus ?? $card->status, $user, $comment));

            // Déterminer qui doit recevoir les notifications
            $recipients = $this->getRecipients($card, $action);

            // Créer la notification
            $notification = new ConsularCardNotification($card, $action, $user, $comment, $previousStatus, $newStatus);

            // Envoyer les notifications
            foreach ($recipients as $recipient) {
                try {
                    $recipient->notify($notification);
                    
                    Log::info('Notification sent successfully', [
                        'card_id' => $card->id,
                        'action' => $action,
                        'recipient_type' => get_class($recipient),
                        'recipient_id' => $recipient->id,
                        'user_id' => $user->id
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to send notification', [
                        'card_id' => $card->id,
                        'action' => $action,
                        'recipient_type' => get_class($recipient),
                        'recipient_id' => $recipient->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Envoyer des notifications WhatsApp spéciales si nécessaire
            $this->sendWhatsAppNotifications($card, $action, $user, $comment);

        } catch (\Exception $e) {
            Log::error('Failed to process card notifications', [
                'card_id' => $card->id,
                'action' => $action,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Get recipients based on action and card
     */
    private function getRecipients(ConsularCard $card, string $action): array
    {
        $recipients = [];

        // Le citoyen reçoit toujours les notifications importantes
        if (in_array($action, ['approved', 'rejected', 'printed', 'delivered'])) {
            $recipients[] = $card->citizen;
        }

        // Notifications pour le personnel selon l'action
        switch ($action) {
            case 'created':
                // Notifier les superviseurs et admins
                $recipients = array_merge($recipients, $this->getSupervisorsAndAdmins());
                break;

            case 'submitted':
                // Notifier les superviseurs pour validation
                $recipients = array_merge($recipients, $this->getSupervisors());
                break;

            case 'validated':
                // Notifier les admins pour approbation
                $recipients = array_merge($recipients, $this->getAdmins());
                // Notifier l'utilisateur qui a soumis
                if ($card->submittedBy) {
                    $recipients[] = $card->submittedBy;
                }
                break;

            case 'approved':
                // Notifier le personnel d'impression
                $recipients = array_merge($recipients, $this->getPrintingStaff());
                // Notifier l'utilisateur qui a validé
                if ($card->validatedBy) {
                    $recipients[] = $card->validatedBy;
                }
                break;

            case 'rejected':
                // Notifier l'utilisateur qui a soumis
                if ($card->submittedBy) {
                    $recipients[] = $card->submittedBy;
                }
                break;

            case 'printed':
                // Notifier le personnel de livraison
                $recipients = array_merge($recipients, $this->getDeliveryStaff());
                // Notifier l'admin qui a approuvé
                if ($card->approvedBy) {
                    $recipients[] = $card->approvedBy;
                }
                break;

            case 'delivered':
                // Notifier tous les intervenants du processus
                $recipients = array_merge($recipients, $this->getAllStaff());
                break;
        }

        // Supprimer les doublons et l'utilisateur qui a déclenché l'action
        $recipients = collect($recipients)
            ->unique('id')
            ->reject(function ($recipient) use ($card) {
                return $recipient->id === auth()->id();
            })
            ->values()
            ->all();

        return $recipients;
    }

    /**
     * Envoyer des messages WhatsApp pour TOUS les changements de statut
     */
    private function sendWhatsAppNotifications(ConsularCard $card, string $action, User $user, ?string $comment = null): void
    {
        // Envoyer WhatsApp pour TOUS les changements de statut
        $whatsappActions = [
            'created', 'submitted', 'validated', 'approved', 'rejected', 
            'printed', 'delivered', 'expired', 'cancelled', 'renewed'
        ];
        
        if (!in_array($action, $whatsappActions)) {
            Log::info('Action non supportée pour WhatsApp', ['action' => $action]);
            return;
        }

        try {
            $whatsappService = app(WhatsAppService::class);
            
            switch ($action) {
                case 'created':
                    $whatsappService->notifyCardCreated($card->citizen, $card);
                    break;
                case 'submitted':
                    $whatsappService->notifyCardSubmitted($card->citizen, $card);
                    break;
                case 'validated':
                    $whatsappService->notifyCardValidated($card->citizen, $card);
                    break;
                case 'approved':
                    $whatsappService->notifyCardApproved($card->citizen, $card);
                    break;
                case 'rejected':
                    $whatsappService->notifyCardRejected($card->citizen, $card, $comment);
                    break;
                case 'printed':
                    $whatsappService->notifyCardPrinted($card->citizen, $card);
                    break;
                case 'delivered':
                    $whatsappService->notifyCardDelivered($card->citizen, $card);
                    break;
                case 'expired':
                    $whatsappService->notifyCardExpired($card->citizen, $card);
                    break;
                case 'cancelled':
                    $whatsappService->notifyCardCancelled($card->citizen, $card, $comment);
                    break;
                case 'renewed':
                    $whatsappService->notifyCardRenewed($card->citizen, $card);
                    break;
            }
            
            Log::info('WhatsApp notification sent successfully', [
                'card_id' => $card->id,
                'action' => $action,
                'citizen_id' => $card->citizen_id
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp notification', [
                'error' => $e->getMessage(),
                'card_id' => $card->id,
                'action' => $action
            ]);
        }
    }

    /**
     * Gérer les changements automatiques de statut avec notifications
     */
    public function handleAutomaticStatusChange(ConsularCard $card, string $newStatus, User $systemUser, ?string $reason = null): void
    {
        $previousStatus = $card->status;
        
        // Mettre à jour le statut
        $card->update(['status' => $newStatus]);
        
        // Déterminer l'action basée sur le nouveau statut
        $action = $this->getActionFromStatus($newStatus);
        
        // Envoyer les notifications
        $this->notifyStatusChange($card, $action, $systemUser, $reason, $previousStatus, $newStatus);
        
        Log::info('Automatic status change processed', [
            'card_id' => $card->id,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'reason' => $reason
        ]);
    }
    
    /**
     * Obtenir l'action correspondante au statut
     */
    private function getActionFromStatus(string $status): string
    {
        $statusActionMap = [
            'submitted' => 'submitted',
            'supervisor_validated' => 'validated',
            'approved' => 'approved',
            'rejected' => 'rejected',
            'printed' => 'printed',
            'delivered' => 'delivered',
            'expired' => 'expired',
            'cancelled' => 'cancelled'
        ];
        
        return $statusActionMap[$status] ?? 'updated';
    }
    
    /**
     * Notifier l'expiration automatique d'une carte
     */
    public function notifyCardExpired(ConsularCard $card, User $systemUser): void
    {
        $this->handleAutomaticStatusChange($card, 'expired', $systemUser, 'Carte expirée automatiquement');
    }
    
    /**
     * Notifier l'annulation automatique d'une carte
     */
    public function notifyCardCancelled(ConsularCard $card, User $systemUser, string $reason): void
    {
        $this->handleAutomaticStatusChange($card, 'cancelled', $systemUser, $reason);
    }

    /**
     * Get supervisors
     */
    private function getSupervisors(): array
    {
        return User::role('supervisor')->where('is_active', true)->get()->toArray();
    }

    /**
     * Get admins
     */
    private function getAdmins(): array
    {
        return User::role('admin')->where('is_active', true)->get()->toArray();
    }

    /**
     * Get supervisors and admins
     */
    private function getSupervisorsAndAdmins(): array
    {
        return User::role(['supervisor', 'admin'])->where('is_active', true)->get()->toArray();
    }

    /**
     * Get printing staff
     */
    private function getPrintingStaff(): array
    {
        return User::permission('manage_printing')->where('is_active', true)->get()->toArray();
    }

    /**
     * Get delivery staff
     */
    private function getDeliveryStaff(): array
    {
        return User::permission('manage_delivery')->where('is_active', true)->get()->toArray();
    }

    /**
     * Get all staff
     */
    private function getAllStaff(): array
    {
        return User::role(['admin', 'supervisor', 'staff'])->where('is_active', true)->get()->toArray();
    }

    /**
     * Notify card creation
     */
    public function notifyCardCreated(ConsularCard $card, User $user): void
    {
        $this->notifyStatusChange($card, 'created', $user);
    }

    /**
     * Notify card submission
     */
    public function notifyCardSubmitted(ConsularCard $card, User $user, ?string $comment = null): void
    {
        $this->notifyStatusChange($card, 'submitted', $user, $comment, 'draft', 'submitted');
    }

    /**
     * Notify card validation
     */
    public function notifyCardValidated(ConsularCard $card, User $user, ?string $comment = null): void
    {
        $this->notifyStatusChange($card, 'validated', $user, $comment, 'submitted', 'supervisor_validated');
    }

    /**
     * Notify card approval
     */
    public function notifyCardApproved(ConsularCard $card, User $user, ?string $comment = null): void
    {
        $this->notifyStatusChange($card, 'approved', $user, $comment, $card->status, 'approved');
    }

    /**
     * Notify card rejection
     */
    public function notifyCardRejected(ConsularCard $card, User $user, string $reason): void
    {
        $this->notifyStatusChange($card, 'rejected', $user, $reason, $card->status, 'rejected');
    }

    /**
     * Notify card printing
     */
    public function notifyCardPrinted(ConsularCard $card, User $user): void
    {
        $this->notifyStatusChange($card, 'printed', $user, null, 'approved', 'printed');
    }

    /**
     * Notify card delivery
     */
    public function notifyCardDelivered(ConsularCard $card, User $user): void
    {
        $this->notifyStatusChange($card, 'delivered', $user, null, 'printed', 'delivered');
    }

    /**
     * Notify card expiration (legacy method - use notifyCardExpired from automatic status change)
     */
    public function notifyCardExpiredLegacy(ConsularCard $card): void
    {
        // Utiliser un utilisateur système pour les notifications automatiques
        $systemUser = User::where('email', 'system@senid.sn')->first() ?? auth()->user();
        $this->notifyStatusChange($card, 'expired', $systemUser, null, $card->status, 'expired');
    }

    /**
     * Notify card renewal
     */
    public function notifyCardRenewed(ConsularCard $newCard, ConsularCard $oldCard, User $user): void
    {
        $this->notifyStatusChange($newCard, 'renewed', $user, "Renouvellement de la carte N° {$oldCard->card_number}");
    }
}
