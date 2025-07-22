<?php

namespace App\Notifications;

use App\Models\Consulate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsulateStatusChanged extends Notification implements ShouldQueue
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
        $status = $this->consulate->is_active ? 'activated' : 'deactivated';

        return (new MailMessage)
            ->subject('Consulate Status Changed')
            ->greeting('Hello ' . $notifiable->name)
            ->line('A consulate has been ' . $status . ':')
            ->line('Name: ' . $this->consulate->name)
            ->line('Code: ' . $this->consulate->code)
            ->line('Location: ' . $this->consulate->city . ', ' . $this->consulate->country)
            ->action('View Consulate', url('/consulates/' . $this->consulate->id))
            ->line('Thank you for using our application!');
    }

    public function toArray($notifiable): array
    {
        $status = $this->consulate->is_active ? 'activated' : 'deactivated';

        return [
            'consulate_id' => $this->consulate->id,
            'consulate_name' => $this->consulate->name,
            'consulate_code' => $this->consulate->code,
            'is_active' => $this->consulate->is_active,
            'message' => 'A consulate has been ' . $status . ': ' . $this->consulate->name,
        ];
    }
}
