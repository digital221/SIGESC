<?php

namespace App\Listeners;

use App\Events\CitizenCreated;
use App\Notifications\CitizenCreated as CitizenCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyCitizenCreated implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(CitizenCreated $event): void
    {
        $citizen = $event->citizen;

        // Notify all admin users
        $admins = \App\Models\User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new CitizenCreatedNotification($citizen));
        }

        // Notify the consulate staff
        $consulateStaff = \App\Models\User::role('consulate_staff')
            ->where('consulate_id', $citizen->consulate_id)
            ->get();
        foreach ($consulateStaff as $staff) {
            $staff->notify(new CitizenCreatedNotification($citizen));
        }

        Log::info('Citizen created notification sent', [
            'citizen_id' => $citizen->id,
            'citizen_name' => $citizen->first_name . ' ' . $citizen->last_name,
            'admins_notified' => $admins->count(),
            'staff_notified' => $consulateStaff->count(),
        ]);
    }
}
