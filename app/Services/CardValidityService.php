<?php

namespace App\Services;

use App\Models\Setting;
use Carbon\Carbon;

class CardValidityService
{
    /**
     * Get validity years for all cards (unified duration)
     */
    public static function getValidityYears(string $cardType = null): int
    {
        // Try new unified setting first, then fallback to old standard setting
        $setting = Setting::where('key', 'card_validity_years')->first()
            ?? Setting::where('key', 'card_validity_standard')->first();

        return $setting ? (int) $setting->value : 10;
    }

    /**
     * Calculate expiry date for a card (unified duration for all cards)
     */
    public static function calculateExpiryDate(string $cardType = null, ?Carbon $issueDate = null): Carbon
    {
        $issueDate = $issueDate ?? now();
        $validityYears = self::getValidityYears();

        return $issueDate->copy()->addYears($validityYears);
    }

    /**
     * Check if automatic calculation is enabled
     */
    public static function isAutoCalculationEnabled(): bool
    {
        $setting = Setting::where('key', 'auto_calculate_expiry')->first();
        return $setting ? (bool) $setting->value : true;
    }

    /**
     * Get expiry warning days
     */
    public static function getExpiryWarningDays(): int
    {
        $setting = Setting::where('key', 'card_expiry_warning_days')->first();
        return $setting ? (int) $setting->value : 90;
    }

    /**
     * Get renewal period days
     */
    public static function getRenewalPeriodDays(): int
    {
        $setting = Setting::where('key', 'card_renewal_period_days')->first();
        return $setting ? (int) $setting->value : 180;
    }

    /**
     * Check if expiry notifications are enabled
     */
    public static function areExpiryNotificationsEnabled(): bool
    {
        $setting = Setting::where('key', 'enable_expiry_notifications')->first();
        return $setting ? (bool) $setting->value : true;
    }

    /**
     * Check if expired card renewal is allowed
     */
    public static function isExpiredCardRenewalAllowed(): bool
    {
        $setting = Setting::where('key', 'allow_expired_card_renewal')->first();
        return $setting ? (bool) $setting->value : false;
    }

    /**
     * Check if a card is expiring soon
     */
    public static function isExpiringSoon(Carbon $expiryDate): bool
    {
        $warningDays = self::getExpiryWarningDays();
        return $expiryDate->diffInDays(now()) <= $warningDays && $expiryDate->isFuture();
    }

    /**
     * Check if a card is in renewal period
     */
    public static function isInRenewalPeriod(Carbon $expiryDate): bool
    {
        $renewalDays = self::getRenewalPeriodDays();
        return $expiryDate->diffInDays(now()) <= $renewalDays && $expiryDate->isFuture();
    }

    /**
     * Get card status based on expiry date
     */
    public static function getCardStatus(Carbon $expiryDate): string
    {
        if ($expiryDate->isPast()) {
            return 'expired';
        }

        if (self::isExpiringSoon($expiryDate)) {
            return 'expiring_soon';
        }

        if (self::isInRenewalPeriod($expiryDate)) {
            return 'renewable';
        }

        return 'valid';
    }

    /**
     * Get all card validity settings
     */
    public static function getAllSettings(): array
    {
        return [
            'validity_years' => self::getValidityYears(),
            'expiry_warning_days' => self::getExpiryWarningDays(),
            'renewal_period_days' => self::getRenewalPeriodDays(),
            'auto_calculate_expiry' => self::isAutoCalculationEnabled(),
            'enable_expiry_notifications' => self::areExpiryNotificationsEnabled(),
            'allow_expired_card_renewal' => self::isExpiredCardRenewalAllowed(),
        ];
    }
}
