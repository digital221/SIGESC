<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use chillerlan\QRCode\QRCode as ChillerlanQRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class QRCodeService
{
    /**
     * Generate QR code for consular card
     */
    public static function generateForConsularCard($consularCard): string
    {
        // Utiliser le nouveau service pour un QR code lisible sans application
        return SecureQRCodeService::generateForConsularCard($consularCard);
    }

    /**
     * Generate QR code for citizen verification
     */
    public static function generateForCitizen($citizen): string
    {
        // Prepare QR code data
        $qrData = [
            'type' => 'citizen_verification',
            'citizen_code' => $citizen->citizen_code,
            'registration_number' => $citizen->registration_number,
            'full_name' => $citizen->first_name . ' ' . $citizen->last_name,
            'verification_url' => url('/verify/citizen/' . $citizen->citizen_code),
            'generated_at' => now()->toISOString(),
        ];

        // Convert to JSON
        $jsonData = json_encode($qrData, JSON_UNESCAPED_UNICODE);

        // Generate unique filename
        $filename = 'qr_codes/citizens/' . Str::slug($citizen->citizen_code) . '_' . time() . '.png';

        try {
            // Generate QR code
            $qrCode = QrCode::format('png')
                ->size(150)
                ->margin(1)
                ->errorCorrection('M')
                ->backgroundColor(255, 255, 255)
                ->color(0, 0, 0)
                ->generate($jsonData);

            // Save to storage
            Storage::disk('public')->put($filename, $qrCode);

        } catch (\Exception $e) {
            Log::error('Citizen QR code generation failed', [
                'error' => $e->getMessage()
            ]);
            // Fallback: create a simple placeholder
            $qrCode = self::createPlaceholderQR(150);
            Storage::disk('public')->put($filename, $qrCode);
        }

        return $filename;
    }

    /**
     * Generate simple QR code with custom data
     */
    public static function generateSimple(string $data, int $size = 200): string
    {
        // Generate unique filename
        $filename = 'qr_codes/simple/' . Str::random(20) . '_' . time() . '.png';

        try {
            // Generate QR code
            $qrCode = QrCode::format('png')
                ->size($size)
                ->margin(1)
                ->errorCorrection('M')
                ->backgroundColor(255, 255, 255)
                ->color(0, 0, 0)
                ->generate($data);

            // Save to storage
            Storage::disk('public')->put($filename, $qrCode);

        } catch (\Exception $e) {
            Log::error('Simple QR code generation failed', [
                'error' => $e->getMessage()
            ]);
            // Fallback: create a placeholder
            $qrCode = self::createPlaceholderQR($size);
            Storage::disk('public')->put($filename, $qrCode);
        }

        return $filename;
    }

    /**
     * Generate QR code with logo
     */
    public static function generateWithLogo(string $data, string $logoPath, int $size = 200): string
    {
        // Generate unique filename
        $filename = 'qr_codes/logo/' . Str::random(20) . '_' . time() . '.png';

        try {
            // Generate QR code with logo
            $qrCode = QrCode::format('png')
                ->size($size)
                ->margin(1)
                ->errorCorrection('H') // High error correction for logo
                ->merge($logoPath, 0.3, true)
                ->generate($data);

            // Save to storage
            Storage::disk('public')->put($filename, $qrCode);

        } catch (\Exception $e) {
            Log::error('QR code with logo generation failed', [
                'error' => $e->getMessage()
            ]);
            // Fallback without logo
            try {
                $qrCode = QrCode::format('png')
                    ->size($size)
                    ->margin(1)
                    ->generate($data);
                Storage::disk('public')->put($filename, $qrCode);
            } catch (\Exception $e2) {
                $qrCode = self::createPlaceholderQR($size);
                Storage::disk('public')->put($filename, $qrCode);
            }
        }

        return $filename;
    }

    /**
     * Delete QR code file
     */
    public static function delete(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    /**
     * Check if QR code file exists
     */
    public static function exists(string $path): bool
    {
        return Storage::disk('public')->exists($path);
    }

    /**
     * Get QR code URL
     */
    public static function getUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    /**
     * Verify QR code data
     */
    public static function verifyData(string $jsonData): array
    {
        try {
            $data = json_decode($jsonData, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Invalid JSON data');
            }

            return [
                'valid' => true,
                'data' => $data,
                'type' => $data['type'] ?? 'unknown',
            ];
        } catch (\Exception $e) {
            return [
                'valid' => false,
                'error' => $e->getMessage(),
                'data' => null,
            ];
        }
    }

    /**
     * Create directories if they don't exist
     */
    public static function ensureDirectories(): void
    {
        $directories = [
            'qr_codes',
            'qr_codes/cards',
            'qr_codes/citizens',
            'qr_codes/simple',
            'qr_codes/logo',
        ];

        foreach ($directories as $directory) {
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
        }
    }

    /**
     * Create a placeholder QR code image when generation fails
     */
    private static function createPlaceholderQR(int $size = 200): string
    {
        // Create a simple PNG image with GD
        $image = imagecreate($size, $size);

        // Define colors
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        $gray = imagecolorallocate($image, 128, 128, 128);

        // Fill background
        imagefill($image, 0, 0, $white);

        // Draw border
        imagerectangle($image, 0, 0, $size - 1, $size - 1, $black);

        // Add "QR" text in center
        $fontSize = max(1, intval($size / 20));
        $textX = intval($size / 2 - 10);
        $textY = intval($size / 2);
        imagestring($image, $fontSize, $textX, $textY, 'QR', $gray);

        // Capture output
        ob_start();
        imagepng($image);
        $imageData = ob_get_contents();
        ob_end_clean();

        // Clean up
        imagedestroy($image);

        return $imageData;
    }
}
