<?php

namespace App\Listeners;

use App\Services\ActivityLogService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class LogUserActivity
{
    /**
     * Create the event listener.
     */
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * Handle login events
     */
    public function handleLogin(Login $event)
    {
        $user = $event->user;
        $this->activityLogService->logLogin("L'utilisateur {$user->name} s'est connecté");
    }
    
    /**
     * Handle logout events
     */
    public function handleLogout(Logout $event)
    {
        $user = $event->user;
        if ($user) {
            $this->activityLogService->logLogout("L'utilisateur {$user->name} s'est déconnecté");
        }
    }
}
