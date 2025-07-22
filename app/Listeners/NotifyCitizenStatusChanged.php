<?php

namespace App\Listeners;

use App\Events\CitizenStatusChanged;
use App\Notifications\CitizenStatusChanged as CitizenStatusChangedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyCitizenStatusChanged implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(CitizenStatusChanged $event): void
    {
        $citizen = $event->citizen;

        // Notify all admin users
        $admins = \App\Models\User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new CitizenStatusChangedNotification($citizen));
        }

        // Notify the consulate staff
        $consulateStaff = \App\Models\User::role('consulate_staff')
            ->where('consulate_id', $citizen->consulate_id)
            ->get();
        foreach ($consulateStaff as $staff) {
            $staff->notify(new CitizenStatusChangedNotification($citizen));
        }

        Log::info('Citizen status changed notification sent', [
            'citizen_id' => $citizen->id,
            'citizen_name' => $citizen->first_name . ' ' . $citizen->last_name,
            'is_active' => $citizen->is_active,
            'admins_notified' => $admins->count(),
            'staff_notified' => $consulateStaff->count(),
        ]);
    }
}
