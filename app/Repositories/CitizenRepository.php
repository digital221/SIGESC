<?php

namespace App\Repositories;

use App\Contracts\CitizenRepositoryInterface;
use App\Models\Citizen;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class CitizenRepository implements CitizenRepositoryInterface
{
    public function __construct(protected Citizen $model)
    {
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model
            ->with(['consulate'])
            ->withCount('consularCards')
            ->orderBy('last_name')
            ->paginate($perPage);
    }

    public function find(int $id): ?Citizen
    {
        return $this->model->find($id);
    }

    public function findByPassport(string $passportNumber): ?Citizen
    {
        return $this->model->where('passport_number', $passportNumber)->first();
    }

    public function create(array $data): Citizen
    {
        return $this->model->create($data);
    }

    public function update(Citizen $citizen, array $data): bool
    {
        return $citizen->update($data);
    }

    public function delete(Citizen $citizen): bool
    {
        return $citizen->delete();
    }

    public function toggleStatus(Citizen $citizen): bool
    {
        return $citizen->update(['is_active' => !$citizen->is_active]);
    }

    public function getActive(): Collection
    {
        return $this->model->where('is_active', true)->get();
    }

    public function search(string $query): LengthAwarePaginator
    {
        return $this->model
            ->where('first_name', 'like', "%{$query}%")
            ->orWhere('last_name', 'like', "%{$query}%")
            ->orWhere('passport_number', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->with(['consulate'])
            ->paginate(10);
    }

    public function getByConsulate(int $consulateId): Collection
    {
        return $this->model
            ->where('consulate_id', $consulateId)
            ->where('is_active', true)
            ->get();
    }

    public function getWithExpiredPassports(): Collection
    {
        return $this->model
            ->whereNotNull('passport_expiry')
            ->where('passport_expiry', '<', Carbon::now())
            ->get();
    }

    public function getWithExpiringPassports(int $daysThreshold = 30): Collection
    {
        $expiryDate = Carbon::now()->addDays($daysThreshold);

        return $this->model
            ->whereNotNull('passport_expiry')
            ->where('passport_expiry', '<=', $expiryDate)
            ->where('passport_expiry', '>', Carbon::now())
            ->get();
    }
}
