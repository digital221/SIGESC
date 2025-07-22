<?php

namespace App\Notifications;

use App\Models\ConsularCard;
use App\Models\NotificationTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CardExpiryReminder extends Notification implements ShouldQueue
{
    use Queueable;

    protected $card;

    public function __construct(ConsularCard $card)
    {
        $this->card = $card;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $template = NotificationTemplate::where('channel', 'email')
            ->where('type', 'card_expiry_reminder')
            ->where('enabled', true)
            ->first();
        if ($template) {
            $card = $this->card;
            $vars = [
                'nom' => $notifiable->first_name ?? $notifiable->name,
                'email' => $notifiable->email,
                'card' => $card,
                'card_number' => $card->card_number,
                'expiry_date' => $card->expiry_date->format('d/m/Y'),
                'consulate' => $card->consulate->name ?? '',
                'days_until_expiry' => now()->diffInDays($card->expiry_date),
            ];
            $content = $template->content;
            foreach ($vars as $key => $value) {
                $content = str_replace(['{{ ' . $key . ' }}', '{' . $key . '}'], $value, $content);
            }
            $mail = (new \Illuminate\Notifications\Messages\MailMessage)
                ->subject($template->subject ?: 'Rappel : Votre carte consulaire expire bientôt')
                ->line($content);
            return $mail;
        }
        $daysUntilExpiry = now()->diffInDays($this->card->expiry_date);
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Rappel : Votre carte consulaire expire bientôt')
            ->greeting('Cher(e) ' . $notifiable->first_name)
            ->line('Nous vous informons que votre carte consulaire expire dans ' . $daysUntilExpiry . ' jours.')
            ->line('Détails de votre carte :')
            ->line('- Numéro : ' . $this->card->card_number)
            ->line('- Date d\'expiration : ' . $this->card->expiry_date->format('d/m/Y'))
            ->line('- Consulat : ' . $this->card->consulate->name)
            ->action('Renouveler ma carte', url('/cards/renew/' . $this->card->id))
            ->line('Pour éviter toute interruption de service, nous vous recommandons de renouveler votre carte dès que possible.')
            ->line('Si vous avez déjà renouvelé votre carte, veuillez ignorer ce message.');
    }
}
