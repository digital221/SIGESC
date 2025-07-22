<?php

namespace App\Listeners;

use App\Events\ConsulateUpdated;
use App\Notifications\ConsulateUpdated as ConsulateUpdatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyConsulateUpdated implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ConsulateUpdated $event): void
    {
        $consulate = $event->consulate;

        // Notify all admin users
        $admins = \App\Models\User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ConsulateUpdatedNotification($consulate));
        }

        Log::info('Consulate updated notification sent', [
            'consulate_id' => $consulate->id,
            'consulate_name' => $consulate->name,
            'admins_notified' => $admins->count(),
        ]);
    }
}
