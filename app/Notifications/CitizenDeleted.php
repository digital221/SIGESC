<?php

namespace App\Notifications;

use App\Models\Citizen;
use App\Models\NotificationTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CitizenDeleted extends Notification implements ShouldQueue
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
            ->where('type', 'citizen_deleted')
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
                ->subject($template->subject ?: 'Citoyen supprimé')
                ->line($content);
            return $mail;
        }
        // Fallback
        return (new MailMessage)
            ->subject('Citizen Record Deleted')
            ->greeting('Hello ' . $notifiable->name)
            ->line('A citizen record has been deleted:')
            ->line('Name: ' . $this->citizen->first_name . ' ' . $this->citizen->last_name)
            ->line('Citizen Code: ' . $this->citizen->citizen_code)
            ->line('Consulate: ' . $this->citizen->consulate->name)
            ->line('Thank you for using our application!');
    }

    public function toArray($notifiable): array
    {
        return [
            'citizen_id' => $this->citizen->id,
            'citizen_name' => $this->citizen->first_name . ' ' . $this->citizen->last_name,
            'citizen_code' => $this->citizen->citizen_code,
            'message' => 'A citizen record has been deleted: ' . $this->citizen->first_name . ' ' . $this->citizen->last_name,
        ];
    }
}
