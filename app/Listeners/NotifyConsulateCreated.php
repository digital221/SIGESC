<?php

namespace App\Listeners;

use App\Events\ConsulateCreated;
use App\Notifications\ConsulateCreated as ConsulateCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyConsulateCreated implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ConsulateCreated $event): void
    {
        $consulate = $event->consulate;

        // Notify all admin users
        $admins = \App\Models\User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ConsulateCreatedNotification($consulate));
        }

        Log::info('Consulate created notification sent', [
            'consulate_id' => $consulate->id,
            'consulate_name' => $consulate->name,
            'admins_notified' => $admins->count(),
        ]);
    }
}
