<?php

namespace App\Notifications;

use App\Models\Citizen;
use App\Models\NotificationTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CitizenUpdated extends Notification implements ShouldQueue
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
            ->where('type', 'citizen_updated')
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
                ->subject($template->subject ?: 'Informations citoyen modifiées')
                ->line($content);
            return $mail;
        }
        // Fallback
        return (new MailMessage)
            ->subject('Citizen Information Updated')
            ->greeting('Hello ' . $notifiable->name)
            ->line('Citizen information has been updated:')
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
            'message' => 'Citizen information has been updated: ' . $this->citizen->first_name . ' ' . $this->citizen->last_name,
        ];
    }
}
