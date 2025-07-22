<?php

namespace App\Providers;

use App\Contracts\ConsulateServiceInterface;
use App\Services\ConsulateService;
use Illuminate\Support\ServiceProvider;

class ServiceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ConsulateServiceInterface::class, ConsulateService::class);
    }

    public function boot(): void
    {
        //
    }
}
