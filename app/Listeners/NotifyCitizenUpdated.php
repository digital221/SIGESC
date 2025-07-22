<?php

namespace App\Listeners;

use App\Events\CitizenUpdated;
use App\Notifications\CitizenUpdated as CitizenUpdatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyCitizenUpdated implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(CitizenUpdated $event): void
    {
        $citizen = $event->citizen;

        // Notify all admin users
        $admins = \App\Models\User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new CitizenUpdatedNotification($citizen));
        }

        // Notify the consulate staff
        $consulateStaff = \App\Models\User::role('consulate_staff')
            ->where('consulate_id', $citizen->consulate_id)
            ->get();
        foreach ($consulateStaff as $staff) {
            $staff->notify(new CitizenUpdatedNotification($citizen));
        }

        Log::info('Citizen updated notification sent', [
            'citizen_id' => $citizen->id,
            'citizen_name' => $citizen->first_name . ' ' . $citizen->last_name,
            'admins_notified' => $admins->count(),
            'staff_notified' => $consulateStaff->count(),
        ]);
    }
}
