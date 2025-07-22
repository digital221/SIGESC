<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ConsulSignatureService
{
    /**
     * Generate and store the Consul's signature
     *
     * @return string The path to the stored signature
     */
    public static function generate()
    {
        try {
            // Get Consul information from config or ConsulateConfigService
            $consulName = ConsulateConfigService::get('consul_name', 'Le Consul');
            $consulTitle = ConsulateConfigService::get('consul_title', 'Consul Général');
            
            // Create a new image manager instance with GD driver
            $manager = new ImageManager(new Driver());

            // Create a new image with transparent background
            $image = $manager->create(600, 300);

            // Use custom font for signature
            $fontPath = public_path('assets/fonts/OpenSans-Bold.ttf');
            
            // Fallback to default system font if custom font not available
            if (!file_exists($fontPath)) {
                Log::warning('Consul signature font not found, using default font', ['path' => $fontPath]);
                $fontPath = null;  // will use default font
            }

            // Add the Consul's name
            $image->text($consulName, 300, 120, function ($font) use ($fontPath) {
                if ($fontPath) {
                    $font->file($fontPath);
                }
                $font->size(48);
                $font->color('#000000');
                $font->align('center');
                $font->valign('middle');
            });

            // Add the Consul's title
            $image->text($consulTitle, 300, 180, function ($font) use ($fontPath) {
                if ($fontPath) {
                    $font->file($fontPath);
                }
                $font->size(36);
                $font->color('#000000');
                $font->align('center');
                $font->valign('middle');
            });
            
            // Generate a unique filename
            $filename = 'signatures/consul/' . Str::random(40) . '.png';

            // Ensure directory exists
            Storage::disk('public')->makeDirectory('signatures/consul');

            // Save the image
            Storage::disk('public')->put($filename, $image->encode());

            return $filename;
        } catch (\Exception $e) {
            // Log error
            Log::error('Error generating consul signature', [
                'error' => $e->getMessage()
            ]);
            
            // Return default signature path to avoid errors
            return 'signatures/default_signature.png';
        }
    }

    /**
     * Get the current Consul's signature path
     *
     * @return string|null
     */
    public static function getCurrentSignaturePath()
    {
        $signaturePath = config('consulate.consul_signature_path');

        if (!$signaturePath || !Storage::disk('public')->exists($signaturePath)) {
            $signaturePath = self::generate();
            // Update config with new signature path
            config(['consulate.consul_signature_path' => $signaturePath]);
        }

        return $signaturePath;
    }
}
