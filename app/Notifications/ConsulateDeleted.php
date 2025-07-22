<?php

namespace App\Notifications;

use App\Models\Consulate;
use App\Models\NotificationTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsulateDeleted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Consulate $consulate)
    {
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $template = NotificationTemplate::where('channel', 'email')
            ->where('type', 'consulate_deleted')
            ->where('enabled', true)
            ->first();
        if ($template) {
            $consulate = $this->consulate;
            $vars = [
                'nom' => $notifiable->name,
                'email' => $notifiable->email,
                'consulate' => $consulate->name,
                'code' => $consulate->code,
                'city' => $consulate->city,
                'country' => $consulate->country,
            ];
            $content = $template->content;
            foreach ($vars as $key => $value) {
                $content = str_replace(['{{ ' . $key . ' }}', '{' . $key . '}'], $value, $content);
            }
            $mail = (new MailMessage)
                ->subject($template->subject ?: 'Consulat supprimé')
                ->line($content);
            return $mail;
        }
        // Fallback
        return (new MailMessage)
            ->subject('Consulate Deleted')
            ->greeting('Hello ' . $notifiable->name)
            ->line('A consulate has been deleted:')
            ->line('Name: ' . $this->consulate->name)
            ->line('Code: ' . $this->consulate->code)
            ->line('Location: ' . $this->consulate->city . ', ' . $this->consulate->country)
            ->line('Thank you for using our application!');
    }

    public function toArray($notifiable): array
    {
        return [
            'consulate_id' => $this->consulate->id,
            'consulate_name' => $this->consulate->name,
            'consulate_code' => $this->consulate->code,
            'message' => 'A consulate has been deleted: ' . $this->consulate->name,
        ];
    }
}
