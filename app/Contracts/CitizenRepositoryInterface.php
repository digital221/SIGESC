<?php

namespace App\Contracts;

use App\Models\Citizen;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface CitizenRepositoryInterface
{
    public function all(): Collection;
    public function paginate(int $perPage = 10): LengthAwarePaginator;
    public function find(int $id): ?Citizen;
    public function findByPassport(string $passportNumber): ?Citizen;
    public function create(array $data): Citizen;
    public function update(Citizen $citizen, array $data): bool;
    public function delete(Citizen $citizen): bool;
    public function toggleStatus(Citizen $citizen): bool;
    public function getActive(): Collection;
    public function search(string $query): LengthAwarePaginator;
    public function getByConsulate(int $consulateId): Collection;
    public function getWithExpiredPassports(): Collection;
    public function getWithExpiringPassports(int $daysThreshold = 30): Collection;
}
