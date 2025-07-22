<?php

namespace App\Listeners;

use App\Events\ConsulateStatusChanged;
use App\Notifications\ConsulateStatusChanged as ConsulateStatusChangedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyConsulateStatusChanged implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ConsulateStatusChanged $event): void
    {
        $consulate = $event->consulate;

        // Notify all admin users
        $admins = \App\Models\User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ConsulateStatusChangedNotification($consulate));
        }

        Log::info('Consulate status changed notification sent', [
            'consulate_id' => $consulate->id,
            'consulate_name' => $consulate->name,
            'is_active' => $consulate->is_active,
            'admins_notified' => $admins->count(),
        ]);
    }
}
