<?php

namespace App\Listeners;

use App\Services\UserLoginService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogFailedLogin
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
     * @param  \Illuminate\Auth\Events\Failed  $event
     * @return void
     */
    public function handle(Failed $event)
    {
        $this->userLoginService->recordFailedLogin(
            $event->credentials['email'] ?? null,
            request()
        );
    }
}
