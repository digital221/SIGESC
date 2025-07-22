<?php

namespace App\Contracts;

use App\Models\Citizen;
use Illuminate\Http\UploadedFile;

interface CitizenServiceInterface
{
    public function create(array $data, ?UploadedFile $photo = null, ?UploadedFile $signature = null): Citizen;
    public function update(Citizen $citizen, array $data, ?UploadedFile $photo = null, ?UploadedFile $signature = null): Citizen;
    public function delete(Citizen $citizen): bool;
    public function toggleStatus(Citizen $citizen): bool;
    public function getWithExpiredPassports(): array;
    public function getWithExpiringPassports(int $daysThreshold = 30): array;
    public function validatePassport(string $passportNumber): bool;
    public function generateCitizenCode(string $firstName, string $lastName): string;
}
