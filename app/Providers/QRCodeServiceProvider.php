<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRCodeServiceProvider extends ServiceProvider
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
        // Force GD backend for QR code generation
        if (class_exists('\SimpleSoftwareIO\QrCode\Facades\QrCode')) {
            try {
                // Set default configuration to use GD backend
                config(['qr-code.backend' => 'gd']);
            } catch (\Exception $e) {
                // Silently fail if configuration cannot be set
            }
        }
    }
}
