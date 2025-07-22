<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class ConsulateConfigService
{
    /**
     * Get consulate setting with fallback to config
     */
    public static function get(string $key, $default = null)
    {
        try {
            // Try to get from database first
            $dbValue = Setting::getValue("consulat_{$key}", null);

            if ($dbValue !== null) {
                return $dbValue;
            }

            // Fallback to config
            $configKey = strtoupper("CONSULAT_{$key}");
            return config("consulat.{$key}") ?? env($configKey, $default);

        } catch (\Exception $e) {
            // If database is not available, fallback to config
            return config("consulat.{$key}") ?? $default;
        }
    }

    /**
     * Get consulate logo URL
     */
    public static function getLogoUrl(): string
    {
        try {
            $logo = static::get('logo', '/assets/img/logosn.png');

            // If it's a default img path, return public asset URL
            if (str_starts_with($logo, '/img')) {
                return asset(ltrim($logo, '/'));
            }

            // If it's an assets path, return asset URL
            if (str_starts_with($logo, '/assets')) {
                return asset(ltrim($logo, '/'));
            }

            // If it's an uploaded file, return storage URL
            return asset('storage/' . $logo);

        } catch (\Exception $e) {
            // Fallback to default logo in public/assets/img
            return asset('assets/img/logosn.png');
        }
    }

    /**
     * Get consulate name
     */
    public static function getName(): string
    {
        return static::get('name', 'Consulat du Sénégal');
    }

    /**
     * Get consulate code for registration numbers
     */
    public static function getCode(): string
    {
        return static::get('code', 'CGXXX');
    }

    /**
     * Get consulate full address
     */
    public static function getFullAddress(): string
    {
        $address = static::get('address', '');
        $city = static::get('city', '');
        $country = static::get('country', '');

        $parts = array_filter([$address, $city, $country]);
        return implode(', ', $parts);
    }

    /**
     * Get all consulate information
     */
    public static function getInfo(): array
    {
        return [
            'name' => static::getName(),
            'code' => static::getCode(),
            'type' => static::get('type', 'consulat'),
            'city' => static::get('city', ''),
            'country' => static::get('country', ''),
            'address' => static::get('address', ''),
            'phone' => static::get('phone', ''),
            'fax' => static::get('fax', ''),
            'email' => static::get('email', ''),
            'website' => static::get('website', ''),
            'consul_name' => static::get('consul_name', ''),
            'consul_title' => static::get('consul_title', ''),
            'logo' => static::getLogoUrl(),
        ];
    }
}
