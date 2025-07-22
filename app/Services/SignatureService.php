<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SignatureService
{
    /**
     * Generate and store a digital signature
     *
     * @param string $text The text to sign
     * @param string $fontPath Path to the font file
     * @return string The path to the stored signature
     */
    public static function generateSignature($text, $fontPath = null)
    {
        // Create a new image manager instance
        $manager = new ImageManager(new Driver());

        // Create a new image with transparent background
        $image = $manager->create(400, 200, [0, 0, 0, 0]);

        // Use default font if not specified
        if (!$fontPath) {
            $fontPath = public_path('assets/fonts/OpenSans-Bold.ttf');
        }

        // Add the text to the image
        $image->text($text, 200, 100, function ($font) use ($fontPath) {
            $font->file($fontPath);
            $font->size(40);
            $font->color('#000000');
            $font->align('center');
            $font->valign('middle');
        });

        // Save the image - utiliser l'API d'Intervention Image v3 correctement
        $path = 'signatures/' . Str::random(40) . '.png';
        // Dans Intervention Image v3, encode() sans paramètre utilise le format de l'extension du fichier
        $encodedImage = $image->toPng();
        Storage::disk('public')->put($path, $encodedImage);

        return $path;
    }

    /**
     * Generate a signature for a consular card
     *
     * @param \App\Models\ConsularCard $card
     * @return string The path to the stored signature
     */
    public static function generateCardSignature($card)
    {
        try {
            // Get the consulate name and code
            $consulateName = \App\Services\ConsulateConfigService::getName() ?? 'Consulat du Sénégal';
            $consulateCode = \App\Services\ConsulateConfigService::get('code', 'SEN');

            // Create the signature text
            $signatureText = "Signature électronique\n" . $consulateName . "\n" . $consulateCode;

            // Generate and store the signature
            return self::generateSignature($signatureText);
        } catch (\Exception $e) {
            // Log error
            \Illuminate\Support\Facades\Log::error('Error generating card signature', [
                'error' => $e->getMessage(),
                'card' => $card ? $card->id : null
            ]);
            
            // Return default signature path to avoid errors
            return 'signatures/default_signature.png';
        }
    }

    /**
     * Generate the Consul's signature for a consular card
     *
     * @param \App\Models\ConsularCard $card
     * @return string The path to the stored signature
     */
    public static function generateConsulSignature($card)
    {
        // Get the Consul's name and title
        $consulName = \App\Services\ConsulateConfigService::get('consul_name', 'Le Consul');
        $consulTitle = \App\Services\ConsulateConfigService::get('consul_title', 'Consul Général');

        // Create the signature text
        $signatureText = $consulName . "\n" . $consulTitle;

        // Generate and store the signature
        return self::generateSignature($signatureText);
    }
}
