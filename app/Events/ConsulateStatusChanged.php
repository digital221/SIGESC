<?php

namespace App\Events;

use App\Models\Consulate;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConsulateStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Consulate $consulate)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('consulates'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->consulate->id,
            'name' => $this->consulate->name,
            'code' => $this->consulate->code,
            'is_active' => $this->consulate->is_active,
            'updated_at' => $this->consulate->updated_at,
        ];
    }
}
