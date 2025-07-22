<?php

namespace App\Notifications;

use App\Models\ConsularCard;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class ConsularCardNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $consularCard;
    protected $action;
    protected $user;
    protected $comment;
    protected $previousStatus;
    protected $newStatus;

    /**
     * Create a new notification instance.
     */
    public function __construct(ConsularCard $consularCard, string $action, User $user, ?string $comment = null, ?string $previousStatus = null, ?string $newStatus = null)
    {
        $this->consularCard = $consularCard;
        $this->action = $action;
        $this->user = $user;
        $this->comment = $comment;
        $this->previousStatus = $previousStatus;
        $this->newStatus = $newStatus;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];
        
        // Ajouter email pour certaines actions importantes
        if (in_array($this->action, ['approved', 'rejected', 'delivered', 'printed'])) {
            $channels[] = 'mail';
        }
        
        // Ajouter WhatsApp si disponible et configuré
        if ($this->shouldSendWhatsApp($notifiable)) {
            $channels[] = 'whatsapp';
        }
        
        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject($this->getEmailSubject())
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line($this->getMainMessage())
            ->line('**Détails de la carte :**')
            ->line('• Numéro : ' . $this->consularCard->card_number)
            ->line('• Citoyen : ' . $this->consularCard->citizen->full_name)
            ->line('• Statut : ' . $this->getStatusLabel($this->newStatus ?? $this->consularCard->status));

        if ($this->comment) {
            $message->line('**Commentaire :** ' . $this->comment);
        }

        $message->action('Voir la carte', route('consular-cards.show', $this->consularCard))
                ->line('Cette notification a été générée automatiquement par le système SENID.')
                ->salutation('Cordialement, L\'équipe du Consulat');

        return $message;
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'consular_card',
            'action' => $this->action,
            'card_id' => $this->consularCard->id,
            'card_number' => $this->consularCard->card_number,
            'citizen_id' => $this->consularCard->citizen_id,
            'citizen_name' => $this->consularCard->citizen->full_name,
            'previous_status' => $this->previousStatus,
            'new_status' => $this->newStatus ?? $this->consularCard->status,
            'status_label' => $this->getStatusLabel($this->newStatus ?? $this->consularCard->status),
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'comment' => $this->comment,
            'title' => $this->getNotificationTitle(),
            'message' => $this->getMainMessage(),
            'icon' => $this->getActionIcon(),
            'color' => $this->getActionColor(),
            'url' => route('consular-cards.show', $this->consularCard),
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Get WhatsApp message representation
     */
    public function toWhatsApp(object $notifiable): string
    {
        $message = "🏛️ *CONSULAT DU SÉNÉGAL*\n\n";
        $message .= "📋 *Mise à jour de votre dossier*\n\n";
        $message .= "Bonjour " . $notifiable->name . ",\n\n";
        $message .= $this->getMainMessage() . "\n\n";
        $message .= "📄 *Détails :*\n";
        $message .= "• Carte N° : " . $this->consularCard->card_number . "\n";
        $message .= "• Statut : " . $this->getStatusLabel($this->newStatus ?? $this->consularCard->status) . "\n";
        
        if ($this->comment) {
            $message .= "• Commentaire : " . $this->comment . "\n";
        }
        
        $message .= "\n📞 Pour plus d'informations, contactez le consulat.\n";
        $message .= "\n_Message automatique - Ne pas répondre_";
        
        return $message;
    }

    /**
     * Get notification title based on action
     */
    private function getNotificationTitle(): string
    {
        $titles = [
            'created' => 'Nouvelle carte consulaire créée',
            'submitted' => 'Carte soumise pour validation',
            'validated' => 'Carte validée par le superviseur',
            'approved' => 'Carte approuvée',
            'rejected' => 'Carte rejetée',
            'printed' => 'Carte imprimée',
            'delivered' => 'Carte livrée',
            'cancelled' => 'Carte annulée',
            'expired' => 'Carte expirée',
            'renewed' => 'Carte renouvelée',
        ];

        return $titles[$this->action] ?? 'Mise à jour de la carte';
    }

    /**
     * Get main notification message
     */
    private function getMainMessage(): string
    {
        $messages = [
            'created' => 'Une nouvelle carte consulaire a été créée pour ' . $this->consularCard->citizen->full_name . '.',
            'submitted' => 'La carte consulaire N° ' . $this->consularCard->card_number . ' a été soumise pour validation.',
            'validated' => 'La carte consulaire N° ' . $this->consularCard->card_number . ' a été validée par le superviseur.',
            'approved' => 'Excellente nouvelle ! Votre carte consulaire N° ' . $this->consularCard->card_number . ' a été approuvée.',
            'rejected' => 'Votre carte consulaire N° ' . $this->consularCard->card_number . ' a été rejetée.',
            'printed' => 'Votre carte consulaire N° ' . $this->consularCard->card_number . ' a été imprimée et est en cours de finalisation.',
            'delivered' => 'Votre carte consulaire N° ' . $this->consularCard->card_number . ' a été livrée avec succès.',
            'cancelled' => 'La carte consulaire N° ' . $this->consularCard->card_number . ' a été annulée.',
            'expired' => 'La carte consulaire N° ' . $this->consularCard->card_number . ' a expiré.',
            'renewed' => 'La carte consulaire N° ' . $this->consularCard->card_number . ' a été renouvelée.',
        ];

        return $messages[$this->action] ?? 'La carte consulaire N° ' . $this->consularCard->card_number . ' a été mise à jour.';
    }

    /**
     * Get email subject
     */
    private function getEmailSubject(): string
    {
        return '[SENID] ' . $this->getNotificationTitle() . ' - N° ' . $this->consularCard->card_number;
    }

    /**
     * Get action icon
     */
    private function getActionIcon(): string
    {
        $icons = [
            'created' => 'mdi-plus-circle',
            'submitted' => 'mdi-send',
            'validated' => 'mdi-check-circle',
            'approved' => 'mdi-check-circle',
            'rejected' => 'mdi-close-circle',
            'printed' => 'mdi-printer',
            'delivered' => 'mdi-truck-delivery',
            'cancelled' => 'mdi-cancel',
            'expired' => 'mdi-clock-alert',
            'renewed' => 'mdi-refresh-circle',
        ];

        return $icons[$this->action] ?? 'mdi-information';
    }

    /**
     * Get action color
     */
    private function getActionColor(): string
    {
        $colors = [
            'created' => 'primary',
            'submitted' => 'info',
            'validated' => 'success',
            'approved' => 'success',
            'rejected' => 'danger',
            'printed' => 'warning',
            'delivered' => 'success',
            'cancelled' => 'secondary',
            'expired' => 'danger',
            'renewed' => 'primary',
        ];

        return $colors[$this->action] ?? 'secondary';
    }

    /**
     * Get status label
     */
    private function getStatusLabel(string $status): string
    {
        $labels = [
            'draft' => 'Brouillon',
            'submitted' => 'Soumise',
            'pending' => 'En attente',
            'supervisor_validated' => 'Validée',
            'admin_approved' => 'Approuvée',
            'approved' => 'Approuvée',
            'printed' => 'Imprimée',
            'delivered' => 'Livrée',
            'rejected' => 'Rejetée',
            'expired' => 'Expirée',
            'cancelled' => 'Annulée',
        ];

        return $labels[$status] ?? ucfirst($status);
    }

    /**
     * Determine if WhatsApp notification should be sent
     */
    private function shouldSendWhatsApp(object $notifiable): bool
    {
        // Envoyer WhatsApp seulement pour le citoyen et pour certaines actions importantes
        if (!($notifiable instanceof \App\Models\Citizen)) {
            return false;
        }

        if (!$notifiable->phone) {
            return false;
        }

        // Actions importantes qui méritent un WhatsApp
        $whatsappActions = ['approved', 'rejected', 'printed', 'delivered'];
        
        return in_array($this->action, $whatsappActions);
    }
}
