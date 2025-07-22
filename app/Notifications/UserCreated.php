<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;
use App\Models\NotificationTemplate;
use Illuminate\Support\Facades\Mail;

class UserCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected User $user,
        protected ?string $temporaryPassword = null
    ) {
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        // Recherche d'un template personnalisé
        $template = NotificationTemplate::where('channel', 'email')
            ->where('type', 'user_created')
            ->where('enabled', true)
            ->first();
        if ($template) {
            // Variables disponibles pour le template
            $vars = [
                'nom' => $notifiable->name,
                'email' => $notifiable->email,
                'temporaryPassword' => $this->temporaryPassword,
                'user' => $notifiable,
            ];
            $content = $template->content;
            foreach ($vars as $key => $value) {
                $content = str_replace(['{{ ' . $key . ' }}', '{' . $key . '}'], $value, $content);
            }
            $mail = (new MailMessage)
                ->subject($template->subject ?: 'Votre compte SENID a été créé')
                ->line($content);
            return $mail;
        }
        // Fallback : template Laravel par défaut
        $mail = (new MailMessage)
            ->subject('Votre compte SENID a été créé')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line('Un compte utilisateur vient d\'être créé pour vous sur la plateforme SENID.')
            ->line('Vos identifiants :')
            ->line('Email : ' . $notifiable->email);
        if ($this->temporaryPassword) {
            $mail->line('Mot de passe temporaire : ' . $this->temporaryPassword);
        }
        $mail->action('Se connecter', url('/login'));
        $mail->line('Merci d\'utiliser la plateforme SENID.');
        return $mail;
    }

    public function toArray($notifiable): array
    {
        return [
            'user_id' => $this->user->id,
            'email' => $this->user->email,
            'message' => 'Un compte utilisateur a été créé pour ' . $this->user->name,
        ];
    }
}
