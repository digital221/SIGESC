<?php

namespace App\Listeners;

use App\Services\UserLoginService;
use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogSuccessfulLogout
{
    /**
     * Create the event listener.
     */
    public function __construct(
        protected UserLoginService $userLoginService
    ) {}

    /**
     * Handle the event.
     *
     * @param  \Illuminate\Auth\Events\Logout  $event
     * @return void
     */
    public function handle(Logout $event)
    {
        if ($event->user) {
            $this->userLoginService->recordLogout(
                $event->user,
                request()
            );
        }
    }
}
