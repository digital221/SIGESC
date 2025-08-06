<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsularPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',
        'country',
        'city',
        'address',
        'phone',
        'email',
        'website',
        'primary_language',
        'secondary_language',
        'working_hours',
        'timezone',
        'is_active',
    ];

    protected $casts = [
        'working_hours' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get users assigned to this consular post
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get citizens registered at this post
     */
    public function citizens(): HasMany
    {
        return $this->hasMany(Citizen::class);
    }

    /**
     * Get translations specific to this post
     */
    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class);
    }

    /**
     * Scope for active posts
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get supported languages
     */
    public function getSupportedLanguagesAttribute()
    {
        $languages = [$this->primary_language];
        if ($this->secondary_language) {
            $languages[] = $this->secondary_language;
        }
        return $languages;
    }

    /**
     * Check if post supports bilingual documents
     */
    public function isBilingualAttribute()
    {
        return !empty($this->secondary_language) && $this->country !== 'France';
    }
}
