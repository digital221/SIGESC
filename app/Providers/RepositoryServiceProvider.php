<?php

namespace App\Providers;

use App\Contracts\ConsulateRepositoryInterface;
use App\Repositories\ConsulateRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ConsulateRepositoryInterface::class, ConsulateRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
