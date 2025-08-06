<?php

namespace App\Models\Elections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BureauVote extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'voting_stations';

    protected $fillable = [
        'name',
        'code',
        'address',
        'city',
        'country',
        'latitude',
        'longitude',
        'capacity',
        'consular_post_id',
        'equipment',
        'instructions',
        'status',
        'is_accessible'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'capacity' => 'integer',
        'equipment' => 'array',
        'is_accessible' => 'boolean'
    ];

    // Constantes pour les statuts
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_MAINTENANCE = 'maintenance';

    // Relations
    public function consulatePost()
    {
        return $this->belongsTo(ConsularPost::class, 'consular_post_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }

    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeAccessible($query)
    {
        return $query->where('is_accessible', true);
    }

    // Accesseurs
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            self::STATUS_ACTIVE => 'Actif',
            self::STATUS_INACTIVE => 'Inactif',
            self::STATUS_MAINTENANCE => 'Maintenance',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_ACTIVE => 'success',
            self::STATUS_INACTIVE => 'secondary',
            self::STATUS_MAINTENANCE => 'warning',
            default => 'secondary'
        };
    }

    public function getFullAddressAttribute()
    {
        return trim("{$this->address}, {$this->city}, {$this->country}");
    }

    public function getCoordinatesAttribute()
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }
        return [
            'lat' => (float) $this->latitude,
            'lng' => (float) $this->longitude
        ];
    }
}
