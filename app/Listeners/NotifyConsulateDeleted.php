<?php

namespace App\Listeners;

use App\Events\ConsulateDeleted;
use App\Notifications\ConsulateDeleted as ConsulateDeletedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyConsulateDeleted implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ConsulateDeleted $event): void
    {
        $consulate = $event->consulate;

        // Notify all admin users
        $admins = \App\Models\User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ConsulateDeletedNotification($consulate));
        }

        Log::info('Consulate deleted notification sent', [
            'consulate_id' => $consulate->id,
            'consulate_name' => $consulate->name,
            'admins_notified' => $admins->count(),
        ]);
    }
}
