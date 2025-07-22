<?php

namespace App\Events;

use App\Models\Consulate;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConsulateCreated implements ShouldBroadcast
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
            'city' => $this->consulate->city,
            'country' => $this->consulate->country,
            'created_at' => $this->consulate->created_at,
        ];
    }
}
