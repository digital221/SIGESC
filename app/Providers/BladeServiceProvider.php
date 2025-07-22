<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Services\ConsulateConfigService;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Directive pour afficher le logo du consulat
        Blade::directive('consulateLogo', function ($expression) {
            return "<?php echo \App\Services\ConsulateConfigService::getLogoUrl(); ?>";
        });

        // Directive pour afficher le nom du consulat
        Blade::directive('consulateName', function ($expression) {
            return "<?php echo \App\Services\ConsulateConfigService::getName(); ?>";
        });

        // Directive pour afficher l'adresse complète du consulat
        Blade::directive('consulateAddress', function ($expression) {
            return "<?php echo \App\Services\ConsulateConfigService::getFullAddress(); ?>";
        });
    }
}
