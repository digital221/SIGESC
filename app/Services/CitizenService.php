<?php

namespace App\Services;

use App\Contracts\CitizenRepositoryInterface;
use App\Contracts\CitizenServiceInterface;
use App\Events\CitizenCreated;
use App\Events\CitizenUpdated;
use App\Events\CitizenDeleted;
use App\Events\CitizenStatusChanged;
use App\Models\Citizen;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CitizenService implements CitizenServiceInterface
{
    public function __construct(
        protected CitizenRepositoryInterface $repository
    ) {
    }

    public function create(array $data, ?UploadedFile $photo = null, ?UploadedFile $signature = null): Citizen
    {
        if ($photo) {
            $data['photo_path'] = $this->uploadFile($photo, 'citizens/photos');
        }

        if ($signature) {
            $data['signature_path'] = $this->uploadFile($signature, 'citizens/signatures');
        }

        $data['citizen_code'] = $this->generateCitizenCode($data['first_name'], $data['last_name']);
        $citizen = $this->repository->create($data);

        event(new CitizenCreated($citizen));

        return $citizen;
    }

    public function update(Citizen $citizen, array $data, ?UploadedFile $photo = null, ?UploadedFile $signature = null): Citizen
    {
        if ($photo) {
            $this->deleteFile($citizen->photo_path);
            $data['photo_path'] = $this->uploadFile($photo, 'citizens/photos');
        }

        if ($signature) {
            $this->deleteFile($citizen->signature_path);
            $data['signature_path'] = $this->uploadFile($signature, 'citizens/signatures');
        }

        $this->repository->update($citizen, $data);
        $citizen->refresh();

        event(new CitizenUpdated($citizen));

        return $citizen;
    }

    public function delete(Citizen $citizen): bool
    {
        $this->deleteFile($citizen->photo_path);
        $this->deleteFile($citizen->signature_path);

        $result = $this->repository->delete($citizen);

        if ($result) {
            event(new CitizenDeleted($citizen));
        }

        return $result;
    }

    public function toggleStatus(Citizen $citizen): bool
    {
        $result = $this->repository->toggleStatus($citizen);

        if ($result) {
            event(new CitizenStatusChanged($citizen));
        }

        return $result;
    }

    public function getWithExpiredPassports(): array
    {
        $citizens = $this->repository->getWithExpiredPassports();
        return $this->formatPassportData($citizens);
    }

    public function getWithExpiringPassports(int $daysThreshold = 30): array
    {
        $citizens = $this->repository->getWithExpiringPassports($daysThreshold);
        return $this->formatPassportData($citizens);
    }

    public function validatePassport(string $passportNumber): bool
    {
        // Add passport validation logic here
        // This could include checking against an external API or database
        return true;
    }

    public function generateCitizenCode(string $firstName, string $lastName): string
    {
        $prefix = strtoupper(substr($lastName, 0, 3));
        $middle = strtoupper(substr($firstName, 0, 1));
        $suffix = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
        $code = $prefix . $middle . $suffix;

        while ($this->repository->findByPassport($code)) {
            $suffix = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
            $code = $prefix . $middle . $suffix;
        }

        return $code;
    }

    protected function uploadFile(UploadedFile $file, string $path): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($path, $filename, 'public');
    }

    protected function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    protected function formatPassportData($citizens): array
    {
        return $citizens->map(function ($citizen) {
            return [
                'id' => $citizen->id,
                'name' => $citizen->first_name . ' ' . $citizen->last_name,
                'passport_number' => $citizen->passport_number,
                'passport_expiry' => $citizen->passport_expiry,
                'days_until_expiry' => Carbon::parse($citizen->passport_expiry)->diffInDays(Carbon::now()),
                'consulate' => $citizen->consulate->name,
            ];
        })->toArray();
    }
}
