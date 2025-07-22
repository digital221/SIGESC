<?php

namespace App\Services;

use App\Models\Citizen;
use Illuminate\Support\Facades\DB;

class RegistrationNumberService
{
    /**
     * Generate a new registration number for a citizen
     * Format: {CONSULATE_CODE}/{SEQUENCE}/{YEAR}
     * Example: CGSNY/00659/2025
     */
    public static function generate(): string
    {
        $year = now()->year;
        $consulateCode = ConsulateConfigService::getCode();

        // Try to generate a unique number
        $maxAttempts = 10;
        $attempt = 0;

        do {
            // Get the next sequence number for this year
            $sequence = static::getNextSequenceNumber($year);

            // Format the sequence with leading zeros (5 digits)
            $formattedSequence = str_pad($sequence, 5, '0', STR_PAD_LEFT);

            // Generate the registration number
            $registrationNumber = "{$consulateCode}/{$formattedSequence}/{$year}";

            // Check if this number already exists
            $exists = Citizen::where('registration_number', $registrationNumber)->exists();

            if (!$exists) {
                return $registrationNumber;
            }

            $attempt++;
        } while ($attempt < $maxAttempts);

        // If we couldn't generate a unique number after max attempts,
        // append a random suffix to ensure uniqueness
        $randomSuffix = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
        return "{$consulateCode}/{$formattedSequence}/{$year}-{$randomSuffix}";
    }

    /**
     * Get the next sequence number for the given year
     */
    private static function getNextSequenceNumber(int $year): int
    {
        // Use a database transaction to ensure atomicity
        return DB::transaction(function () use ($year) {
            // Get the last sequence number for this year
            $lastNumber = Citizen::whereYear('created_at', $year)
                ->whereNotNull('registration_number')
                ->orderBy('registration_number', 'desc')
                ->value('registration_number');

            if ($lastNumber) {
                // Parse the last number to get its sequence
                $parts = static::parse($lastNumber);
                if ($parts && $parts['year'] === $year) {
                    return $parts['sequence'] + 1;
                }
            }

            // If no numbers exist for this year, start with 1
            return 1;
        });
    }

    /**
     * Parse a registration number to extract its components
     * Returns array with 'code', 'sequence', 'year' or null if invalid
     */
    public static function parse(string $registrationNumber): ?array
    {
        $pattern = '/^([A-Z]+)\/(\d{5})\/(\d{4})$/';

        if (preg_match($pattern, $registrationNumber, $matches)) {
            return [
                'code' => $matches[1],
                'sequence' => (int) $matches[2],
                'year' => (int) $matches[3],
            ];
        }

        return null;
    }

    /**
     * Validate a registration number format
     */
    public static function isValid(string $registrationNumber): bool
    {
        return static::parse($registrationNumber) !== null;
    }

    /**
     * Get statistics for registration numbers
     */
    public static function getStats(): array
    {
        $currentYear = now()->year;

        return [
            'total_current_year' => Citizen::whereYear('created_at', $currentYear)
                ->whereNotNull('registration_number')
                ->count(),
            'total_all_time' => Citizen::whereNotNull('registration_number')->count(),
            'last_number_current_year' => static::getLastNumberForYear($currentYear),
            'consulate_code' => ConsulateConfigService::getCode(),
        ];
    }

    /**
     * Get the last registration number for a specific year
     */
    private static function getLastNumberForYear(int $year): ?string
    {
        return Citizen::whereYear('created_at', $year)
            ->whereNotNull('registration_number')
            ->orderBy('created_at', 'desc')
            ->value('registration_number');
    }

    /**
     * Regenerate registration numbers for existing citizens without one
     * This method should be used carefully and preferably in a maintenance command
     */
    public static function regenerateForExistingCitizens(): array
    {
        $citizens = Citizen::whereNull('registration_number')
            ->orderBy('created_at')
            ->get();

        $updated = [];
        $errors = [];

        foreach ($citizens as $citizen) {
            try {
                $year = $citizen->created_at->year;
                $consulateCode = ConsulateConfigService::getCode();

                // Get sequence based on creation order within the year
                $sequence = Citizen::where('created_at', '<', $citizen->created_at)
                    ->whereYear('created_at', $year)
                    ->count() + 1;

                $formattedSequence = str_pad($sequence, 5, '0', STR_PAD_LEFT);
                $registrationNumber = "{$consulateCode}/{$formattedSequence}/{$year}";

                $citizen->update(['registration_number' => $registrationNumber]);
                $updated[] = $citizen->id;

            } catch (\Exception $e) {
                $errors[] = [
                    'citizen_id' => $citizen->id,
                    'error' => $e->getMessage()
                ];
            }
        }

        return [
            'updated' => count($updated),
            'errors' => count($errors),
            'updated_ids' => $updated,
            'error_details' => $errors
        ];
    }
}
