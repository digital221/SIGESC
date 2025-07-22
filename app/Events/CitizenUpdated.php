<?php

namespace App\Events;

use App\Models\Citizen;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CitizenUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Citizen $citizen)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('citizens'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->citizen->id,
            'name' => $this->citizen->first_name . ' ' . $this->citizen->last_name,
            'citizen_code' => $this->citizen->citizen_code,
            'consulate' => $this->citizen->consulate->name,
            'updated_at' => $this->citizen->updated_at,
        ];
    }
}
