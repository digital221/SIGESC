<?php

namespace App\Events;

use App\Models\ConsularCard;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConsularCardStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $consularCard;
    public $previousStatus;
    public $newStatus;
    public $user;
    public $comment;
    public $timestamp;

    /**
     * Create a new event instance.
     */
    public function __construct(ConsularCard $consularCard, string $previousStatus, string $newStatus, User $user, ?string $comment = null)
    {
        $this->consularCard = $consularCard;
        $this->previousStatus = $previousStatus;
        $this->newStatus = $newStatus;
        $this->user = $user;
        $this->comment = $comment;
        $this->timestamp = now();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        $channels = [
            new PrivateChannel('consular-card.' . $this->consularCard->id),
            new PrivateChannel('citizen.' . $this->consularCard->citizen_id),
        ];
        
        // Ajouter le canal du consulat si l'utilisateur est authentifié
        $user = auth()->user();
        if ($user && $user->consulate_id) {
            $channels[] = new PrivateChannel('consulate.' . $user->consulate_id);
        } else {
            $channels[] = new PrivateChannel('consulate.global');
        }
        
        return $channels;
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'card_id' => $this->consularCard->id,
            'card_number' => $this->consularCard->card_number,
            'citizen_name' => $this->consularCard->citizen->full_name,
            'previous_status' => $this->previousStatus,
            'new_status' => $this->newStatus,
            'status_label' => $this->getStatusLabel($this->newStatus),
            'user_name' => $this->user->name,
            'comment' => $this->comment,
            'timestamp' => $this->timestamp->toISOString(),
        ];
    }

    /**
     * Get human-readable status label
     */
    private function getStatusLabel(string $status): string
    {
        $labels = [
            'draft' => 'Brouillon',
            'submitted' => 'Soumise',
            'pending' => 'En attente',
            'supervisor_validated' => 'Validée par superviseur',
            'admin_approved' => 'Approuvée par admin',
            'approved' => 'Approuvée',
            'printed' => 'Imprimée',
            'delivered' => 'Livrée',
            'rejected' => 'Rejetée',
            'expired' => 'Expirée',
            'cancelled' => 'Annulée',
        ];

        return $labels[$status] ?? ucfirst($status);
    }
}
