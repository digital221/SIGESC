<?php

namespace App\Providers;

use App\Events\CitizenCreated;
use App\Events\CitizenDeleted;
use App\Events\CitizenStatusChanged;
use App\Events\CitizenUpdated;
use App\Events\ConsulateCreated;
use App\Events\ConsulateDeleted;
use App\Events\ConsulateStatusChanged;
use App\Events\ConsulateUpdated;
use App\Listeners\NotifyCitizenCreated;
use App\Listeners\NotifyCitizenDeleted;
use App\Listeners\NotifyCitizenStatusChanged;
use App\Listeners\NotifyCitizenUpdated;
use App\Listeners\NotifyConsulateCreated;
use App\Listeners\NotifyConsulateDeleted;
use App\Listeners\NotifyConsulateStatusChanged;
use App\Listeners\NotifyConsulateUpdated;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Listeners\LogSuccessfulLogin;
use App\Listeners\LogSuccessfulLogout;
use App\Listeners\LogFailedLogin;
use App\Listeners\LogUserActivity;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        Login::class => [
            LogSuccessfulLogin::class,
            \App\Listeners\LogUserActivity::class . '@handleLogin',
        ],
        Logout::class => [
            LogSuccessfulLogout::class,
            \App\Listeners\LogUserActivity::class . '@handleLogout',
        ],
        Failed::class => [
            LogFailedLogin::class,
        ],
            // Consulate Events
        ConsulateCreated::class => [
            NotifyConsulateCreated::class,
        ],
        ConsulateUpdated::class => [
            NotifyConsulateUpdated::class,
        ],
        ConsulateDeleted::class => [
            NotifyConsulateDeleted::class,
        ],
        ConsulateStatusChanged::class => [
            NotifyConsulateStatusChanged::class,
        ],
            // Citizen Events
        CitizenCreated::class => [
            NotifyCitizenCreated::class,
        ],
        CitizenUpdated::class => [
            NotifyCitizenUpdated::class,
        ],
        CitizenDeleted::class => [
            NotifyCitizenDeleted::class,
        ],
        CitizenStatusChanged::class => [
            NotifyCitizenStatusChanged::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
