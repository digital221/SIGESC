<?php

namespace App\Notifications;

use App\Models\Citizen;
use App\Models\NotificationTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CitizenCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Citizen $citizen)
    {
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $template = NotificationTemplate::where('channel', 'email')
            ->where('type', 'citizen_created')
            ->where('enabled', true)
            ->first();
        if ($template) {
            $citizen = $this->citizen;
            $vars = [
                'nom' => $notifiable->name,
                'email' => $notifiable->email,
                'citizen' => $citizen,
                'citizen_code' => $citizen->citizen_code,
                'first_name' => $citizen->first_name,
                'last_name' => $citizen->last_name,
                'consulate' => $citizen->consulate->name ?? '',
            ];
            $content = $template->content;
            foreach ($vars as $key => $value) {
                $content = str_replace(['{{ ' . $key . ' }}', '{' . $key . '}'], $value, $content);
            }
            $mail = (new MailMessage)
                ->subject($template->subject ?: 'Nouveau citoyen enregistré')
                ->line($content);
            return $mail;
        }
        // Fallback
        return (new MailMessage)
            ->subject('New Citizen Registered')
            ->greeting('Hello ' . $notifiable->name)
            ->line('A new citizen has been registered:')
            ->line('Name: ' . $this->citizen->first_name . ' ' . $this->citizen->last_name)
            ->line('Citizen Code: ' . $this->citizen->citizen_code)
            ->line('Consulate: ' . $this->citizen->consulate->name)
            ->action('View Citizen', url('/citizens/' . $this->citizen->id))
            ->line('Thank you for using our application!');
    }

    public function toArray($notifiable): array
    {
        return [
            'citizen_id' => $this->citizen->id,
            'citizen_name' => $this->citizen->first_name . ' ' . $this->citizen->last_name,
            'citizen_code' => $this->citizen->citizen_code,
            'message' => 'A new citizen has been registered: ' . $this->citizen->first_name . ' ' . $this->citizen->last_name,
        ];
    }
}
