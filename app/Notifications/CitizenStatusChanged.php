<?php

namespace App\Notifications;

use App\Models\Citizen;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CitizenStatusChanged extends Notification implements ShouldQueue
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
        $status = $this->citizen->is_active ? 'activated' : 'deactivated';

        return (new MailMessage)
            ->subject('Citizen Status Changed')
            ->greeting('Hello ' . $notifiable->name)
            ->line('A citizen status has been ' . $status . ':')
            ->line('Name: ' . $this->citizen->first_name . ' ' . $this->citizen->last_name)
            ->line('Citizen Code: ' . $this->citizen->citizen_code)
            ->line('Consulate: ' . $this->citizen->consulate->name)
            ->action('View Citizen', url('/citizens/' . $this->citizen->id))
            ->line('Thank you for using our application!');
    }

    public function toArray($notifiable): array
    {
        $status = $this->citizen->is_active ? 'activated' : 'deactivated';

        return [
            'citizen_id' => $this->citizen->id,
            'citizen_name' => $this->citizen->first_name . ' ' . $this->citizen->last_name,
            'citizen_code' => $this->citizen->citizen_code,
            'is_active' => $this->citizen->is_active,
            'message' => 'A citizen status has been ' . $status . ': ' . $this->citizen->first_name . ' ' . $this->citizen->last_name,
        ];
    }
}
