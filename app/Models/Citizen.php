<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Citizen extends Model
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'consulate_id',
        'citizen_code',
        'registration_number',
        'first_name',
        'last_name',
        'date_of_birth',
        'place_of_birth',
        'nationality',
        'gender',
        'blood_group',
        'passport_number',
        'passport_expiry',
        'passport_issue_date',
        'passport_issue_place',
        'passport_scan_path', // OBLIGATOIRE
        'phone',
        'email',
        'address',
        'address_abroad',
        'emergency_contact_name',
        'emergency_contact_phone',
        'photo_path', // OBLIGATOIRE
        'signature_path',
        'profession',
        'marital_status',
        'father_name',
        'mother_name',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'passport_expiry' => 'date',
        'passport_issue_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Scope a query to only include active citizens.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get consulate information from config
     */
    public function getConsulateAttribute()
    {
        return (object) [
            'name' => \App\Services\ConsulateConfigService::getName(),
            'city' => \App\Services\ConsulateConfigService::get('city'),
            'country' => \App\Services\ConsulateConfigService::get('country'),
        ];
    }

    /**
     * Get the consular cards for the citizen.
     */
    public function consularCards()
    {
        return $this->hasMany(ConsularCard::class);
    }

    /**
     * Get the documents for the citizen.
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Get the photo URL
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->photo_path && \Storage::disk('public')->exists($this->photo_path)) {
            return \Storage::url($this->photo_path);
        }

        // Return default photo URL
        return \Storage::url('default/no-photo.png');
    }

    /**
     * Get the passport scan URL
     */
    public function getPassportScanUrlAttribute()
    {
        if ($this->passport_scan_path && \Storage::disk('public')->exists($this->passport_scan_path)) {
            return \Storage::url($this->passport_scan_path);
        }

        return null;
    }

    /**
     * Get the signature URL
     */
    public function getSignatureUrlAttribute()
    {
        if ($this->signature_path && \Storage::disk('public')->exists($this->signature_path)) {
            return \Storage::url($this->signature_path);
        }

        return null;
    }

    /**
     * Get photo URL with fallback to default
     */
    public function getPhotoOrDefaultAttribute()
    {
        if ($this->photo_path && \Storage::disk('public')->exists($this->photo_path)) {
            return \Storage::url($this->photo_path);
        }

        return asset('assets/img/avatars/1.png');
    }

    /**
     * Get initials for avatar
     */
    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

    /**
     * Get the full name of the citizen
     */
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
